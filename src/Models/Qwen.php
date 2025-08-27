<?php

declare(strict_types=1);


namespace Resolution07\App\Models;

use Resolution07\App\AbstractModel;

class Qwen extends AbstractModel
{
    public function getName(): string
    {
        return 'qwen2.5';
    }
}
