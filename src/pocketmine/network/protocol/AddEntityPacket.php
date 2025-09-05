<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

use pocketmine\utils\Binary;

class AddEntityPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::ADD_ENTITY_PACKET;

    public $eid;
    public $type;
    public $x;
    public $y;
    public $z;
    public $speedX;
    public $speedY;
    public $speedZ;
    public $yaw;
    public $pitch;
    public $modifiers;
    public $metadata = [];
    public $links = [];

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $this->putInt($this->type);
        $this->putFloat($this->x);
        $this->putFloat($this->y);
        $this->putFloat($this->z);
        $this->putFloat($this->speedX);
        $this->putFloat($this->speedY);
        $this->putFloat($this->speedZ);
        $this->putFloat($this->yaw * (256 / 360));
        $this->putFloat($this->pitch * (256 / 360));
        $this->putInt($this->modifiers);
        $meta = Binary::writeMetadata($this->metadata);
        $this->put($meta);
        $this->putShort(count($this->links));
        foreach ($this->links as $link) {
            $this->putLong($link[0]);
            $this->putLong($link[1]);
            $this->putByte($link[2]);
        }
    }
}