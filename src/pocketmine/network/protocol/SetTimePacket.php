<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class SetTimePacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::SET_TIME_PACKET;

    public $time;
    public $started = true;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->time);
        $this->putByte($this->started ? 1 : 0);
    }
}