<?php

declare(strict_types=1);

namespace pocketmine\block;

use pocketmine\item\Tool;

class Wool extends Solid
{
    public const WHITE = 0;
    public const ORANGE = 1;
    public const MAGENTA = 2;
    public const LIGHT_BLUE = 3;
    public const YELLOW = 4;
    public const LIME = 5;
    public const PINK = 6;
    public const GRAY = 7;
    public const LIGHT_GRAY = 8;
    public const CYAN = 9;
    public const PURPLE = 10;
    public const BLUE = 11;
    public const BROWN = 12;
    public const GREEN = 13;
    public const RED = 14;
    public const BLACK = 15;

    protected $id = self::WOOL;

    public function __construct($meta = 0)
    {
        $this->meta = $meta;
    }

    public function getHardness()
    {
        return 0.8;
    }

    public function getToolType()
    {
        return Tool::TYPE_SHEARS;
    }

    public function getName(): string
    {
        static $names = [
            0 => "White Wool",
            1 => "Orange Wool",
            2 => "Magenta Wool",
            3 => "Light Blue Wool",
            4 => "Yellow Wool",
            5 => "Lime Wool",
            6 => "Pink Wool",
            7 => "Gray Wool",
            8 => "Light Gray Wool",
            9 => "Cyan Wool",
            10 => "Purple Wool",
            11 => "Blue Wool",
            12 => "Brown Wool",
            13 => "Green Wool",
            14 => "Red Wool",
            15 => "Black Wool",
        ];
        return $names[$this->meta & 0x0f];
    }

    public function getBurnChance(): int
    {
        return 30;
    }

    public function getBurnAbility(): int
    {
        return 60;
    }

}