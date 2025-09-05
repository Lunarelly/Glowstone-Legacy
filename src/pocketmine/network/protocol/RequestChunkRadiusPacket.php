<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class RequestChunkRadiusPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::REQUEST_CHUNK_RADIUS_PACKET;

    public $radius;

    public function decode(): void
    {
        $this->radius = $this->getInt();
    }

    public function encode(): void
    {

    }
}