<?php

declare(strict_types=1);

namespace pocketmine;

use ClassLoader;
use pmmp\thread\Thread as NativeThread;
use pmmp\thread\Worker as NativeWorker;
use pocketmine\thread\ThreadManager;
use ReflectionClass;

/**
 * This class must be extended by all custom threading classes
 */
abstract class Worker extends NativeWorker
{

    /** @var ClassLoader */
    protected $classLoader;

    protected $isKilled = false;

    public function registerClassLoader()
    {
        if (!interface_exists("ClassLoader", false)) {
            require(PATH . "src/spl/ClassLoader.php");
            require(PATH . "src/spl/BaseClassLoader.php");
            require(PATH . "src/pocketmine/CompatibleClassLoader.php");
        }
        if ($this->classLoader !== null) {
            $this->classLoader->register(true);
        }
    }

    public function start(int $options = NativeThread::INHERIT_NONE): bool
    {
        ThreadManager::getInstance()->add($this);

        if (!$this->isRunning() and !$this->isJoined() and !$this->isTerminated()) {
            if ($this->getClassLoader() === null) {
                $this->setClassLoader();
            }
            return parent::start($options);
        }

        return false;
    }

    public function getClassLoader()
    {
        return $this->classLoader;
    }

    public function setClassLoader(ClassLoader $loader = null)
    {
        if ($loader === null) {
            $loader = Server::getInstance()->getLoader();
        }
        $this->classLoader = $loader;
    }

    /**
     * Stops the thread using the best way possible. Try to stop it yourself before calling this.
     */
    public function quit()
    {
        $this->isKilled = true;

        $this->notify();

        if ($this->isRunning()) {
            $this->shutdown();
            $this->notify();
            $this->unstack();
        } elseif (!$this->isJoined()) {
            if (!$this->isTerminated()) {
                $this->join();
            }
        }

        ThreadManager::getInstance()->remove($this);
    }

    public function getThreadName()
    {
        return (new ReflectionClass($this))->getShortName();
    }
}
