<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

use pocketmine\utils\Binary;

class AddPlayerPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::ADD_PLAYER_PACKET;

    public $uuid;
    public $username;
    public $eid;
    public $x;
    public $y;
    public $z;
    public $speedX;
    public $speedY;
    public $speedZ;
    public $pitch;
    public $yaw;
    public $item;
    public $metadata;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putUUID($this->uuid);
        $this->putString($this->username);
        $this->putLong($this->eid);
        $this->putFloat($this->x);
        $this->putFloat($this->y);
        $this->putFloat($this->z);
        $this->putFloat($this->speedX);
        $this->putFloat($this->speedY);
        $this->putFloat($this->speedZ);
        $this->putFloat($this->yaw);
        $this->putFloat($this->yaw); //TODO headrot
        $this->putFloat($this->pitch);
        $this->putSlot($this->item);

        $meta = Binary::writeMetadata($this->metadata);
        $this->put($meta);
    }

}
