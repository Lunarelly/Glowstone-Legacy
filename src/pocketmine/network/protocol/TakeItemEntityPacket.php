<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class TakeItemEntityPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::TAKE_ITEM_ENTITY_PACKET;

    public $target;
    public $eid;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->target);
        $this->putLong($this->eid);
    }
}
