<?php

declare(strict_types=1);


namespace Resolution07\App;

interface ModelInterface
{
    public function tell(string $message): string;

    public function addAnswer(string $message): string;

    public function getName(): string;

    public function getMessages(): array;

    public function canStop(): bool;
}