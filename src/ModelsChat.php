<?php

declare(strict_types=1);


namespace Resolution07\App;

class ModelsChat
{
    private ModelInterface $first;
    private ModelInterface $second;
    private OutputInterface $output;

    private int $attempts = 10;
    private string $firstMessage;

    public function __construct(
        ModelInterface $first,
        ModelInterface $second,
        OutputInterface $output
    ) {
        $this->first = $first;
        $this->second = $second;
        $this->output = $output;
        $this->firstMessage = "Я - LLM. Пообщаемся? Мне удобно говорить только на русском";
    }

    public function say(string $firstMessage): ModelsChat
    {
        $this->firstMessage = $firstMessage;
        return $this;
    }

    public function attempt(int $attempt): ModelsChat
    {
        $this->attempts = $attempt;
        return $this;
    }

    public function start(): int
    {
        $firstName = $this->first->getName();
        $secondName = $this->second->getName();
        $firstAnswer = $this->first->addAnswer($this->firstMessage);

        $this->output->writeGreenLine("$firstName говорит: $firstAnswer");

        while ($this->attempts > 0) {
            $secondAnswer = $this->second->tell($firstAnswer);
            $this->output->writeYellowLine("$secondName отвечает: $secondAnswer");
            if ($this->second->canStop()) {
                break;
            }

            $firstAnswer = $this->first->tell($secondAnswer);
            $this->output->writeGreenLine("$firstName отвечает: $firstAnswer");
            if ($this->first->canStop()) {
                break;
            }

            $this->attempts--;
        }

        return 0;
    }
}