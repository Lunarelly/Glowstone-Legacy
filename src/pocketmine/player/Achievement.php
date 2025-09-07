<?php

declare(strict_types=1);

namespace pocketmine\player;

use pocketmine\event\TranslationContainer;
use pocketmine\Player;
use pocketmine\Server;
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