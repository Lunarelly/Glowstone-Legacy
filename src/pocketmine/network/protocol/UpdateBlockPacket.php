<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class UpdateBlockPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::UPDATE_BLOCK_PACKET;

    public const FLAG_NONE = 0b0000;
    public const FLAG_NEIGHBORS = 0b0001;
    public const FLAG_NETWORK = 0b0010;
    public const FLAG_NOGRAPHIC = 0b0100;
    public const FLAG_PRIORITY = 0b1000;

    public const FLAG_ALL = (self::FLAG_NEIGHBORS | self::FLAG_NETWORK);
    public const FLAG_ALL_PRIORITY = (self::FLAG_ALL | self::FLAG_PRIORITY);

    public $records = []; //x, z, y, blockId, blockData, flags

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt(count($this->records));
        foreach ($this->records as $r) {
            $this->putInt($r[0]);
            $this->putInt($r[1]);
            $this->putByte($r[2]);
            $this->putByte($r[3]);
            $this->putByte(($r[5] << 4) | $r[4]);
        }
    }
}