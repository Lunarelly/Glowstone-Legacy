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

namespace pocketmine;

use pocketmine\event\TranslationContainer;
use pocketmine\utils\TextFormat;

/**
 * Handles the achievement list and a bit more
 */
abstract class Achievement
{
    /**
     * @var array[]
     */
    public static $list = [
        "openInventory" => [
            "name" => "",
            "requires" => [],
        ],
        "mineWood" => [
            "name" => "Chop some wood",
            "requires" => [
                "openInventory",
            ],
        ],
        "buildWorkBench" => [
            "name" => "Workbench",
            "requires" => [
                "mineWood",
            ],
        ],
        "buildPickaxe" => [
            "name" => "Time to mine",
            "requires" => [
                "buildWorkBench",
            ],
        ],
        "buildFurnace" => [
            "name" => "Hot thing",
            "requires" => [
                "buildPickaxe",
            ],
        ],
        "acquireIron" => [
            "name" => "Acquire iron",
            "requires" => [
                "buildFurnace",
            ],
        ],
        "buildHoe" => [
            "name" => "Build hoe",
            "requires" => [
                "buildWorkBench",
            ],
        ],
        "makeBread" => [
            "name" => "Bread",
            "requires" => [
                "buildHoe",
            ],
        ],
        "bakeCake" => [
            "name" => "It's a lie",
            "requires" => [
                "buildHoe",
            ],
        ],
        "buildBetterPickaxe" => [
            "name" => "Upgrade",
            "requires" => [
                "buildPickaxe",
            ],
        ],
        "buildSword" => [
            "name" => "Ready to fight",
            "requires" => [
                "buildWorkBench",
            ],
        ],
        "diamonds" => [
            "name" => "Diamonds!",
            "requires" => [
                "acquireIron",
            ],
        ],

    ];

    public static function broadcast(Player $player, $achievementId): bool
    {
        if (isset(Achievement::$list[$achievementId])) {
            $translation = new TranslationContainer("chat.type.achievement", [$player->getName(), TextFormat::GREEN . Achievement::$list[$achievementId]["name"]]);
            if (Server::getInstance()->getConfigString("announce-player-achievements", "on") === "on") {
                Server::getInstance()->broadcastMessage($translation);
            } else {
                $player->sendMessage($translation);
            }
            return true;
        }
        return false;
    }

    public static function add($achievementId, $achievementName, array $requires = []): bool
    {
        if (!isset(Achievement::$list[$achievementId])) {
            Achievement::$list[$achievementId] = [
                "name" => $achievementName,
                "requires" => $requires,
            ];
            return true;
        }
        return false;
    }
}