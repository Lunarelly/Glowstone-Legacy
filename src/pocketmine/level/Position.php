<?php

declare(strict_types=1);

namespace pocketmine\level;

use pocketmine\math\Vector3;
use pocketmine\utils\LevelException;

class Position extends Vector3
{
    public ?Level $level = null;
    
    public function __construct(int|float $x = 0, int|float $y = 0, int|float $z = 0, ?Level $level = null)
    {
        $this->x = $x;
        $this->y = $y;
        $this->z = $z;
        $this->level = $level;
    }

    public function add(Vector3|int|float $x, int|float $y = 0, int|float $z = 0)
    {
        if ($x instanceof Vector3) {
            return new Position($this->x + $x->x, $this->y + $x->y, $this->z + $x->z, $this->level);
        } else {
            return new Position($this->x + $x, $this->y + $y, $this->z + $z, $this->level);
        }
    }

    /**
     * Returns a side Vector
     *
     * @return Position
     * @throws LevelException
     */
    public function getSide(int $side, int|float $step = 1)
    {
        if (!$this->isValid()) {
            throw new LevelException("Undefined Level reference");
        }

        return Position::fromObject(parent::getSide($side, $step), $this->level);
    }

    /**
     * Checks if this object has a valid reference to a Level
     */
    public function isValid(): bool
    {
        return $this->level !== null;
    }

    public static function fromObject(Vector3 $pos, ?Level $level = null)
    {
        return new Position($pos->x, $pos->y, $pos->z, $level);
    }

    public function __toString(): string
    {
        return "Position(level=" . ($this->isValid() ? $this->getLevel()->getName() : "null") . ",x=" . $this->x . ",y=" . $this->y . ",z=" . $this->z . ")";
    }
    
    public function getLevel(): ?Level
    {
        return $this->level;
    }

    public function setLevel(Level $level): static
    {
        $this->level = $level;
        return $this;
    }

    /**
     * @return Position
     */
    public function setComponents(int|float $x, int|float $y, int|float $z)
    {
        $this->x = $x;
        $this->y = $y;
        $this->z = $z;
        return $this;
    }

    public function fromObjectAdd(Vector3 $pos, int|float $x, int|float $y, int|float $z)
    {
        if ($pos instanceof Position) {
            $this->level = $pos->level;
        }
        parent::fromObjectAdd($pos, $x, $y, $z);
        return $this;
    }

}
