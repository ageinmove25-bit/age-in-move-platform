<?php
// Age in Move — instalador do servidor.
// Abra https://O-SEU-DOMINIO/api/instalar.php uma única vez, depois de criar a base de dados no hPanel da Hostinger.
// Testa a ligação, cria as tabelas, gera a chave de cifra e grava a configuração FORA de public_html.
// Depois de instalado, esta página deixa de fazer alterações.
declare(strict_types=1);
define('AIM_API', true);
require __DIR__ . '/lib/base.php';

function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function pagina(string $titulo, string $corpo): string
{
    return '<!doctype html><html lang="pt-PT"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<meta name="robots" content="noindex,nofollow"><title>' . h($titulo) . ' — Age in Move</title><style>'
        . ':root{--ink:#16224f;--brand:#4361EE;--muted:#5b6385;--line:#dde2ef}'
        . '*{box-sizing:border-box}body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:linear-gradient(140deg,#0f1638,#1b2560 50%,#3d2f86);color:var(--ink);min-height:100vh;padding:28px 16px}'
        . '.box{max-width:640px;margin:0 auto;background:#fff;border-radius:22px;padding:28px 26px;box-shadow:0 30px 70px -30px rgba(0,0,0,.6)}'
        . 'h1{font-size:24px;margin:0 0 4px;letter-spacing:-.02em}.sub{color:var(--muted);margin:0 0 20px;font-size:14.5px}'
        . 'h2{font-size:15px;margin:22px 0 8px;text-transform:uppercase;letter-spacing:.06em;color:var(--brand)}'
        . 'label{display:block;font-size:13px;font-weight:650;margin:12px 0 5px}input{width:100%;padding:11px 13px;border:1px solid var(--line);border-radius:11px;font-size:15px}'
        . '.dica{font-size:12.5px;color:var(--muted);margin-top:4px}.btn{display:inline-block;margin-top:20px;background:linear-gradient(135deg,#4361EE,#6D4CE0);color:#fff;border:0;border-radius:12px;padding:12px 22px;font-size:15px;font-weight:700;cursor:pointer;text-decoration:none}'
        . '.ok{color:#047a48}.erro{background:#fff0f1;border:1px solid #fecdd3;color:#9f1239;border-radius:12px;padding:12px 14px}.aviso{background:#fffaf0;border:1px solid #f7d999;color:#8a4b05;border-radius:12px;padding:12px 14px;font-size:14px}'
        . 'ul{padding-left:20px}li{margin:4px 0}code,.chave{font-family:ui-monospace,Menlo,Consolas,monospace;background:#f2f4fb;border:1px solid var(--line);border-radius:8px;padding:2px 6px;word-break:break-all}'
        . '.chave{display:block;padding:12px;font-size:14px;margin:6px 0}'
        . '</style></head><body><div class="box"><div style="font-weight:800;color:var(--brand);margin-bottom:10px">Age in Move · instalação</div>'
        . $corpo . '</div></body></html>';
}

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

set_exception_handler(function (Throwable $e): void {
    error_log('[age-in-move] instalação: ' . $e->getMessage());
    http_response_code(500);
    echo pagina('Erro', '<h1>Não foi possível instalar</h1><p class="erro">' . h($e->getMessage()) . '</p><p><a class="btn" href="instalar.php">Tentar de novo</a></p>');
    exit;
});

// Já instalada: não mostra nem altera nada
if (aim_cfg()) {
    echo pagina('Já instalada', '<h1>A Age in Move já está instalada</h1><p class="sub">Este servidor já tem configuração. Por segurança, o instalador não faz mais alterações.</p>'
        . '<p>Para voltar a instalar, apague primeiro o ficheiro de configuração no Gestor de Ficheiros da Hostinger.</p><a class="btn" href="../">Abrir a Age in Move</a>');
    exit;
}

// Requisitos
$req = [
    'PHP 8.0 ou mais recente (tem ' . PHP_VERSION . ')' => PHP_VERSION_ID >= 80000,
    'Extensão PDO MySQL' => extension_loaded('pdo_mysql'),
    'OpenSSL com AES-256-GCM' => function_exists('openssl_encrypt') && in_array('aes-256-gcm', array_map('strtolower', openssl_get_cipher_methods()), true),
];
$reqOk = !in_array(false, $req, true);
$listaReq = '<ul>';
foreach ($req as $nome => $ok) $listaReq .= '<li class="' . ($ok ? 'ok' : '') . '">' . ($ok ? '✓ ' : '✗ ') . h($nome) . '</li>';
$listaReq .= '</ul>';

$host = preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
$dominio = preg_replace('/^www\./', '', $host);
$destino = aim_destino_config();
$fora = strpos(str_replace('\\', '/', $destino), '/public_html/') === false && basename(dirname($destino)) !== 'api';

// Proteção do formulário (cookie + campo escondido)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = (string)($_POST['t'] ?? '');
    if ($t === '' || !hash_equals((string)($_COOKIE['aim_instalar'] ?? ''), $t)) {
        echo pagina('Erro', '<h1>Pedido expirado</h1><p>Abra de novo a página e preencha o formulário.</p><a class="btn" href="instalar.php">Recomeçar</a>');
        exit;
    }
    if (!$reqOk) throw new RuntimeException('O servidor não cumpre os requisitos (ver lista). Mude a versão do PHP no hPanel.');

    $c = [
        'db_host' => trim((string)($_POST['db_host'] ?? 'localhost')) ?: 'localhost',
        'db_name' => trim((string)($_POST['db_name'] ?? '')),
        'db_user' => trim((string)($_POST['db_user'] ?? '')),
        'db_pass' => (string)($_POST['db_pass'] ?? ''),
    ];
    if ($c['db_name'] === '' || $c['db_user'] === '') throw new RuntimeException('Indique o nome da base de dados e o utilizador.');
    // Só a base de dados do próprio alojamento (no Hostinger o servidor é "localhost"): impede que alguém que
    // chegue primeiro ao instalador ligue a app a uma base de dados de fora. Outros servidores: variável AIM_DB_HOSTS.
    $permitidos = array_map('strtolower', array_filter(array_map('trim', array_merge(['localhost', '127.0.0.1', '::1'], explode(',', (string)getenv('AIM_DB_HOSTS'))))));
    if (!in_array(strtolower($c['db_host']), $permitidos, true)) throw new RuntimeException('Use a base de dados do próprio alojamento: no hPanel, o servidor (host) é "localhost".');
    $convite = trim((string)($_POST['invite_code'] ?? ''));
    if (mb_strlen($convite) < 6) throw new RuntimeException('O código de convite tem de ter pelo menos 6 caracteres.');
    $mail = trim((string)($_POST['mail_from'] ?? ''));
    if ($mail !== '' && !filter_var($mail, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('O email do remetente não é válido.');
    $url = trim((string)($_POST['app_url'] ?? ''));
    if ($url !== '' && !preg_match('#^https?://#', $url)) throw new RuntimeException('O endereço da app tem de começar por https://');

    // Ligação e tabelas
    $pdo = new PDO('mysql:host=' . $c['db_host'] . ';dbname=' . $c['db_name'] . ';charset=utf8mb4', $c['db_user'], $c['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $sql = (string)file_get_contents(__DIR__ . '/schema.sql');
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    foreach (array_filter(array_map('trim', explode(';', (string)$sql))) as $instrucao) $pdo->exec($instrucao);

    $chave = base64_encode(random_bytes(32));
    $config = [
        'db_host' => $c['db_host'],
        'db_name' => $c['db_name'],
        'db_user' => $c['db_user'],
        'db_pass' => $c['db_pass'],
        'data_key' => $chave,
        'invite_code' => $convite,
        'mail_from' => $mail,
        'app_url' => $url,
    ];
    $conteudo = "<?php\n// Age in Move — configuração do servidor (gerada pelo instalador em " . gmdate('Y-m-d H:i') . " UTC).\n"
        . "// NÃO partilhe este ficheiro nem o coloque no GitHub. Guarde uma cópia da data_key: sem ela os dados não podem ser lidos.\n"
        . "return " . var_export($config, true) . ";\n";
    if (file_put_contents($destino, $conteudo, LOCK_EX) === false) throw new RuntimeException('Não foi possível gravar a configuração em ' . $destino . '. Verifique as permissões da pasta.');
    @chmod($destino, 0600);
    $lido = (function (string $f) { return require $f; })($destino);
    if (!is_array($lido) || ($lido['data_key'] ?? '') !== $chave) throw new RuntimeException('A configuração foi gravada mas não pôde ser lida.');
    setcookie('aim_instalar', '', time() - 3600, '/');

    echo pagina('Instalada', '<h1 class="ok">Instalação concluída ✓</h1><p class="sub">A base de dados está pronta e a configuração foi gravada em <code>' . h($destino) . '</code>'
        . ($fora ? ' (fora da pasta pública).' : '. Esta pasta está protegida pelo .htaccess.') . '</p>'
        . '<h2>1. Guarde a chave de cifra</h2><p class="aviso"><strong>Muito importante:</strong> os dados clínicos são cifrados com esta chave. Guarde-a num local seguro (por exemplo, um gestor de palavras-passe). Se o ficheiro de configuração se perder, só esta chave permite voltar a ler os dados.</p>'
        . '<span class="chave">' . h($chave) . '</span>'
        . '<h2>2. Crie a sua conta</h2><p>Abra a Age in Move, carregue em <strong>Entrar</strong> e depois em <strong>Criar conta</strong>. Use este código de convite:</p><span class="chave">' . h($convite) . '</span>'
        . '<p class="dica">O código só serve para criar contas. Pode dá-lo a colegas que trabalhem consigo, ou mudá-lo/fechar o registo editando <code>invite_code</code> no ficheiro de configuração (vazio = registo fechado).</p>'
        . '<h2>3. Traga os seus dados</h2><p>No endereço antigo, exporte o backup (Definições → Dados &amp; Backup). Já com sessão iniciada aqui, use <strong>Importar backup</strong>: os dados passam para a base de dados e ficam disponíveis em todos os seus aparelhos.</p>'
        . '<a class="btn" href="../">Abrir a Age in Move</a>');
    exit;
}

// Formulário
$t = bin2hex(random_bytes(16));
setcookie('aim_instalar', $t, ['expires' => time() + 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict', 'secure' => aim_https()]);
$sugestao = 'AIM-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
echo pagina('Instalar', '<h1>Instalar a Age in Move</h1><p class="sub">Liga a app à base de dados MySQL da Hostinger. Demora um minuto.</p>'
    . '<h2>Requisitos</h2>' . $listaReq . (!$reqOk ? '<p class="erro">Mude a versão do PHP para 8.1 ou mais recente em hPanel → Avançado → Configuração PHP e volte a abrir esta página.</p>' : '')
    . '<form method="post" autocomplete="off"><input type="hidden" name="t" value="' . h($t) . '">'
    . '<h2>Base de dados</h2><p class="dica">Os dados estão em hPanel → Bases de dados → Gestão. Os nomes costumam começar por <code>u123456789_</code>.</p>'
    . '<label>Servidor (host)</label><input name="db_host" value="localhost" required>'
    . '<label>Nome da base de dados</label><input name="db_name" placeholder="u123456789_ageinmove" required>'
    . '<label>Utilizador</label><input name="db_user" placeholder="u123456789_ageinmove" required>'
    . '<label>Palavra-passe da base de dados</label><input name="db_pass" type="password" required>'
    . '<h2>Contas</h2><label>Código de convite (para criar contas)</label><input name="invite_code" value="' . h($sugestao) . '" required minlength="6"><p class="dica">Sem este código ninguém consegue criar conta no seu servidor.</p>'
    . '<h2>Email e endereço</h2><label>Email remetente (para repor palavras-passe)</label><input name="mail_from" value="' . h('no-reply@' . $dominio) . '"><p class="dica">Crie este endereço em hPanel → Emails, para que os emails não sejam rejeitados.</p>'
    . '<label>Endereço da app</label><input name="app_url" value="' . h('https://' . $dominio . '/') . '">'
    . '<button class="btn" type="submit"' . ($reqOk ? '' : ' disabled') . '>Instalar</button></form>');
