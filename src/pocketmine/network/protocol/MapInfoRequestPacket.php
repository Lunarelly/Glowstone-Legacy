<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class MapInfoRequestPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::MAP_INFO_REQUEST_PACKET;

    public $mapId;

    public function decode(): void
    {
        $this->mapId = $this->getLong();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->mapId);
    }
}