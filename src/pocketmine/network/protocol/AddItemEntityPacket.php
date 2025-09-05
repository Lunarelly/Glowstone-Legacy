<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class AddItemEntityPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::ADD_ITEM_ENTITY_PACKET;

    public $eid;
    public $item;
    public $x;
    public $y;
    public $z;
    public $speedX;
    public $speedY;
    public $speedZ;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $this->putSlot($this->item);
        $this->putFloat($this->x);
        $this->putFloat($this->y);
        $this->putFloat($this->z);
        $this->putFloat($this->speedX);
        $this->putFloat($this->speedY);
        $this->putFloat($this->speedZ);
    }

}
