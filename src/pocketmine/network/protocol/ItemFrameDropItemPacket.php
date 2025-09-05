<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class ItemFrameDropItemPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::ITEM_FRAME_DROP_ITEM_PACKET;

    public $x;
    public $y;
    public $z;
    public $dropItem;

    public function decode(): void
    {
        $this->z = $this->getInt();
        $this->y = $this->getInt();
        $this->x = $this->getInt();
        $this->dropItem = $this->getSlot();
    }

    public function encode(): void
    {
    }
}