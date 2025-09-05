<?php

declare(strict_types=1);

namespace pocketmine\event\player;

use pocketmine\event\Cancellable;
use pocketmine\Player;

class PlayerUseFishingRodEvent extends PlayerEvent implements Cancellable
{
    public const ACTION_START_FISHING = 0;
    public const ACTION_STOP_FISHING = 1;
    public static $handlerList = null;
    private $action;

    public function __construct(Player $player, int $action = PlayerUseFishingRodEvent::ACTION_START_FISHING)
    {
        $this->player = $player;
        $this->action = $action;
    }

    public function getAction(): int
    {
        return $this->action;
    }
}