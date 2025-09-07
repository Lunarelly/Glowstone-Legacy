<?php

declare(strict_types=1);

namespace pocketmine\block;

use pocketmine\item\Item;

class Comparator extends RedstoneSource
{
    protected $id = self::UNPOWERED_COMPORATOR;

    public function __construct($meta = 0)
    {
        $this->meta = $meta;
    }

    public function getName(): string
    {
        return "Comparator";
    }

    public function getStrength()
    {
        return 15;
    }

    public function isActivated(?Block $from = null)
    {
        return false;
    }

    public function onBreak(Item $item)
    {
        $this->getLevel()->setBlock($this, new Air(), true);
    }

    public function getDrops(Item $item): array
    {
        return [
            [Item::COMPARATOR, 0, 1]
        ];
    }
}
