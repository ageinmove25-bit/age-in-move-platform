<?php
// Age in Move — núcleo da API (PHP 8 + MySQL/MariaDB), pensado para alojamento partilhado (ex.: Hostinger).
// Este ficheiro é incluído pelos pontos de entrada da API e não é servido diretamente (ver .htaccess).
declare(strict_types=1);

if (!defined('AIM_API')) { http_response_code(403); exit; }

const AIM_VERSAO = '2.4.0';
// Coleções que a app sincroniza (iguais a STORE_KEYS em index.html)
const AIM_COLECOES = ['patients', 'sessions', 'assessments', 'events', 'posts', 'profile', 'prefs', 'groups', 'records', 'notes', 'acks', 'customScales'];
const AIM_SESSAO_DIAS = 30;
const AIM_COOKIE = 'aim_sessao';
// Hash de uma palavra-passe que não existe: usado para gastar o mesmo tempo quando o email não existe
const AIM_HASH_FALSO = '$2y$10$ik1D7LD1HahJqw8PxdzYFePKfcLSkA1epK7gTNxCNQn.2ctbGPubS';

ini_set('display_errors', '0');
error_reporting(E_ALL);
mb_internal_encoding('UTF-8');

// ─── Respostas ───────────────────────────────────────────────────────────
function aim_resposta(array $dados, int $estado = 200): void
{
    $dados['app'] = 'age-in-move';
    if (!headers_sent()) {
        http_response_code($estado);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: same-origin');
    }
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function aim_erro(string $mensagem, int $estado = 400, string $codigo = 'erro'): void
{
    aim_resposta(['ok' => false, 'erro' => $mensagem, 'codigo' => $codigo], $estado);
}

set_exception_handler(function (Throwable $e): void {
    error_log('[age-in-move] ' . get_class($e) . ': ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());
    aim_resposta(['ok' => false, 'erro' => 'Erro no servidor. Tente de novo dentro de momentos.', 'codigo' => 'servidor'], 500);
});

// ─── Configuração ────────────────────────────────────────────────────────
// Procura, por esta ordem: variável AIM_CONFIG_FILE, aim-config.php FORA de public_html (recomendado)
// e, em alternativa, api/config.php (bloqueado pelo .htaccess).
function aim_caminho_fora(): string
{
    return dirname(__DIR__, 3) . '/aim-config.php';
}

function aim_caminho_config(): string
{
    $env = getenv('AIM_CONFIG_FILE');
    if ($env) return $env;
    if (is_file(aim_caminho_fora())) return aim_caminho_fora();
    return dirname(__DIR__) . '/config.php';
}

// Onde o instalador deve escrever a configuração
function aim_destino_config(): string
{
    $env = getenv('AIM_CONFIG_FILE');
    if ($env) return $env;
    $pasta = dirname(__DIR__, 3);
    return (is_dir($pasta) && is_writable($pasta)) ? aim_caminho_fora() : dirname(__DIR__) . '/config.php';
}

function aim_cfg(): ?array
{
    static $cfg = false;
    if ($cfg === false) {
        $f = aim_caminho_config();
        $cfg = is_file($f) ? (require $f) : null;
        if (!is_array($cfg)) $cfg = null;
    }
    return $cfg;
}

function aim_cfg_obrigatoria(): array
{
    $c = aim_cfg();
    if (!$c) aim_erro('O servidor ainda não está configurado. Abra api/instalar.php para o configurar.', 503, 'por_configurar');
    return $c;
}

// ─── Pedidos ─────────────────────────────────────────────────────────────
// Só aceita POST com JSON, vindo da própria app (cabeçalho X-AIM e, se existir, Origin do mesmo site).
// Um site alheio não consegue enviar este cabeçalho sem autorização CORS, o que bloqueia pedidos forjados.
function aim_pedido(): array
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') aim_erro('Método não permitido.', 405, 'metodo');
    if (($_SERVER['HTTP_X_AIM'] ?? '') !== '1') aim_erro('Pedido recusado.', 403, 'origem');
    $origem = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
    if ($origem !== '' && $origem !== 'null') {
        $host = (string)parse_url($origem, PHP_URL_HOST);
        $porta = parse_url($origem, PHP_URL_PORT);
        if (strcasecmp($host . ($porta ? ':' . $porta : ''), (string)($_SERVER['HTTP_HOST'] ?? '')) !== 0) aim_erro('Pedido recusado.', 403, 'origem');
    }
    if (stripos((string)($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json') !== 0) aim_erro('Formato inválido.', 415, 'formato');
    $bruto = file_get_contents('php://input');
    if ($bruto === false || strlen($bruto) > 24 * 1024 * 1024) aim_erro('Pedido demasiado grande.', 413, 'tamanho');
    $d = json_decode($bruto, true);
    if (!is_array($d)) aim_erro('Pedido inválido.', 400, 'json');
    return $d;
}

function aim_texto($v, int $max = 500): string
{
    return is_string($v) ? mb_substr(trim($v), 0, $max) : '';
}

function aim_email_valido($v): string
{
    $e = mb_strtolower(trim(is_string($v) ? $v : ''));
    if (strlen($e) > 190 || !filter_var($e, FILTER_VALIDATE_EMAIL)) aim_erro('Indique um email válido.', 422, 'email');
    return $e;
}

function aim_validar_senha($s): string
{
    $s = is_string($s) ? $s : '';
    if (mb_strlen($s) < 8) aim_erro('A palavra-passe tem de ter pelo menos 8 caracteres.', 422, 'senha_curta');
    if (mb_strlen($s) > 200) aim_erro('A palavra-passe é demasiado longa.', 422, 'senha_longa');
    return $s;
}

// ─── Base de dados ───────────────────────────────────────────────────────
function aim_bd(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $c = aim_cfg_obrigatoria();
    $dsn = 'mysql:host=' . ($c['db_host'] ?? 'localhost')
        . (!empty($c['db_port']) ? ';port=' . (int)$c['db_port'] : '')
        . ';dbname=' . ($c['db_name'] ?? '') . ';charset=utf8mb4';
    $pdo = new PDO($dsn, (string)($c['db_user'] ?? ''), (string)($c['db_pass'] ?? ''), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("SET time_zone = '+00:00'");
    return $pdo;
}

// Datas sempre em UTC
function aim_agora(int $mais = 0): string
{
    return gmdate('Y-m-d H:i:s', time() + $mais);
}

// ─── Cifra dos dados clínicos (AES-256-GCM) ──────────────────────────────
// Cada registo é cifrado com a chave do ficheiro de configuração; o contexto (utilizador, coleção, id)
// entra como dado autenticado, para que um registo não possa ser trocado entre contas ou coleções.
function aim_chave(): string
{
    $k = base64_decode((string)(aim_cfg_obrigatoria()['data_key'] ?? ''), true);
    if ($k === false || strlen($k) !== 32) aim_erro('Configuração incompleta: falta a chave de cifra dos dados.', 500, 'config');
    return $k;
}

function aim_cifrar(string $texto, string $contexto): string
{
    $iv = random_bytes(12);
    $tag = '';
    $ct = openssl_encrypt($texto, 'aes-256-gcm', aim_chave(), OPENSSL_RAW_DATA, $iv, $tag, $contexto, 16);
    if ($ct === false) throw new RuntimeException('Falha ao cifrar.');
    return 'v1:' . base64_encode($iv . $tag . $ct);
}

function aim_decifrar(?string $blob, string $contexto): ?string
{
    if ($blob === null || strncmp($blob, 'v1:', 3) !== 0) return null;
    $raw = base64_decode(substr($blob, 3), true);
    if ($raw === false || strlen($raw) < 28) return null;
    $p = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', aim_chave(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16), $contexto);
    return $p === false ? null : $p;
}

// ─── Rede, limites e registo de acessos ──────────────────────────────────
function aim_ip(): string
{
    return (string)($_SERVER['REMOTE_ADDR'] ?? '');
}

// IP sem o último bloco (minimização de dados, RGPD)
function aim_ip_anonimo(): string
{
    $ip = aim_ip();
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) return (string)preg_replace('/\.\d+$/', '.0', $ip);
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) return implode(':', array_slice(explode(':', $ip), 0, 3)) . '::';
    return '';
}

function aim_chave_ip(string $tipo): string
{
    return 'ip:' . hash('sha256', aim_ip()) . ':' . $tipo;
}

// Recusa o pedido se houve $max tentativas falhadas nos últimos $janela segundos
function aim_limite(string $chave, int $max, int $janela): void
{
    $pdo = aim_bd();
    if (random_int(1, 25) === 1) $pdo->prepare('DELETE FROM aim_tentativas WHERE em < ?')->execute([aim_agora(-86400)]);
    $st = $pdo->prepare('SELECT COUNT(*) FROM aim_tentativas WHERE chave = ? AND em > ?');
    $st->execute([$chave, aim_agora(-$janela)]);
    if ((int)$st->fetchColumn() >= $max) aim_erro('Demasiadas tentativas. Aguarde alguns minutos e tente de novo.', 429, 'limite');
}

function aim_tentativa(string $chave): void
{
    aim_bd()->prepare('INSERT INTO aim_tentativas (chave, em) VALUES (?, ?)')->execute([$chave, aim_agora()]);
}

function aim_auditar(?int $uid, string $acao): void
{
    aim_bd()->prepare('INSERT INTO aim_acessos (utilizador_id, acao, em, ip, agente) VALUES (?, ?, ?, ?, ?)')
        ->execute([$uid, $acao, aim_agora(), aim_ip_anonimo(), mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255)]);
}

// ─── Sessões (cookie HttpOnly; na base de dados só fica o hash do token) ──
function aim_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
        || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
        || (string)($_SERVER['SERVER_PORT'] ?? '') === '443';
}

function aim_cookie(string $valor, int $expira): void
{
    $c = aim_cfg() ?? [];
    $seguro = array_key_exists('cookie_secure', $c) ? (bool)$c['cookie_secure'] : aim_https();
    setcookie(AIM_COOKIE, $valor, ['expires' => $expira, 'path' => '/', 'secure' => $seguro, 'httponly' => true, 'samesite' => 'Strict']);
}

function aim_criar_sessao(int $uid): void
{
    $token = bin2hex(random_bytes(32));
    $pdo = aim_bd();
    $pdo->prepare('INSERT INTO aim_sessoes (utilizador_id, token_hash, criada, vista, expira, agente) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([$uid, hash('sha256', $token), aim_agora(), aim_agora(), aim_agora(AIM_SESSAO_DIAS * 86400), mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255)]);
    $pdo->prepare('UPDATE aim_utilizadores SET ultimo_acesso = ? WHERE id = ?')->execute([aim_agora(), $uid]);
    aim_cookie($token, time() + AIM_SESSAO_DIAS * 86400);
}

function aim_terminar_cookie(): void
{
    aim_cookie('', time() - 3600);
}

// Utilizador da sessão atual; com $obrigatorio, responde 401 se não houver sessão válida
function aim_utilizador(bool $obrigatorio = true): ?array
{
    $token = $_COOKIE[AIM_COOKIE] ?? '';
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
        if ($obrigatorio) aim_erro('A sessão terminou. Entre de novo.', 401, 'sessao');
        return null;
    }
    $pdo = aim_bd();
    $st = $pdo->prepare('SELECT s.id AS sessao_id, s.vista, u.id, u.email, u.nome FROM aim_sessoes s JOIN aim_utilizadores u ON u.id = s.utilizador_id WHERE s.token_hash = ? AND s.expira > ? AND u.ativo = 1');
    $st->execute([hash('sha256', $token), aim_agora()]);
    $u = $st->fetch();
    if (!$u) {
        aim_terminar_cookie();
        if ($obrigatorio) aim_erro('A sessão terminou. Entre de novo.', 401, 'sessao');
        return null;
    }
    // Sessão deslizante: renova a validade no máximo a cada 10 minutos
    if (strtotime($u['vista'] . ' UTC') < time() - 600) {
        $pdo->prepare('UPDATE aim_sessoes SET vista = ?, expira = ? WHERE id = ?')->execute([aim_agora(), aim_agora(AIM_SESSAO_DIAS * 86400), $u['sessao_id']]);
        aim_cookie($token, time() + AIM_SESSAO_DIAS * 86400);
    }
    return ['id' => (int)$u['id'], 'email' => $u['email'], 'nome' => $u['nome'], 'sessao_id' => (int)$u['sessao_id']];
}

function aim_publico(array $u): array
{
    return ['id' => (int)$u['id'], 'email' => $u['email'], 'nome' => $u['nome']];
}

// ─── Email (reposição da palavra-passe) ──────────────────────────────────
// Endereço da app (para links), deduzido do pedido se não estiver configurado
function aim_url_app(): string
{
    $c = aim_cfg() ?? [];
    if (!empty($c['app_url'])) return rtrim((string)$c['app_url'], '/') . '/';
    $base = rtrim(str_replace('\\', '/', dirname(dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/api/x.php')))), '/');
    return (aim_https() ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $base . '/';
}

function aim_enviar_email(string $para, string $assunto, string $texto): bool
{
    $c = aim_cfg_obrigatoria();
    $host = preg_replace('/^www\./', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
    $de = (string)($c['mail_from'] ?? ('no-reply@' . $host));
    // Em testes, escreve o email num ficheiro em vez de o enviar
    if (!empty($c['mail_debug_dir'])) {
        $f = rtrim((string)$c['mail_debug_dir'], '/') . '/' . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.txt';
        return file_put_contents($f, "Para: $para\nAssunto: $assunto\n\n$texto") !== false;
    }
    $cabecalhos = implode("\r\n", [
        'From: Age in Move <' . $de . '>',
        'Reply-To: ' . $de,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ]);
    return mail($para, '=?UTF-8?B?' . base64_encode($assunto) . '?=', $texto, $cabecalhos);
}
