<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class MovePlayerPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::MOVE_PLAYER_PACKET;

    public const MODE_NORMAL = 0;
    public const MODE_RESET = 1;
    public const MODE_ROTATION = 2;

    public $eid;
    public $x;
    public $y;
    public $z;
    public $yaw;
    public $bodyYaw;
    public $pitch;
    public $mode = self::MODE_NORMAL;
    public $onGround;

    public function clean(): static
    {
        $this->teleport = false;
        return parent::clean();
    }

    public function decode(): void
    {
        $this->eid = $this->getLong();
        $this->x = $this->getFloat();
        $this->y = $this->getFloat();
        $this->z = $this->getFloat();
        $this->yaw = $this->getFloat();
        $this->bodyYaw = $this->getFloat();
        $this->pitch = $this->getFloat();
        $this->mode = $this->getByte();
        $this->onGround = $this->getByte() > 0;
    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $this->putFloat($this->x);
        $this->putFloat($this->y);
        $this->putFloat($this->z);
        $this->putFloat($this->yaw);
        $this->putFloat($this->bodyYaw);
        $this->putFloat($this->pitch);
        $this->putByte($this->mode);
        $this->putByte($this->onGround > 0);
    }
}