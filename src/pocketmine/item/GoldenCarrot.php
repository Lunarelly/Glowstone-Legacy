<?php

declare(strict_types=1);

namespace pocketmine\item;

class GoldenCarrot extends Food
{
    public function __construct($meta = 0, $count = 1)
    {
        parent::__construct(self::GOLDEN_CARROT, $meta, $count, ($meta === 1 ? "Golden " : "") . "Carrot");
    }

    public function getFoodRestore(): int
    {
        return $this->meta === 1 ? 6 : 1;
    }

    public function getSaturationRestore(): float
    {
        return 14.4;
    }
}
