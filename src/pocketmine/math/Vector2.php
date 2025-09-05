<?php

declare(strict_types=1);

namespace pocketmine\math;

use pocketmine\utils\Random;
use Stringable;

class Vector2 implements Stringable
{
    public function __construct(
        public int|float
 $x = 0,
        public int|float
 $y = 0
    ) {}

    public static function createRandomDirection(Random $random): self
    {
        return VectorMath::getDirection2D($random->nextFloat() * 2 * pi());
    }

    public function getX(): int|float

    {
        return $this->x;
    }

    public function getY(): int|float

    {
        return $this->y;
    }

    public function getFloorX(): int
    {
        return (int)$this->x;
    }

    public function getFloorY(): int
    {
        return (int)$this->y;
    }

    public function subtract(self|int|float
 $x, int|float
 $y = 0): self
    {
        if ($x instanceof self) {
            return $this->add(-$x->x, -$x->y);
        } else {
            return $this->add(-$x, -$y);
        }
    }

    public function add(self|int|float
 $x, int|float
 $y = 0): self
    {
        if ($x instanceof self) {
            return $this->add($x->x, $x->y);
        } else {
            return new self($this->x + $x, $this->y + $y);
        }
    }

    public function ceil(): self
    {
        return new self((int)($this->x + 1), (int)($this->y + 1));
    }

    public function floor(): self
    {
        return new self((int)$this->x, (int)$this->y);
    }

    public function round(): self
    {
        return new self(round($this->x), round($this->y));
    }

    public function abs(): self
    {
        return new self(abs($this->x), abs($this->y));
    }

    public function multiply($number): self
    {
        return new self($this->x * $number, $this->y * $number);
    }

    public function distance(self|int|float
 $x, int|float
 $y = 0): float
    {
        if ($x instanceof self) {
            return sqrt($this->distanceSquared($x->x, $x->y));
        } else {
            return sqrt($this->distanceSquared($x, $y));
        }
    }

    public function distanceSquared(self|int|float
 $x, int|float
 $y = 0): int|float

    {
        if ($x instanceof self) {
            return $this->distanceSquared($x->x, $x->y);
        } else {
            return pow($this->x - $x, 2) + pow($this->y - $y, 2);
        }
    }

    public function length(): float
    {
        return sqrt($this->lengthSquared());
    }

    public function lengthSquared(): int|float

    {
        return $this->x * $this->x + $this->y * $this->y;
    }

    public function normalize(): self
    {
        $len = $this->lengthSquared();
        if ($len != 0) {
            return $this->divide(sqrt($len));
        }
        return new self(0, 0);
    }

    public function divide(int|float
 $number): self
    {
        return new self($this->x / $number, $this->y / $number);
    }

    public function dot(self $v): int|float

    {
        return $this->x * $v->x + $this->y * $v->y;
    }

    public function __toString(): string
    {
        return "Vector3(x=" . $this->x . ",y=" . $this->y . ")";
    }
}