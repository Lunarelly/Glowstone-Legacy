<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class PlayerInputPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::PLAYER_INPUT_PACKET;

    public $motX;
    public $motY;

    public $jumping;
    public $sneaking;

    public function decode(): void
    {
        $this->motX = $this->getFloat();
        $this->motY = $this->getFloat();
        $flags = $this->getByte();
        $this->jumping = (($flags & 0x80) > 0);
        $this->sneaking = (($flags & 0x40) > 0);
    }

    public function encode(): void
    {

    }

}
