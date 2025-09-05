<?php

declare(strict_types=1);

namespace pocketmine\item;

use pocketmine\block\Block;

class Skull extends Item
{
    public const SKELETON = 0;
    public const WITHER_SKELETON = 1;
    public const ZOMBIE = 2;
    public const STEVE = 3;
    public const CREEPER = 4;

    public function __construct($meta = 0, $count = 1)
    {
        $this->block = Block::get(Block::SKULL_BLOCK);
        parent::__construct(self::SKULL, $meta, $count, "Skull");
    }

    public function getMaxStackSize(): int
    {
        return 64;
    }

}