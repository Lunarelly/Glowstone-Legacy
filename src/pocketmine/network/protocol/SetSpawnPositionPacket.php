<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class SetSpawnPositionPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::SET_SPAWN_POSITION_PACKET;

    public $x;
    public $y;
    public $z;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->x);
        $this->putInt($this->y);
        $this->putInt($this->z);
    }
}
