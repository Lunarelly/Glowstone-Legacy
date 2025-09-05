<?php

declare(strict_types=1);

namespace pocketmine\item;

use pocketmine\block\Block;

class Carrot extends Food
{
    public function __construct($meta = 0, $count = 1)
    {
        $this->block = Block::get(Item::CARROT_BLOCK);
        parent::__construct(self::CARROT, 0, $count, ($meta === 1 ? "Golden " : "") . "Carrot");
    }

    public function getFoodRestore(): int
    {
        return $this->meta === 1 ? 6 : 3;
    }

    public function getSaturationRestore(): float
    {
        return $this->meta === 1 ? 14.4 : 6.8;
    }
}
