<?php

declare(strict_types=1);

namespace pocketmine\event\player;

use pocketmine\event\Cancellable;
use pocketmine\Player;

class PlayerTransferEvent extends PlayerEvent implements Cancellable
{

    /**
     * @var mixed
     */
    public static $handlerList = null;

    /**
     * @var string
     */
    private $address;
    /**
     * @var int
     */
    private $port;

    /**
     * @var string
     */
    private $message;

    /**
     * @param Player $player
     * @param string $address
     * @param int $port
     * @param string $message
     */
    public function __construct(Player $player, string $address, int $port = 19132, string $message = "")
    {
        $this->player = $player;
        $this->address = $address;
        $this->port = $port;
        $this->message = $message;
    }

    /**
     * @return int
     */
    public function getPort(): int
    {
        return $this->port;
    }

    /**
     * @param int $port
     */
    public function setPort(int $port)
    {
        $this->port = $port;
    }

    /**
     * @return string
     */
    public function getAddress(): string
    {
        return $this->address;
    }

    /**
     * @param string $address
     */
    public function setAddress(string $address)
    {
        $this->address = $address;
    }

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * Set the message sent to the target player before teleporting.
     * If null or empty, it won't be sent.
     *
     * @param $message
     */
    public function setMessage($message)
    {
        $this->message = $message;
    }
}