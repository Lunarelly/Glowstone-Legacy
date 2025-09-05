<?php

declare(strict_types=1);

namespace pocketmine\block;

use pocketmine\item\Item;
use pocketmine\item\Tool;

class Sandstone extends Solid
{

    public const NORMAL = 0;
    public const CHISELED = 1;
    public const SMOOTH = 2;

    protected $id = self::SANDSTONE;

    public function __construct($meta = 0)
    {
        $this->meta = $meta;
    }

    public function getHardness()
    {
        return 0.8;
    }

    public function getName(): string
    {
        static $names = [
            0 => "Sandstone",
            1 => "Chiseled Sandstone",
            2 => "Smooth Sandstone",
            3 => "",
        ];
        return $names[$this->meta & 0x03];
    }

    public function getToolType()
    {
        return Tool::TYPE_PICKAXE;
    }

    public function getDrops(Item $item): array
    {
        if ($item->isPickaxe() >= 1) {
            return [
                [$this->id, $this->meta & 0x03, 1],
            ];
        } else {
            return [];
        }
    }

}