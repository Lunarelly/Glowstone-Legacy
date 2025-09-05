<?php

declare(strict_types=1);

namespace pocketmine\command;

use pocketmine\permission\Permissible;
use pocketmine\Server;

interface CommandSender extends Permissible
{

    /**
     * @param string $message
     */
    public function sendMessage($message);

    /**
     * @return Server
     */
    public function getServer();

    /**
     * @return string
     */
    public function getName();
}