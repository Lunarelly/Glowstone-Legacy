<?php

declare(strict_types=1);

namespace pocketmine\event\player;

use pocketmine\event\Cancellable;
use pocketmine\Player;

/**
 * Called when a player does an animation
 */
class PlayerAnimationEvent extends PlayerEvent implements Cancellable
{
    public const ARM_SWING = 1;
    public static $handlerList = null;
    private $animationType;

    /**
     * @param Player $player
     * @param int $animation
     */
    public function __construct(Player $player, $animation = self::ARM_SWING)
    {
        $this->player = $player;
        $this->animationType = $animation;
    }

    /**
     * @return int
     */
    public function getAnimationType()
    {
        return $this->animationType;
    }

}