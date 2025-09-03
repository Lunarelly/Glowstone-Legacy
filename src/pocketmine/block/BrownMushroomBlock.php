<?php

declare(strict_types=1);

/**
 *
 *    ____ _                   _
 *  / ___| | _____      _____| |_ ___  _ __   ___
 * | |  _| |/ _ \ \ /\ / / __| __/ _ \| '_ \ / _ \
 * | |_| | | (_) \ V  V /\__ \ || (_) | | | |  __/
 *  \____|_|\___/ \_/\_/ |___/\__\___/|_| |_|\___|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author Glowstone (Lunarelly)
 * @link https://github.com/Lunarelly
 *
 */

namespace pocketmine\block;

use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;

class BrownMushroomBlock extends Solid
{
    const BROWN = 14;

    protected $id = self::BROWN_MUSHROOM_BLOCK;

    public function __construct($meta = 14)
    {
        $this->meta = $meta;
    }

    public function canBeActivated(): bool
    {
        return true;
    }

    public function getName(): string
    {
        return "Brown Mushroom Block";
    }

    public function getHardness()
    {
        return 0.2;
    }

    public function getResistance()
    {
        return 1;
    }

    public function getDrops(Item $item): array
    {
        if ($item->getEnchantmentLevel(Enchantment::TYPE_MINING_SILK_TOUCH) > 0) {
            return [
                [Item::BROWN_MUSHROOM_BLOCK, self::BROWN, 1],
            ];
        } else {
            return [
                [Item::BROWN_MUSHROOM, 0, mt_rand(0, 2)],
            ];
        }
    }
}
