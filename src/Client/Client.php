<?php

declare(strict_types=1);


namespace Resolution07\App\Client;

use GuzzleHttp\RequestOptions;
use Resolution07\App\ClientInterface;

class Client implements ClientInterface
{
    const string URL = 'http://host.docker.internal:11434/api/chat';
    protected \GuzzleHttp\Client $client;

    public function __construct()
    {
        $this->client = new \GuzzleHttp\Client();
    }

    public function receiveAnswer(array $messages, string $model): string
    {
        $response = $this->client->post(static::URL, [
            RequestOptions::JSON => [
                'model' => $model,
                'messages' => $messages,
                'stream' => false
            ],
            RequestOptions::HEADERS => [
                'Content-Type' => 'application/json',
                'Connection' => 'keep-alive'
            ]
        ]);

        $rawBodyContent = $response->getBody()->getContents();
        $ollamaResponse = json_decode($rawBodyContent, true);

        return $ollamaResponse['message']['content'];
    }
}
