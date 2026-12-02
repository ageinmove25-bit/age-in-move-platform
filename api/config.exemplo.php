<?php
// Age in Move — exemplo de configuração do servidor.
// O instalador (api/instalar.php) cria este ficheiro automaticamente com o nome aim-config.php,
// FORA da pasta public_html (ex.: /home/u123456789/domains/ageinmove.pt/aim-config.php).
// Só é preciso usar este exemplo se preferir configurar à mão.
// NUNCA coloque o ficheiro verdadeiro no GitHub.
return [
    'db_host' => 'localhost',
    'db_name' => 'u123456789_ageinmove',
    'db_user' => 'u123456789_ageinmove',
    'db_pass' => 'palavra-passe-da-base-de-dados',
    // 32 bytes aleatórios em base64 (o instalador gera-a). Sem ela os dados cifrados não podem ser lidos.
    'data_key' => '',
    // Código para criar contas ('' = registo fechado)
    'invite_code' => '',
    // Remetente dos emails de reposição da palavra-passe (crie-o em hPanel → Emails)
    'mail_from' => 'no-reply@ageinmove.pt',
    'app_url' => 'https://ageinmove.pt/',
];
