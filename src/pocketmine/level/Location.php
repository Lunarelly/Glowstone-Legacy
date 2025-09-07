<?php

declare(strict_types=1);

namespace pocketmine\level;

use pocketmine\math\Vector3;

class Location extends Position
{
    public float $yaw;
    public float $pitch;

    public function __construct(
        int|float $x = 0,
        int|float $y = 0,
        int|float $z = 0,
        float $yaw = 0.0,
        float $pitch = 0.0,
        ?Level $level = null
    ) {
        $this->x = $x;
        $this->y = $y;
        $this->z = $z;
        $this->yaw = $yaw;
        $this->pitch = $pitch;
        $this->level = $level;
    }

    /**
     * @param Vector3 $pos
     * @param Level|null $level default null
     * @param float $yaw default 0.0
     * @param float $pitch default 0.0
     *
     * @return Location
     */
    public static function fromObject(Vector3 $pos, ?Level $level = null, float $yaw = 0.0, float $pitch = 0.0)
    {
        return new Location($pos->x, $pos->y, $pos->z, $yaw, $pitch, ($level === null) ? (($pos instanceof Position) ? $pos->level : null) : $level);
    }

    public function add(Vector3|int|float $x, int|float $y = 0, int|float $z = 0, float $yaw = 0, float $pitch = 0)
    {
        if ($x instanceof Location) {
            return new Location($this->x + $x->x, $this->y + $x->y, $this->z + $x->z, $this->yaw + $x->yaw, $this->pitch + $x->pitch, $this->level);
        } else {
            return new Location($this->x + $x, $this->y + $y, $this->z + $z, $this->yaw + $yaw, $this->pitch + $pitch, $this->level);
        }
    }

    public function getYaw(): float
    {
        return $this->yaw;
    }

    public function getPitch(): float
    {
        return $this->pitch;
    }

    public function fromObjectAdd(Vector3 $pos, int|float $x, int|float $y, int|float $z)
    {
        if ($pos instanceof Location) {
            $this->yaw = $pos->yaw;
            $this->pitch = $pos->pitch;
        }
        parent::fromObjectAdd($pos, $x, $y, $z);
        return $this;
    }

    public function __toString(): string
    {
        return "Location (level=" . ($this->isValid() ? $this->getLevel()->getName() : "null") . ", x=$this->x, y=$this->y, z=$this->z, yaw=$this->yaw, pitch=$this->pitch)";
    }
}
