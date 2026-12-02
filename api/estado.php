<?php
// Age in Move — estado do servidor. A app chama este endereço ao abrir para saber se há servidor
// (e, havendo, se há sessão iniciada). Sem servidor (ex.: GitHub Pages), a app funciona só no aparelho.
declare(strict_types=1);
define('AIM_API', true);
require __DIR__ . '/lib/base.php';

$c = aim_cfg();
$resposta = [
    'ok' => true,
    'versao' => AIM_VERSAO,
    'configurado' => (bool)$c,
    'registo' => $c ? trim((string)($c['invite_code'] ?? '')) !== '' : false,
    'utilizador' => null,
];
if ($c) {
    $u = aim_utilizador(false);
    if ($u) {
        $resposta['utilizador'] = aim_publico($u);
        // Quantos registos a conta já tem (a app usa-o na primeira entrada num aparelho com dados antigos)
        $st = aim_bd()->prepare('SELECT COUNT(*) FROM aim_registos WHERE utilizador_id = ? AND apagado = 0');
        $st->execute([$u['id']]);
        $resposta['registos'] = (int)$st->fetchColumn();
    }
}
aim_resposta($resposta);
