<?php

declare(strict_types=1);


namespace Resolution07\App;

final readonly class ModelConfiguration
{
    public string $behavior;
    public string $stopWord;

    public function __construct(
        string $behavior,
        string $stopWord
    ) {
        $this->behavior = $behavior;
        $this->stopWord = $stopWord;
    }
}