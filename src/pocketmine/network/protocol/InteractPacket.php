<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class InteractPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::INTERACT_PACKET;

    public const ACTION_RIGHT_CLICK = 1;
    public const ACTION_LEFT_CLICK = 2;
    public const ACTION_LEAVE_VEHICLE = 3;

    public $action;
    public $eid;
    public $target;

    public function decode(): void
    {
        $this->action = $this->getByte();
        $this->target = $this->getLong();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->action);
        $this->putLong($this->target);
    }

}
