<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class MobArmorEquipmentPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::MOB_ARMOR_EQUIPMENT_PACKET;

    public $eid;
    public $slots = [];

    public function decode(): void
    {
        $this->eid = $this->getLong();
        $this->slots[0] = $this->getSlot();
        $this->slots[1] = $this->getSlot();
        $this->slots[2] = $this->getSlot();
        $this->slots[3] = $this->getSlot();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $this->putSlot($this->slots[0]);
        $this->putSlot($this->slots[1]);
        $this->putSlot($this->slots[2]);
        $this->putSlot($this->slots[3]);
    }

}
