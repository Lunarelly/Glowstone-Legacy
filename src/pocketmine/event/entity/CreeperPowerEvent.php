<?php

declare(strict_types=1);

namespace pocketmine\event\entity;

use pocketmine\entity\Creeper;
use pocketmine\entity\Lightning;
use pocketmine\event\Cancellable;

class CreeperPowerEvent extends EntityEvent implements Cancellable
{
    public const CAUSE_SET_ON = 0;
    public const CAUSE_SET_OFF = 1;
    public const CAUSE_LIGHTNING = 2;
    public static $handlerList = null;
    /** @var  Lightning */
    private $lightning;

    private $cause;

    public function __construct(Creeper $creeper, ?Lightning $lightning = null, int $cause = self::CAUSE_LIGHTNING)
    {
        $this->entity = $creeper;
        $this->lightning = $lightning;
        $this->cause = $cause;
    }

    public function getLightning()
    {
        return $this->lightning;
    }

    public function getCause()
    {
        return $this->cause;
    }
}
