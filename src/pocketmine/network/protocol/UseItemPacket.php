<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class UseItemPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::USE_ITEM_PACKET;

    public $x;
    public $y;
    public $z;
    public $face;
    public $item;
    public $fx;
    public $fy;
    public $fz;
    public $posX;
    public $posY;
    public $posZ;
    public $slot;

    public function decode(): void
    {
        $this->x = $this->getInt();
        $this->y = $this->getInt();
        $this->z = $this->getInt();
        $this->face = $this->getByte();
        $this->fx = $this->getFloat();
        $this->fy = $this->getFloat();
        $this->fz = $this->getFloat();
        $this->posX = $this->getFloat();
        $this->posY = $this->getFloat();
        $this->posZ = $this->getFloat();
        //decode more!
    }

    public function encode(): void
    {
    }

    public function decodeAdditional(int $protocol)
    {
        $this->slot = -1;
        if ($protocol >= ProtocolInfo::CURRENT_PROTOCOL) {
            $this->slot = $this->getInt();
        }
        $this->item = $this->getSlot();
    }
}
