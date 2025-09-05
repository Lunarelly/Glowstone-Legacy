<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class RespawnPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::RESPAWN_PACKET;

    public $x;
    public $y;
    public $z;

    public function decode(): void
    {
        $this->x = $this->getFloat();
        $this->y = $this->getFloat();
        $this->z = $this->getFloat();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putFloat($this->x);
        $this->putFloat($this->y);
        $this->putFloat($this->z);
    }

}
