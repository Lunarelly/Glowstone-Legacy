<?php

declare(strict_types=1);

namespace pocketmine\item;

use pocketmine\block\Block;

class Dye extends Item
{
    public const BLACK = 0;
    public const RED = 1;
    public const GREEN = 2;
    public const BROWN = 3;
    public const BLUE = 4;
    public const PURPLE = 5;
    public const CYAN = 6;
    public const SILVER = 7;
    public const GRAY = 8;
    public const PINK = 9;
    public const LIME = 10;
    public const YELLOW = 11;
    public const LIGHT_BLUE = 12;
    public const MAGENTA = 13;
    public const ORANGE = 14;
    public const WHITE = 15;

    public function __construct($meta = 0, $count = 1)
    {
        if ($meta === 3) {
            $this->block = Block::get(Item::COCOA_BLOCK);
            parent::__construct(self::DYE, 3, $count, "Cocoa Beans");
        } else {
            parent::__construct(self::DYE, $meta, $count, $this->getNameByMeta($meta));
        }
    }

    public function getNameByMeta(int $meta): string
    {
        switch ($meta) {
            case self::BLACK:
                return "Ink Sac";
            case self::RED:
                return "Rose Red";
            case self::GREEN:
                return "Cactus Green";
            case self::BROWN:
                return "Cocoa Beans";
            case self::BLUE:
                return "Lapis Lazuli";
            case self::PURPLE:
                return "Purple Dye";
            case self::CYAN:
                return "Cyan Dye";
            case self::SILVER:
                return "Light Gray Dye";
            case self::GRAY:
                return "Gray Dye";
            case self::PINK:
                return "Pink Dye";
            case self::LIME:
                return "Lime Dye";
            case self::YELLOW:
                return "Dandelion Yellow";
            case self::LIGHT_BLUE:
                return "Light Blue Dye";
            case self::MAGENTA:
                return "Magenta Dye";
            case self::ORANGE:
                return "Orange Dye";
            case self::WHITE:
                return "Bone Meal";
            default:
                return "Dye";
        }
    }
}
