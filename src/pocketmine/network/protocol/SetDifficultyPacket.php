<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class SetDifficultyPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::SET_DIFFICULTY_PACKET;

    public $difficulty;

    public function decode(): void
    {
        $this->difficulty = $this->getInt();
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt($this->difficulty);
    }

}