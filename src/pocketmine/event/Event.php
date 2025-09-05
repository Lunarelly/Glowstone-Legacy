<?php

declare(strict_types=1);

/**
 * Event related classes
 */

namespace pocketmine\event;

use BadMethodCallException;
use pocketmine\Server;

abstract class Event
{

    /**
     * Any callable event must declare the static variable
     *
     * public static $handlerList = null;
     * public static $eventPool = [];
     * public static $nextEvent = 0;
     *
     * Not doing so will deny the proper event initialization
     */

    protected $eventName = null;
    private $isCancelled = false;

    /**
     * @return string
     */
    final public function getEventName(): string
    {
        return $this->eventName === null ? get_class($this) : $this->eventName;
    }

    /**
     * @return bool
     *
     * @throws BadMethodCallException
     */
    public function isCancelled(): bool
    {
        if (!($this instanceof Cancellable)) {
            throw new BadMethodCallException("Event is not Cancellable");
        }

        /** @var Event $this */
        return $this->isCancelled === true;
    }

    /**
     * @throws BadMethodCallException
     */
    public function setCancelled($value = true): void
    {
        if (!($this instanceof Cancellable)) {
            throw new BadMethodCallException("Event is not Cancellable");
        }
        /** @var Event $this */
        $this->isCancelled = (bool)$value;
    }

    /**
     * @return HandlerList
     */
    public function getHandlers(): HandlerList
    {
        if (static::$handlerList === null) {
            static::$handlerList = new HandlerList();
        }

        return static::$handlerList;
    }

    public function call(): void
    {
        Server::getInstance()->getPluginManager()->callEvent($this);
    }
}