<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class HurtArmorPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::HURT_ARMOR_PACKET;

    public $health;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->health);
    }

}