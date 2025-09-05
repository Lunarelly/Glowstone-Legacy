<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class FullChunkDataPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::FULL_CHUNK_DATA_PACKET;

    public const ORDER_COLUMNS = 0;
    public const ORDER_LAYERED = 1;

    public $chunkX;
    public $chunkZ;
    public $order = self::ORDER_COLUMNS;
    public $data;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->chunkX);
        $this->putInt($this->chunkZ);
        $this->putByte($this->order);
        $this->putInt(strlen($this->data));
        $this->put($this->data);
    }
}