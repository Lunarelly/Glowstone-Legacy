<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class MoveEntityPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::MOVE_ENTITY_PACKET;

    // eid, x, y, z, yaw, pitch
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
            $this->putFloat($d[1]); //x
            $this->putFloat($d[2]); //y
            $this->putFloat($d[3]); //z
            $this->putFloat($d[4]); //yaw
            $this->putFloat($d[5]); //headYaw
            $this->putFloat($d[6]); //pitch
        }
    }
}