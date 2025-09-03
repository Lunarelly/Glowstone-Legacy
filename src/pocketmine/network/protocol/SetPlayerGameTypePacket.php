<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class SetPlayerGameTypePacket extends DataPacket
{
    const NETWORK_ID = Info::SET_PLAYER_GAMETYPE_PACKET;

    public $gamemode;

    public function decode()
    {
    }

    public function encode()
    {
        $this->reset();
        $this->putInt($this->gamemode);
    }
}