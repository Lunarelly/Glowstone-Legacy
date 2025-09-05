<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class ContainerSetDataPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::CONTAINER_SET_DATA_PACKET;

    public $windowid;
    public $property;
    public $value;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->windowid);
        $this->putShort($this->property);
        $this->putShort($this->value);
    }

}