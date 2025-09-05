<?php

declare(strict_types=1);

namespace pocketmine\inventory;

/**
 * Saves all the information regarding default inventory sizes and types
 */
interface SlotType
{
    public const RESULT = 0;

    public const CRAFTING = 1; //Not used in Minecraft: PE yet

    public const ARMOR = 2;

    public const CONTAINER = 3;

    public const HOTBAR = 4;

    public const FUEL = 5;
}