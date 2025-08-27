<?php

declare(strict_types=1);


namespace Resolution07\App;

abstract class AbstractModel implements ModelInterface
{
    public const string USER_ROLE_NAME = 'user';
    public const string SYSTEM_ROLE_NAME = 'system';
    public const string ASSISTANT_ROLE_NAME = 'assistant';

    protected ClientInterface $client;
    protected ModelConfiguration $configuration;
    protected array $messages;
    protected string $lastAnswer;

    public function __construct(ModelConfiguration $configuration, ClientInterface $client)
    {
        $this->client = $client;
        $this->configuration = $configuration;
        $this->lastAnswer = '';
        $this->initialize();
    }

    public function tell(string $message): string
    {
        $this->pushQuestion($message);
        $answer = $this->receiveAnswer();
        $this->pushAnswer($answer);

        return $answer;
    }

    public function getMessages(): array
    {
        return $this->messages;
    }

    public function addAnswer(string $message): string
    {
        $this->pushAnswer($message);
        return $message;
    }

    public function canStop(): bool
    {
        return str_contains($this->lastAnswer, $this->configuration->stopWord);
    }

    protected function initialize(): void
    {
        $this->messages = [
            [
                'role' => static::SYSTEM_ROLE_NAME,
                'content' => trim($this->configuration->behavior)
            ]
        ];
    }

    protected function receiveAnswer(): string
    {
        return $this->client->receiveAnswer($this->messages, $this->getName());
    }

    protected function pushQuestion(string $message): void
    {
        $this->messages[] = ['role' => static::USER_ROLE_NAME, 'content' => $message];
    }

    protected function pushAnswer(string $message): void
    {
        $this->lastAnswer = $message;
        $this->messages[] = ['role' => static::ASSISTANT_ROLE_NAME, 'content' => $message];
    }

    abstract public function getName(): string;
}