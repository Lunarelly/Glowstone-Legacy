<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class SetEntityLinkPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::SET_ENTITY_LINK_PACKET;

    public const TYPE_REMOVE = 0;
    public const TYPE_RIDE = 1;
    public const TYPE_PASSENGER = 2;
    public $from;
    public $to;
    public $type;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->from);
        $this->putLong($this->to);
        $this->putByte($this->type);
    }

}
