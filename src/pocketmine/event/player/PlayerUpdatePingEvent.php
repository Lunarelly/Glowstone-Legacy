<?php

declare(strict_types=1);

namespace pocketmine\event\player;

use pocketmine\Player;

class PlayerUpdatePingEvent extends PlayerEvent
{

    /**
     * @var mixed
     */
    public static $handlerList = null;

    /**
     * @param Player $player
     */
    public function __construct(Player $player)
    {
        $this->player = $player;
    }
}
