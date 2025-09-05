<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class PlayStatusPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::PLAY_STATUS_PACKET;

    public const int LOGIN_SUCCESS = 0;
    public const int LOGIN_FAILED_CLIENT = 1;
    public const int LOGIN_FAILED_SERVER = 2;
    public const int PLAYER_SPAWN = 3;

    public int $status;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->status);
    }
}
