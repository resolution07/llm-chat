<?php

declare(strict_types=1);


namespace Resolution07\App\Models;

use Resolution07\App\AbstractModel;

class Deepseek extends AbstractModel
{
    public function getName(): string
    {
        return 'deepseek-r1:7b';
    }

    protected function receiveAnswer(): string
    {
        $answer = parent::receiveAnswer();

        $thinkEndPosition = strpos($answer, '</think>') + strlen('</think>');
        return trim(substr($answer, $thinkEndPosition));
    }
}
