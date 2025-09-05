<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class BatchPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::BATCH_PACKET;

    public $payload;

    public function decode(): void
    {
        $size = $this->getInt();
        $this->payload = $this->get($size);
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt(strlen($this->payload));
        $this->put($this->payload);
    }
}