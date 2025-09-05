<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

use pocketmine\item\Item;

class ContainerSetSlotPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::CONTAINER_SET_SLOT_PACKET;

    public $windowid;
    public $slot;
    /** @var Item */
    public $item;
    public $hotbarSlot;

    public function decode(): void
    {
        $this->windowid = $this->getByte();
        $this->slot = $this->getShort();
        $this->hotbarSlot = $this->getShort();
        $this->item = $this->getSlot();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->windowid);
        $this->putShort($this->slot);
        $this->putShort($this->hotbarSlot);
        $this->putSlot($this->item);
    }

}
