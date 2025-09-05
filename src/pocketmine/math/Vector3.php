<?php

declare(strict_types=1);

namespace pocketmine\math;

use Stringable;

class Vector3 implements Stringable
{
    public const int SIDE_DOWN = 0;
    public const int SIDE_UP = 1;
    public const int SIDE_NORTH = 2;
    public const int SIDE_SOUTH = 3;
    public const int SIDE_WEST = 4;
    public const int SIDE_EAST = 5;

    public function __construct(
        public int|float
 $x = 0,
        public int|float
 $y = 0,
        public int|float
 $z = 0
    ) {}

    public static function getOppositeSide(int $side): int
    {
        return match ($side) {
            self::SIDE_DOWN => self::SIDE_UP,
            self::SIDE_UP => self::SIDE_DOWN,
            self::SIDE_NORTH => self::SIDE_SOUTH,
            self::SIDE_SOUTH => self::SIDE_NORTH,
            self::SIDE_WEST => self::SIDE_EAST,
            self::SIDE_EAST => self::SIDE_WEST,
            default => -1,
        };
    }

    public function getX(): int|float

    {
        return $this->x;
    }

    public function getY(): int|float

    {
        return $this->y;
    }

    public function getZ(): int|float

    {
        return $this->z;
    }

    public function getFloorX(): int
    {
        return (int)floor($this->x);
    }

    public function getFloorY(): int
    {
        return (int)floor($this->y);
    }

    public function getFloorZ(): int
    {
        return (int)floor($this->z);
    }

    /** @return self */
    public function subtract(self|float $x = 0, float $y = 0, float $z = 0)
    {
        if ($x instanceof self) {
            return $this->add(-$x->x, -$x->y, -$x->z);
        } else {
            return $this->add(-$x, -$y, -$z);
        }
    }

    /** @return self */
    public function add(self|float $x, float $y = 0, float $z = 0)
    {
        if ($x instanceof self) {
            return new self($this->x + $x->x, $this->y + $x->y, $this->z + $x->z);
        } else {
            return new self($this->x + $x, $this->y + $y, $this->z + $z);
        }
    }

    /** @return self */
    public function multiply(float $number)
    {
        return new self($this->x * $number, $this->y * $number, $this->z * $number);
    }

    /** @return self */
    public function ceil()
    {
        return new self((int)ceil($this->x), (int)ceil($this->y), (int)ceil($this->z));
    }

    /** @return self */
    public function floor()
    {
        return new self((int)floor($this->x), (int)floor($this->y), (int)floor($this->z));
    }

    /** @return self */
    public function round()
    {
        return new self((int)round($this->x), (int)round($this->y), (int)round($this->z));
    }

    /** @return self */
    public function abs()
    {
        return new self(abs($this->x), abs($this->y), abs($this->z));
    }

    /** @return self */
    public function getSide(int $side, int|float
 $step = 1)
    {
        return match ($side) {
            self::SIDE_DOWN => new self($this->x, $this->y - $step, $this->z),
            self::SIDE_UP => new self($this->x, $this->y + $step, $this->z),
            self::SIDE_NORTH => new self($this->x, $this->y, $this->z - $step),
            self::SIDE_SOUTH => new self($this->x, $this->y, $this->z + $step),
            self::SIDE_WEST => new self($this->x - $step, $this->y, $this->z),
            self::SIDE_EAST => new self($this->x + $step, $this->y, $this->z),
            default => $this
        };
    }

    public function distance(self $pos): float
    {
        return sqrt($this->distanceSquared($pos));
    }

    public function distanceSquared(self $pos): int|float

    {
        return pow($this->x - $pos->x, 2) + pow($this->y - $pos->y, 2) + pow($this->z - $pos->z, 2);
    }

    public function maxPlainDistance(int|float
 $x = 0, int|float
 $z = 0): int|float

    {
        if ($x instanceof self) {
            return $this->maxPlainDistance($x->x, $x->z);
        } elseif ($x instanceof Vector2) {
            return $this->maxPlainDistance($x->x, $x->y);
        } else {
            return max(abs($this->x - $x), abs($this->z - $z));
        }
    }

    public function length(): float
    {
        return sqrt($this->lengthSquared());
    }

    public function lengthSquared(): int|float

    {
        return $this->x * $this->x + $this->y * $this->y + $this->z * $this->z;
    }

    /** @return self */
    public function normalize()
    {
        $len = $this->lengthSquared();
        if ($len > 0) {
            return $this->divide(sqrt($len));
        }
        return new self(0, 0, 0);
    }

    /** @return self */
    public function divide(int|float
 $number)
    {
        return new self($this->x / $number, $this->y / $number, $this->z / $number);
    }

    public function dot(self $v): float
    {
        return $this->x * $v->x + $this->y * $v->y + $this->z * $v->z;
    }

    /** @return self */
    public function cross(self $v)
    {
        return new self(
            $this->y * $v->z - $this->z * $v->y,
            $this->z * $v->x - $this->x * $v->z,
            $this->x * $v->y - $this->y * $v->x
        );
    }

    public function equals(self $v): bool
    {
        return $this->x == $v->x and $this->y == $v->y and $this->z == $v->z;
    }

    /** @return self|null */
    public function getIntermediateWithXValue(self $v, int|float
 $x)
    {
        $xDiff = $v->x - $this->x;
        $yDiff = $v->y - $this->y;
        $zDiff = $v->z - $this->z;

        if (($xDiff * $xDiff) < 0.0000001) {
            return null;
        }

        $f = ($x - $this->x) / $xDiff;

        if ($f < 0 or $f > 1) {
            return null;
        } else {
            return new self($this->x + $xDiff * $f, $this->y + $yDiff * $f, $this->z + $zDiff * $f);
        }
    }

    /** @return self|null */
    public function getIntermediateWithYValue(self $v, int|float
 $y)
    {
        $xDiff = $v->x - $this->x;
        $yDiff = $v->y - $this->y;
        $zDiff = $v->z - $this->z;

        if (($yDiff * $yDiff) < 0.0000001) {
            return null;
        }

        $f = ($y - $this->y) / $yDiff;

        if ($f < 0 or $f > 1) {
            return null;
        } else {
            return new self($this->x + $xDiff * $f, $this->y + $yDiff * $f, $this->z + $zDiff * $f);
        }
    }

    /** @return self|null */
    public function getIntermediateWithZValue(self $v, int|float
 $z)
    {
        $xDiff = $v->x - $this->x;
        $yDiff = $v->y - $this->y;
        $zDiff = $v->z - $this->z;

        if (($zDiff * $zDiff) < 0.0000001) {
            return null;
        }

        $f = ($z - $this->z) / $zDiff;

        if ($f < 0 or $f > 1) {
            return null;
        } else {
            return new self($this->x + $xDiff * $f, $this->y + $yDiff * $f, $this->z + $zDiff * $f);
        }
    }

    /** @return self */
    public function setComponents(int|float
 $x, int|float
 $y, int|float
 $z)
    {
        $this->x = $x;
        $this->y = $y;
        $this->z = $z;
        return $this;
    }

    /** @return self */
    public function fromObjectAdd(self $pos, int|float
 $x, int|float
 $y, int|float
 $z)
    {
        $this->x = $pos->x + $x;
        $this->y = $pos->y + $y;
        $this->z = $pos->z + $z;
        return $this;
    }

    public function __toString(): string
    {
        return "Vector3(x=" . $this->x . ",y=" . $this->y . ",z=" . $this->z . ")";
    }
}
