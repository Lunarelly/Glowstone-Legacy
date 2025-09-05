<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class StrangePacket extends DataPacket
{
    // TransferPacket
    public const int NETWORK_ID = ProtocolInfo::STRANGE_PACKET;

    /**
     * Endpoint format: ip:port (127.0.0.1:19132)
     *
     * @var string
     */
    public $endpoint;

    public function decode(): void
    {
        $this->endpoint = $this->getString();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putString($this->endpoint);
    }
}