<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class RemoveEntityPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::REMOVE_ENTITY_PACKET;

    public $eid;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
    }

}
