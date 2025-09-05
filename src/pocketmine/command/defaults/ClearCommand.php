<?php

declare(strict_types=1);

namespace pocketmine\command\defaults;

use pocketmine\command\CommandSender;
use pocketmine\item\Item;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class ClearCommand extends VanillaCommand
{

    public function __construct($name)
    {
        parent::__construct(
            $name,
            "%pocketmine.command.clear.description",
            "/clear <all|armor> <player>",
            ["clearinventory"]
        );
        $this->setPermission("pocketmine.command.clear");
    }

    public function execute(CommandSender $sender, $commandLabel, array $args): bool
    {
        if (!($this->testPermission($sender))) {
            return false;
        }

        if (count($args) < 2) {
            $sender->sendMessage("Usage: " . $this->usageMessage);
            return true;
        }

        $player = Server::getInstance()->getPlayer($args[1]);

        if ($player === null) {
            $sender->sendMessage(TextFormat::RED . "Player not found");
            return true;
        }

        $inventory = $player->getInventory();

        switch ($args[0]) {
            case "all":
                $inventory->clearAll();

                $player->sendMessage("Your inventory have been cleared!");
                $sender->sendMessage("You have cleared " . $player->getName() . "'s inventory!");
                break;

            case "armor":
                $inventory->setHelmet(Item::get(Item::AIR, 0, 0));
                $inventory->setChestplate(Item::get(Item::AIR, 0, 0));
                $inventory->setLeggings(Item::get(Item::AIR, 0, 0));
                $inventory->setBoots(Item::get(Item::AIR, 0, 0));

                $player->sendMessage("Your armor inventory have been cleared!");
                $sender->sendMessage("You have cleared " . $player->getName() . "'s armor inventory!");
                break;

            default:
                $sender->sendMessage("Usage: " . $this->usageMessage);
                break;
        }
        return true;
    }
}