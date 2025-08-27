<?php

declare(strict_types=1);


namespace Resolution07\App\Models;

use Resolution07\App\AbstractModel;

class Gemma extends AbstractModel
{
    public function getName(): string
    {
        return 'gemma3:12b';
    }
}
