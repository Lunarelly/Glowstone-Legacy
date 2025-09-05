<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class BlockEventPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::BLOCK_EVENT_PACKET;

    public $x;
    public $y;
    public $z;
    public $case1;
    public $case2;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->x);
        $this->putInt($this->y);
        $this->putInt($this->z);
        $this->putInt($this->case1);
        $this->putInt($this->case2);
    }

}