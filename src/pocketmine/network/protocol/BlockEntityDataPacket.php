<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class BlockEntityDataPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::BLOCK_ENTITY_DATA_PACKET;

    public $x;
    public $y;
    public $z;
    public $namedtag;

    public function decode(): void
    {
        $this->x = $this->getInt();
        $this->y = $this->getInt();
        $this->z = $this->getInt();
        $this->namedtag = $this->get(true);
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->x);
        $this->putInt($this->y);
        $this->putInt($this->z);
        $this->put($this->namedtag);
    }

}
