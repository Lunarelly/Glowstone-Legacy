<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class AddPaintingPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::ADD_PAINTING_PACKET;

    public $eid;
    public $x;
    public $y;
    public $z;
    public $direction;
    public $title;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $this->putInt($this->x);
        $this->putInt($this->y);
        $this->putInt($this->z);
        $this->putInt($this->direction);
        $this->putString($this->title);
    }

}
