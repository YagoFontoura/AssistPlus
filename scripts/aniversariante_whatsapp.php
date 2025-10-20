<?php
$lista_contatos = [
    ["nome" => "Yago", "numero" => "5521988953219"]
];

$server_url = "localhost"; // Substitua pela URL correta da Evolution API
$instance = "teste_disparo";          // Substitua pela sua instância
$apikey = "test";              // Substitua pela sua API Key

foreach ($lista_contatos as $contato) {
    $nome = $contato['nome'];
    $numero_formatado = $contato['numero'] . "@s.whatsapp.net";

    $mensagem = <<<EOT
//Mensagem
EOT;

    $postFields = [
        "number" => $numero_formatado,
        "options" => [
            "delay" => 1000,
            "presence" => "composing"
        ],
        "textMessage" => [
            "text" => $mensagem
        ]
    ];

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => "http://$server_url/message/sendText/$instance",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($postFields),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "apikey: $apikey"
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        echo "Erro ao enviar para $nome ({$contato['numero']}): $err\n";
    } else {
        echo "Mensagem enviada para $nome ({$contato['numero']}): $response\n";
    }
}
