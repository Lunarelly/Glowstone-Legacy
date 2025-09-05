<?php

declare(strict_types=1);

namespace pocketmine\command\defaults;

use pocketmine\command\CommandSender;
use pocketmine\Player;
use pocketmine\utils\TextFormat;

class TransferServerCommand extends VanillaCommand
{

    public function __construct($name)
    {
        parent::__construct(
            $name,
            "%pocketmine.command.transferserver.description",
            "%commands.transferserver.usage",
            ["transfer"]
        );
        $this->setPermission("pocketmine.command.transferserver");
    }

    public function execute(CommandSender $sender, $commandLabel, array $args): bool
    {
        if (!($this->testPermission($sender))) {
            return false;
        }

        if (!($sender instanceof Player)) {
            $sender->sendMessage("Only in-game!");
            return true;
        }

        if (!(isset($args[0]))) {
            $sender->sendMessage("Usage: " . $this->usageMessage);
            return true;
        }

        if (!(isset($args[1]))) {
            $port = 19132;
        } else {
            $port = $args[1];
        }
        $address = $args[0];

        if (!($sender->transfer($address, $port))) {
            $sender->sendMessage(TextFormat::RED . "An error occurred during the transfer");
        }
        return true;
    }
}