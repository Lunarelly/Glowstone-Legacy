<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class PlayerActionPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::PLAYER_ACTION_PACKET;

    public const ACTION_START_BREAK = 0;
    public const ACTION_ABORT_BREAK = 1;
    public const ACTION_STOP_BREAK = 2;

    public const ACTION_RELEASE_ITEM = 5;
    public const ACTION_STOP_SLEEPING = 6;
    public const ACTION_RESPAWN = 7;
    public const ACTION_JUMP = 8;
    public const ACTION_START_SPRINT = 9;
    public const ACTION_STOP_SPRINT = 10;
    public const ACTION_START_SNEAK = 11;
    public const ACTION_STOP_SNEAK = 12;
    public const ACTION_DIMENSION_CHANGE = 13;

    public $eid;
    public $action;
    public $x;
    public $y;
    public $z;
    public $face;

    public function decode(): void
    {
        $this->eid = $this->getLong();
        $this->action = $this->getInt();
        $this->x = $this->getInt();
        $this->y = $this->getInt();
        $this->z = $this->getInt();
        $this->face = $this->getInt();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $this->putInt($this->action);
        $this->putInt($this->x);
        $this->putInt($this->y);
        $this->putInt($this->z);
        $this->putInt($this->face);
    }
}