<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class ChunkRadiusUpdatePacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::CHUNK_RADIUS_UPDATE_PACKET;

    public $radius;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->radius);
    }
}