<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class AnimatePacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::ANIMATE_PACKET;

    public $action;
    public $eid;

    public function decode(): void
    {
        $this->action = $this->getByte();
        $this->eid = $this->getLong();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->action);
        $this->putLong($this->eid);
    }
}