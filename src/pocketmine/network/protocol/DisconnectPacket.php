<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class DisconnectPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::DISCONNECT_PACKET;

    public $message;

    public function decode(): void
    {
        $this->message = $this->getString();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putString($this->message);
    }

}
