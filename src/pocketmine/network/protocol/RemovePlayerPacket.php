<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class RemovePlayerPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::REMOVE_PLAYER_PACKET;

    public $eid;
    public $clientId;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $this->putUUID($this->clientId);
    }

}
