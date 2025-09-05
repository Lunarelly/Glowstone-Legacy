<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class SetPlayerGameTypePacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::SET_PLAYER_GAMETYPE_PACKET;

    public $gamemode;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->gamemode);
    }
}