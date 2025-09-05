<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class AdventureSettingsPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::ADVENTURE_SETTINGS_PACKET;

    public $flags;
    public $userPermission;
    public $globalPermission;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->flags);
        $this->putInt($this->userPermission);
        $this->putInt($this->globalPermission);
    }
}