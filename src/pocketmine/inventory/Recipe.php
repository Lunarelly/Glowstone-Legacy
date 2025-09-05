<?php

declare(strict_types=1);

namespace pocketmine\inventory;

use pocketmine\item\Item;
use pocketmine\utils\UUID;

interface Recipe
{

    /**
     * @return Item
     */
    public function getResult();

    public function registerToCraftingManager();

    /**
     * @return UUID
     */
    public function getId();
}