<?php

declare(strict_types=1);

namespace pocketmine\command\defaults;

use pocketmine\command\CommandSender;
use pocketmine\command\ConsoleCommandSender;
use pocketmine\event\TranslationContainer;
use pocketmine\Player;

class SayCommand extends VanillaCommand
{

    public function __construct($name)
    {
        parent::__construct(
            $name,
            "%pocketmine.command.say.description",
            "%commands.say.usage"
        );
        $this->setPermission("pocketmine.command.say");
    }

    public function execute(CommandSender $sender, $commandLabel, array $args)
    {
        if (!$this->testPermission($sender)) {
            return true;
        }

        if (count($args) === 0) {
            $sender->sendMessage(new TranslationContainer("commands.generic.usage", [$this->usageMessage]));
            return false;
        }

        $sender->getServer()->broadcastMessage(new TranslationContainer("§7%chat.type.announcement", [$sender instanceof Player ? "§b" . $sender->getName() . "§7" : ($sender instanceof ConsoleCommandSender ? "§bServer§7" : $sender->getName()), "§b" . implode(" ", $args)]));
        return true;
    }
}
