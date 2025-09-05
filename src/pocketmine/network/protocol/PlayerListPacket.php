<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class PlayerListPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::PLAYER_LIST_PACKET;

    public const int TYPE_ADD = 0;
    public const int TYPE_REMOVE = 1;

    public array $entries = [];
    public int $type;

    public function clean(): static
    {
        $this->entries = [];
        return parent::clean();
    }

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->type);
        $this->putInt(count($this->entries));
        foreach ($this->entries as $d) {
            if ($this->type === self::TYPE_ADD) {
                $this->putUUID($d[0]);
                $this->putLong($d[1]);
                $this->putString($d[2]);
                $this->putString($d[3]);
                $this->putString($d[4]);
            } else {
                $this->putUUID($d[0]);
            }
        }
    }
}
