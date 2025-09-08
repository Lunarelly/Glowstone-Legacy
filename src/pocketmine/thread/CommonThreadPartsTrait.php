<?php

declare(strict_types=1);

namespace pocketmine\thread;

use ClassLoader;
use pmmp\thread\Thread as NativeThread;
use pocketmine\Server;
use ReflectionClass;
use const pocketmine\PATH;

trait CommonThreadPartsTrait
{
    protected ?ClassLoader $classLoader = null;
    protected bool $isKilled = false;

    public function registerClassLoader(): void
    {
        if (!interface_exists("ClassLoader", false)) {
            require(PATH . "src/spl/ClassLoader.php");
            require(PATH . "src/spl/BaseClassLoader.php");
            require(PATH . "src/pocketmine/utils/CompatibleClassLoader.php");
        }
        $this->classLoader?->register(true);
    }

    public function start(int $options = NativeThread::INHERIT_NONE): bool
    {
        ThreadManager::getInstance()->add($this);
        if ($this->getClassLoader() === null) {
            $this->setClassLoader();
        }
        return parent::start($options);
    }

    public function getClassLoader(): ?ClassLoader
    {
        return $this->classLoader;
    }

    final public function run(): void
    {
        error_reporting(-1);
        $this->registerClassLoader();
        $this->onRun();
        $this->isKilled = true;
    }

    abstract public function onRun(): void;

    public function setClassLoader(?ClassLoader $loader = null): void
    {
        if ($loader === null) {
            $loader = Server::getInstance()->getLoader();
        }
        $this->classLoader = $loader;
    }

    public function quit(): void
    {
        $this->isKilled = true;

        if (!$this->isJoined()) {
            $this->notify();
            $this->join();
        }

        ThreadManager::getInstance()->remove($this);
    }

    public function getThreadName(): string
    {
        return new ReflectionClass($this)->getShortName();
    }
}