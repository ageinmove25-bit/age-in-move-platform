<?php
// Age in Move — contas: criar (com código de convite), entrar, sair, alterar e repor a palavra-passe, apagar a conta.
declare(strict_types=1);
define('AIM_API', true);
require __DIR__ . '/lib/base.php';

$cfg = aim_cfg_obrigatoria();
$d = aim_pedido();
$acao = aim_texto($d['acao'] ?? '', 40);
$pdo = aim_bd();

switch ($acao) {

    case 'registar': {
        $convite = trim((string)($cfg['invite_code'] ?? ''));
        if ($convite === '') aim_erro('A criação de contas está fechada neste servidor.', 403, 'registo_fechado');
        aim_limite(aim_chave_ip('registo'), 10, 3600);
        if (!hash_equals($convite, aim_texto($d['convite'] ?? '', 200))) {
            aim_tentativa(aim_chave_ip('registo'));
            aim_erro('Código de convite inválido.', 403, 'convite');
        }
        $nome = aim_texto($d['nome'] ?? '', 120);
        if (mb_strlen($nome) < 2) aim_erro('Indique o seu nome.', 422, 'nome');
        $email = aim_email_valido($d['email'] ?? '');
        $senha = aim_validar_senha($d['senha'] ?? '');
        $st = $pdo->prepare('SELECT id FROM aim_utilizadores WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) aim_erro('Já existe uma conta com este email. Use "Entrar".', 409, 'email_existe');
        try {
            $pdo->prepare('INSERT INTO aim_utilizadores (email, nome, senha, rev, ativo, criado) VALUES (?, ?, ?, 0, 1, ?)')
                ->execute([$email, $nome, password_hash($senha, PASSWORD_DEFAULT), aim_agora()]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') aim_erro('Já existe uma conta com este email. Use "Entrar".', 409, 'email_existe');
            throw $e;
        }
        $uid = (int)$pdo->lastInsertId();
        aim_criar_sessao($uid);
        aim_auditar($uid, 'registo');
        aim_resposta(['ok' => true, 'utilizador' => ['id' => $uid, 'email' => $email, 'nome' => $nome]]);
    }

    case 'entrar': {
        $email = mb_strtolower(trim(is_string($d['email'] ?? null) ? $d['email'] : ''));
        $senha = is_string($d['senha'] ?? null) ? $d['senha'] : '';
        $chaveEmail = 'email:' . hash('sha256', $email);
        aim_limite(aim_chave_ip('entrar'), 20, 900);
        aim_limite($chaveEmail, 8, 900);
        $st = $pdo->prepare('SELECT id, email, nome, senha, ativo FROM aim_utilizadores WHERE email = ?');
        $st->execute([$email]);
        $u = $st->fetch();
        // Mesmo sem conta, verifica um hash, para a resposta demorar o mesmo
        $certo = password_verify($senha, $u ? $u['senha'] : AIM_HASH_FALSO);
        if (!$u || !$certo || (int)$u['ativo'] !== 1) {
            aim_tentativa(aim_chave_ip('entrar'));
            aim_tentativa($chaveEmail);
            if ($u) aim_auditar((int)$u['id'], 'entrada_falhada');
            aim_erro('Email ou palavra-passe incorretos.', 401, 'credenciais');
        }
        if (password_needs_rehash($u['senha'], PASSWORD_DEFAULT)) {
            $pdo->prepare('UPDATE aim_utilizadores SET senha = ? WHERE id = ?')->execute([password_hash($senha, PASSWORD_DEFAULT), $u['id']]);
        }
        $pdo->prepare('DELETE FROM aim_tentativas WHERE chave = ?')->execute([$chaveEmail]);
        $pdo->prepare('DELETE FROM aim_sessoes WHERE expira < ?')->execute([aim_agora()]);
        $pdo->prepare('DELETE FROM aim_acessos WHERE em < ?')->execute([aim_agora(-365 * 86400)]);
        aim_criar_sessao((int)$u['id']);
        aim_auditar((int)$u['id'], 'entrada');
        aim_resposta(['ok' => true, 'utilizador' => aim_publico($u)]);
    }

    case 'sair': {
        $u = aim_utilizador(false);
        if ($u) {
            $pdo->prepare('DELETE FROM aim_sessoes WHERE id = ?')->execute([$u['sessao_id']]);
            aim_auditar($u['id'], 'saida');
        }
        aim_terminar_cookie();
        aim_resposta(['ok' => true]);
    }

    case 'sair_todos': {
        $u = aim_utilizador();
        $pdo->prepare('DELETE FROM aim_sessoes WHERE utilizador_id = ?')->execute([$u['id']]);
        aim_auditar($u['id'], 'saida_todos');
        aim_terminar_cookie();
        aim_resposta(['ok' => true]);
    }

    case 'alterar_senha': {
        $u = aim_utilizador();
        $chave = 'senha:' . $u['id'];
        aim_limite($chave, 8, 900);
        $st = $pdo->prepare('SELECT senha FROM aim_utilizadores WHERE id = ?');
        $st->execute([$u['id']]);
        $hash = (string)$st->fetchColumn();
        if (!password_verify(is_string($d['atual'] ?? null) ? $d['atual'] : '', $hash)) {
            aim_tentativa($chave);
            aim_erro('A palavra-passe atual não está certa.', 401, 'senha_atual');
        }
        $nova = aim_validar_senha($d['nova'] ?? '');
        $pdo->prepare('UPDATE aim_utilizadores SET senha = ? WHERE id = ?')->execute([password_hash($nova, PASSWORD_DEFAULT), $u['id']]);
        // As outras sessões terminam; esta continua
        $pdo->prepare('DELETE FROM aim_sessoes WHERE utilizador_id = ? AND id <> ?')->execute([$u['id'], $u['sessao_id']]);
        aim_auditar($u['id'], 'senha_alterada');
        aim_resposta(['ok' => true]);
    }

    case 'pedir_reposicao': {
        aim_limite(aim_chave_ip('repor'), 6, 3600);
        aim_tentativa(aim_chave_ip('repor'));
        $email = mb_strtolower(trim(is_string($d['email'] ?? null) ? $d['email'] : ''));
        $st = $pdo->prepare('SELECT id, email, nome FROM aim_utilizadores WHERE email = ? AND ativo = 1');
        $st->execute([$email]);
        $u = $st->fetch();
        if ($u) {
            $token = bin2hex(random_bytes(32));
            $pdo->prepare('UPDATE aim_reposicoes SET usado = 1 WHERE utilizador_id = ? AND usado = 0')->execute([$u['id']]);
            $pdo->prepare('INSERT INTO aim_reposicoes (utilizador_id, token_hash, criada, expira, usado) VALUES (?, ?, ?, ?, 0)')
                ->execute([$u['id'], hash('sha256', $token), aim_agora(), aim_agora(3600)]);
            $link = aim_url_app() . '#repor=' . $token;
            $texto = "Olá " . $u['nome'] . ",\n\n"
                . "Recebemos um pedido para definir uma nova palavra-passe na Age in Move.\n\n"
                . "Abra este link (válido durante 1 hora):\n" . $link . "\n\n"
                . "Se não fez este pedido, ignore esta mensagem: a sua palavra-passe continua a mesma.\n\n"
                . "Age in Move · idade em movimento";
            $enviado = aim_enviar_email($u['email'], 'Nova palavra-passe — Age in Move', $texto);
            if (!$enviado) error_log('[age-in-move] não foi possível enviar o email de reposição (verifique mail_from)');
            aim_auditar((int)$u['id'], 'reposicao_pedida');
        }
        // A resposta é sempre igual, para não revelar que emails têm conta
        aim_resposta(['ok' => true]);
    }

    case 'repor': {
        aim_limite(aim_chave_ip('repor_token'), 20, 3600);
        $token = aim_texto($d['token'] ?? '', 100);
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) aim_erro('O link não é válido. Peça um novo.', 400, 'token');
        $st = $pdo->prepare('SELECT r.id, r.utilizador_id, u.email, u.nome FROM aim_reposicoes r JOIN aim_utilizadores u ON u.id = r.utilizador_id WHERE r.token_hash = ? AND r.usado = 0 AND r.expira > ? AND u.ativo = 1');
        $st->execute([hash('sha256', $token), aim_agora()]);
        $r = $st->fetch();
        if (!$r) {
            aim_tentativa(aim_chave_ip('repor_token'));
            aim_erro('O link expirou ou já foi usado. Peça um novo em "Esqueci-me da palavra-passe".', 400, 'token');
        }
        $nova = aim_validar_senha($d['nova'] ?? '');
        $uid = (int)$r['utilizador_id'];
        $pdo->prepare('UPDATE aim_utilizadores SET senha = ? WHERE id = ?')->execute([password_hash($nova, PASSWORD_DEFAULT), $uid]);
        $pdo->prepare('UPDATE aim_reposicoes SET usado = 1 WHERE id = ?')->execute([$r['id']]);
        $pdo->prepare('DELETE FROM aim_sessoes WHERE utilizador_id = ?')->execute([$uid]);
        $pdo->prepare('DELETE FROM aim_tentativas WHERE chave = ?')->execute(['email:' . hash('sha256', $r['email'])]);
        aim_criar_sessao($uid);
        aim_auditar($uid, 'senha_reposta');
        aim_resposta(['ok' => true, 'utilizador' => ['id' => $uid, 'email' => $r['email'], 'nome' => $r['nome']]]);
    }

    case 'apagar_conta': {
        $u = aim_utilizador();
        $chave = 'senha:' . $u['id'];
        aim_limite($chave, 8, 900);
        $st = $pdo->prepare('SELECT senha FROM aim_utilizadores WHERE id = ?');
        $st->execute([$u['id']]);
        if (!password_verify(is_string($d['senha'] ?? null) ? $d['senha'] : '', (string)$st->fetchColumn())) {
            aim_tentativa($chave);
            aim_erro('A palavra-passe não está certa.', 401, 'senha_atual');
        }
        // Apaga a conta e, em cascata, sessões, pedidos de reposição e todos os registos clínicos
        $pdo->prepare('DELETE FROM aim_utilizadores WHERE id = ?')->execute([$u['id']]);
        aim_auditar($u['id'], 'conta_apagada');
        aim_terminar_cookie();
        aim_resposta(['ok' => true]);
    }

    default:
        aim_erro('Ação desconhecida.', 400, 'acao');
}
