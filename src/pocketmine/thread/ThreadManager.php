<?php

declare(strict_types=1);

namespace pocketmine\thread;

use pmmp\thread\ThreadSafeArray;
use pocketmine\Worker;

class ThreadManager
{
    private static ?self $instance = null;

    private ThreadSafeArray $threads;

    public function __construct()
    {
        $this->threads = new ThreadSafeArray();
    }

    public static function init(): void
    {
        self::$instance = new ThreadManager();
    }

    public static function getInstance(): ?self
    {
        return self::$instance;
    }

    public function add(Worker|Thread $thread): void
    {
        $this->threads[spl_object_hash($thread)] = $thread;
    }

    public function remove(Worker|Thread $thread): void
    {
        unset($this->threads[spl_object_hash($thread)]);
    }

    /**
     * @return Worker[]|Thread[]
     */
    public function getAll(): array
    {
        $array = [];
        foreach ($this->threads as $key => $thread) {
            $array[$key] = $thread;
        }
        return $array;
    }
}