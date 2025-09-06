<?php

declare(strict_types=1);

namespace pocketmine\command;

use pmmp\thread\ThreadSafeArray;
use pocketmine\console\ConsoleReader;
use pocketmine\thread\Thread;
use pocketmine\utils\MainLogger;
use pocketmine\utils\Utils;

class CommandReader extends Thread
{
    protected ThreadSafeArray $buffer;
    private bool $shutdown = false;
    private MainLogger $logger;

    public function __construct($logger)
    {
        $this->logger = $logger;
        $this->buffer = new ThreadSafeArray();
    }

    /**
     * Reads a line from console, if available. Returns null if not available
     */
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

    public function run(): void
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
