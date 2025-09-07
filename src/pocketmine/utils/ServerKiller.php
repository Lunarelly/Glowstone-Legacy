<?php

declare(strict_types=1);

namespace pocketmine\utils;

use pocketmine\thread\Thread;
use function pocketmine\kill;

class ServerKiller extends Thread
{
    public function __construct(private readonly int $time = 15)
    {
    }

    public function onRun(): void
    {
        $start = time() + 1;
        $this->synchronized(function (): void {
            $this->wait($this->time * 1000000);
        });
        if (time() - $start >= $this->time) {
            echo "\nTook too long to stop, server was killed forcefully!\n";
            @kill(getmypid());
        }
    }

    public function getThreadName(): string
    {
        return "Server Killer";
    }
}
