<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class MobEquipmentPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::MOB_EQUIPMENT_PACKET;

    public $eid;
    public $item;
    public $slot;
    public $selectedSlot;

    public function decode(): void
    {
        $this->eid = $this->getLong();
        $this->item = $this->getSlot();
        $this->slot = $this->getByte();
        $this->selectedSlot = $this->getByte();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $this->putSlot($this->item);
        $this->putByte($this->slot);
        $this->putByte($this->selectedSlot);
    }

}
