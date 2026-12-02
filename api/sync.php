<?php
// Age in Move — sincronização entre aparelhos.
// A app envia os registos alterados desde a última sincronização e recebe os que mudaram noutros aparelhos.
// Cada registo (cliente, sessão, avaliação, …) é guardado em separado e cifrado; a última escrita prevalece.
declare(strict_types=1);
define('AIM_API', true);
require __DIR__ . '/lib/base.php';

aim_cfg_obrigatoria();
$d = aim_pedido();
$u = aim_utilizador();
$uid = $u['id'];
$pdo = aim_bd();

$desde = max(0, (int)($d['desde'] ?? 0));
$dispositivo = substr((string)preg_replace('/[^A-Za-z0-9_-]/', '', (string)($d['dispositivo'] ?? '')), 0, 40);
$alteracoes = is_array($d['alteracoes'] ?? null) ? $d['alteracoes'] : [];
$apagados = is_array($d['apagados'] ?? null) ? $d['apagados'] : [];
if (count($alteracoes) + count($apagados) > 2000) aim_erro('Demasiadas alterações num só pedido.', 413, 'lote');

$validar = function ($x): array {
    $c = is_array($x) ? ($x['c'] ?? '') : '';
    $id = is_array($x) ? ($x['id'] ?? '') : '';
    if (!is_string($c) || !in_array($c, AIM_COLECOES, true)) aim_erro('Coleção desconhecida.', 422, 'colecao');
    if (!is_string($id) || !preg_match('/^[A-Za-z0-9_.:-]{1,64}$/', $id)) aim_erro('Identificador inválido.', 422, 'id');
    return [$c, $id];
};

// 1) Guardar o que veio deste aparelho (numa só transação; a linha do utilizador fica bloqueada,
//    o que mantém a numeração das alterações pela ordem em que ficam gravadas)
$escritos = [];
if ($alteracoes || $apagados) {
    $pdo->beginTransaction();
    $st = $pdo->prepare('SELECT rev FROM aim_utilizadores WHERE id = ? FOR UPDATE');
    $st->execute([$uid]);
    $rev = (int)$st->fetchColumn();
    $gravar = $pdo->prepare('INSERT INTO aim_registos (utilizador_id, colecao, rid, dados, apagado, seq, atualizado, dispositivo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE dados = VALUES(dados), apagado = VALUES(apagado), seq = VALUES(seq), atualizado = VALUES(atualizado), dispositivo = VALUES(dispositivo)');
    $agora = aim_agora();
    foreach ($alteracoes as $x) {
        [$c, $id] = $validar($x);
        $j = $x['j'] ?? null;
        if (!is_string($j) || strlen($j) > 6 * 1024 * 1024) aim_erro('Registo inválido ou demasiado grande.', 422, 'registo');
        json_decode($j);
        if (json_last_error() !== JSON_ERROR_NONE) aim_erro('Registo inválido.', 422, 'registo');
        $rev++;
        $gravar->execute([$uid, $c, $id, aim_cifrar($j, "reg|$uid|$c|$id"), 0, $rev, $agora, $dispositivo]);
        $escritos["$c\x1F$id"] = $rev;
    }
    foreach ($apagados as $x) {
        [$c, $id] = $validar($x);
        $rev++;
        $gravar->execute([$uid, $c, $id, null, 1, $rev, $agora, $dispositivo]);
        $escritos["$c\x1F$id"] = $rev;
    }
    $pdo->prepare('UPDATE aim_utilizadores SET rev = ? WHERE id = ?')->execute([$rev, $uid]);
    $pdo->commit();
}

// 2) Devolver o que mudou desde o último cursor deste aparelho (por páginas)
$st = $pdo->prepare('SELECT rev FROM aim_utilizadores WHERE id = ?');
$st->execute([$uid]);
$revAtual = (int)$st->fetchColumn();

$limite = 600;
$st = $pdo->prepare('SELECT colecao, rid, dados, apagado, seq FROM aim_registos WHERE utilizador_id = ? AND seq > ? AND seq <= ? ORDER BY seq ASC LIMIT ' . ($limite + 1));
$st->execute([$uid, $desde, $revAtual]);
$linhas = $st->fetchAll();
$mais = count($linhas) > $limite;
if ($mais) array_pop($linhas);

$saida = [];
$cursor = $mais ? $desde : $revAtual;
foreach ($linhas as $r) {
    $seq = (int)$r['seq'];
    if ($mais) $cursor = max($cursor, $seq);
    $chave = $r['colecao'] . "\x1F" . $r['rid'];
    if (isset($escritos[$chave]) && $escritos[$chave] === $seq) continue; // eco do próprio pedido
    if ((int)$r['apagado'] === 1) {
        $saida[] = ['c' => $r['colecao'], 'id' => $r['rid'], 'j' => null, 'seq' => $seq];
        continue;
    }
    $j = aim_decifrar($r['dados'], "reg|$uid|{$r['colecao']}|{$r['rid']}");
    if ($j === null) {
        error_log("[age-in-move] registo ilegível (chave errada?) u=$uid {$r['colecao']}/{$r['rid']}");
        continue;
    }
    $saida[] = ['c' => $r['colecao'], 'id' => $r['rid'], 'j' => $j, 'seq' => $seq];
}

aim_resposta(['ok' => true, 'cursor' => $cursor, 'mais' => $mais, 'alteracoes' => $saida]);
