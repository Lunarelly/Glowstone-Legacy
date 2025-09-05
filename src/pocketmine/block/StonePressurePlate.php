<?php

declare(strict_types=1);

namespace pocketmine\block;

class StonePressurePlate extends PressurePlate
{
    protected $id = self::STONE_PRESSURE_PLATE;

    public function getName(): string
    {
        return "Stone Pressure Plate";
    }
}