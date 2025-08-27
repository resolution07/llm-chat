<?php

declare(strict_types=1);


namespace Resolution07\App;

interface OutputInterface
{
    public function writeYellowLine(string $message): void;

    public function writeGreenLine(string $message): void;
}