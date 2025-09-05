<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class ChangeDimensionPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::CHANGE_DIMENSION_PACKET;

    public const int DIMENSION_NORMAL = 0;
    public const int DIMENSION_NETHER = 1;

    public int $dimension;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->dimension);
        $this->putByte(0);
    }
}