<?php

declare(strict_types=1);

namespace pocketmine\command\defaults;

use pocketmine\command\CommandSender;
use pocketmine\network\protocol\ProtocolInfo;

class VersionCommand extends VanillaCommand
{

    public function __construct($name)
    {
        parent::__construct(
            $name,
            "%pocketmine.command.version.description",
            "%pocketmine.command.version.usage",
            ["ver", "about"]
        );
        $this->setPermission("pocketmine.command.version");
    }

    public function execute(CommandSender $sender, $commandLabel, array $args): bool
    {
        if (!$this->testPermission($sender)) {
            return false;
        }

        $sender->sendMessage("§eThis server is running §l§6" . $sender->getServer()->getName() . "§r§e v" . $sender->getServer()->getVersion());
        $sender->sendMessage("§eAuthor: §c" . $sender->getServer()->getCodename());
        $sender->sendMessage("§eAPI: §c" . $sender->getServer()->getApiVersion());
        $sender->sendMessage("§eMCPE Version: §c" . $sender->getServer()->getMinecraftVersion() . " §6(" . ProtocolInfo::CURRENT_PROTOCOL . ")");
        $sender->sendMessage("§ePHP Version: §c" . PHP_VERSION);
        $sender->sendMessage("§eSystem: §c" . $sender->getServer()->getServerOS());
        return true;
    }
}