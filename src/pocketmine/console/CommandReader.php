<?php

declare(strict_types=1);

namespace pocketmine\console;

use pmmp\thread\ThreadSafeArray;
use pocketmine\thread\Thread;
use pocketmine\utils\Utils;

class CommandReader extends Thread
{
    private bool $shutdown = false;

    public function __construct(protected ThreadSafeArray $buffer = new ThreadSafeArray())
    {
    }

    public function getLine(): ?string
    {
        return $this->buffer->count() !== 0 ? $this->buffer->shift() : null;
    }

    public function quit(): void
    {
        $this->shutdown();
        if (Utils::getOS() != "win") {
            parent::quit();
        }
    }

    public function shutdown(): void
    {
        $this->shutdown = true;
    }

    public function onRun(): void
    {
        $reader = new ConsoleReader();
        while (!$this->shutdown) {
            if (($line = $reader->readLine()) !== null) {
                $this->buffer[] = $line;
            }
        }
    }

    public function getThreadName(): string
    {
        return "Console";
    }
}
