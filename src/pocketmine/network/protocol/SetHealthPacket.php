<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class SetHealthPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::SET_HEALTH_PACKET;

    public $health;

    public function decode(): void
    {
        $this->health = $this->getInt();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->health);
    }

}