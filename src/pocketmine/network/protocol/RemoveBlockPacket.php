<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class RemoveBlockPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::REMOVE_BLOCK_PACKET;

    public $eid;
    public $x;
    public $y;
    public $z;

    public function decode(): void
    {
        $this->eid = $this->getLong();
        $this->x = $this->getInt();
        $this->z = $this->getInt();
        $this->y = $this->getByte();
    }

    public function encode(): void
    {

    }

}
