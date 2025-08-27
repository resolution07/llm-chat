<?php

declare(strict_types=1);


namespace Resolution07\App\Outputs;

use Resolution07\App\OutputInterface;

class Console implements OutputInterface
{
    private const array COLORS = [
        'black' => '0;30',
        'dark_gray' => '1;30',
        'blue' => '0;34',
        'light_blue' => '1;34',
        'green' => '0;32',
        'light_green' => '1;32',
        'cyan' => '0;36',
        'light_cyan' => '1;36',
        'red' => '0;31',
        'light_red' => '1;31',
        'purple' => '0;35',
        'light_purple' => '1;35',
        'brown' => '0;33',
        'yellow' => '1;33',
        'light_gray' => '0;37',
        'white' => '1;37',
    ];

    public function writeYellowLine(string $message): void
    {
        echo $this->colorize($message, 'yellow') . PHP_EOL;
    }

    public function writeGreenLine(string $message): void
    {
        echo $this->colorize($message, 'green') . PHP_EOL;
    }

    private function colorize(string $message, string $color): string
    {
        $colorCode = self::COLORS[$color] ?? self::COLORS['white'];
        return "\033[{$colorCode}m{$message}\033[0m";
    }
}