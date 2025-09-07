<?php

declare(strict_types=1);

namespace pocketmine\scheduler;

use pocketmine\thread\Worker;
use ThreadedLogger;
use Throwable;

class AsyncWorker extends Worker
{
    public function __construct(
        private readonly ThreadedLogger $logger,
        private readonly int $id
    ) {}

    public function onRun(): void
    {
        $this->registerClassLoader();
        gc_enable();
        ini_set("memory_limit", -1);

        global $store;
        $store = [];
    }

    public function handleException(Throwable $e): void
    {
        $this->logger->logException($e);
    }

    public function getThreadName(): string
    {
        return "Asynchronous Worker #" . $this->id;
    }
}
