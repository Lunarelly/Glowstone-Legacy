<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class SetEntityMotionPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::SET_ENTITY_MOTION_PACKET;

    // eid, motX, motY, motZ
    /** @var array[] */
    public $entities = [];

    public function clean(): static
    {
        $this->entities = [];
        return parent::clean();
    }

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putInt(count($this->entities));
        foreach ($this->entities as $d) {
            $this->putLong($d[0]); //eid
            $this->putFloat($d[1]); //motX
            $this->putFloat($d[2]); //motY
            $this->putFloat($d[3]); //motZ
        }
    }
}