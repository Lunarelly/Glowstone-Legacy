<?php

declare(strict_types=1);

namespace pocketmine\inventory;

use pocketmine\tile\Hopper;

class HopperInventory extends ContainerInventory
{

    public function __construct(Hopper $tile)
    {
        parent::__construct($tile, InventoryType::get(InventoryType::HOPPER));
    }

    /**
     * @return InventoryHolder
     */
    public function getHolder()
    {
        return $this->holder;
    }
}