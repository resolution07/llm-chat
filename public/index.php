<?php

use Resolution07\App\Client\Client;
use Resolution07\App\ModelConfiguration;
use Resolution07\App\Models\Gemma;
use Resolution07\App\Models\Qwen;
use Resolution07\App\ModelsChat;
use Resolution07\App\Outputs\Console;

require __DIR__ . '/../vendor/autoload.php';


function main(): int
{
    echo '-----Start-----' . PHP_EOL;

    $b1 = file_get_contents('model1-prompt.txt');
    $b2 = file_get_contents('model2-prompt.txt');

    (new ModelsChat(
        new Gemma(
            new ModelConfiguration($b1, '</stop>'),
            new Client()
        ),
        new Qwen(
            new ModelConfiguration($b2, '</stop>'),
            new Client()
        ),
        new Console()
    ))->say("Приступим!")
        ->attempt(10)
        ->start();

    echo '-----End-----' . PHP_EOL;

    return 0;
}


try {
    main();
} catch (Throwable $e) {
    echo $e->getMessage();
    var_dump($e->getMessage());
}