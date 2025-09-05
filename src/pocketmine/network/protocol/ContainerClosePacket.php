<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class ContainerClosePacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::CONTAINER_CLOSE_PACKET;

    public $windowid;

    public function decode(): void
    {
        $this->windowid = $this->getByte();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->windowid);
    }

}