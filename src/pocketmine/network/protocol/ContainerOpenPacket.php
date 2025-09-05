<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class ContainerOpenPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::CONTAINER_OPEN_PACKET;

    public $windowid;
    public $type;
    public $slots;
    public $x;
    public $y;
    public $z;
    public $entityId = -1;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->windowid);
        $this->putByte($this->type);
        $this->putShort($this->slots);
        $this->putInt($this->x);
        $this->putInt($this->y);
        $this->putInt($this->z);
        $this->putLong($this->entityId);
    }

}