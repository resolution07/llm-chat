<?php

declare(strict_types=1);


namespace Resolution07\App;

interface ClientInterface
{
    public function receiveAnswer(array $messages, string $model): string;
}