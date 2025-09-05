<?php

declare(strict_types=1);

namespace pocketmine\math;

abstract class VectorMath
{
    public static function getDirection2D(float $azimuth): Vector2
    {
        return new Vector2(cos($azimuth), sin($azimuth));
    }
}