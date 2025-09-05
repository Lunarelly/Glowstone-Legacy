<?php

declare(strict_types=1);

namespace pocketmine\event\player;

use pocketmine\entity\Human;
use pocketmine\event\Cancellable;
use pocketmine\Player;

class PlayerExhaustEvent extends PlayerEvent implements Cancellable
{
    public const CAUSE_ATTACK = 1;
    public const CAUSE_DAMAGE = 2;
    public const CAUSE_MINING = 3;
    public const CAUSE_HEALTH_REGEN = 4;
    public const CAUSE_POTION = 5;
    public const CAUSE_WALKING = 6;
    public const CAUSE_SNEAKING = 7;
    public const CAUSE_SWIMMING = 8;
    public const CAUSE_JUMPING = 10;
    public const CAUSE_CUSTOM = 11;
    public const CAUSE_FLAG_SPRINT = 0x10000;
    public static $handlerList = null;
    /** @var float */
    private $amount;

    public function __construct(Human $human, float $amount, int $cause)
    {
        $this->player = $human;
        $this->amount = $amount;
    }

    /**
     * @return Human|Player
     */
    public function getPlayer()
    {
        return $this->player;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function setAmount(float $amount)
    {
        $this->amount = $amount;
    }
}
