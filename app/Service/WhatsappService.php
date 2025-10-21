<?php

namespace App\Service;

use GuzzleHttp\Client;

class WhatsappService
{
    private $serverUrl;
    private $instance;
    private $apiKey;

    public function __construct($serverUrl, $instance, $apiKey)
    {
        $this->serverUrl = $serverUrl;
        $this->instance = $instance;
        $this->apiKey = $apiKey;
    }
    public function sendText(string $message, string $number, int $delay = 3000)
    {
        $client = new \GuzzleHttp\Client();
        $client->request("POST", "https://{$this->serverUrl}/message/sendText/{$this->instance}", [
            "headers" => [
                "apikey" => $this->apiKey
            ],
            "json" => [
                "number" => $number,
                "text" => $message
            ]
        ]);
    }
}
