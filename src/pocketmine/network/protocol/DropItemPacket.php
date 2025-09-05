<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class DropItemPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::DROP_ITEM_PACKET;

    public $type;
    public $item;

    public function decode(): void
    {
        $this->type = $this->getByte();
        $this->item = $this->getSlot();
    }

    public function encode(): void
    {

    }

}
