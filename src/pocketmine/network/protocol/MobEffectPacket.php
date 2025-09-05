<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class MobEffectPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::MOB_EFFECT_PACKET;

    public const EVENT_ADD = 1;
    public const EVENT_MODIFY = 2;
    public const EVENT_REMOVE = 3;

    public $eid;
    public $eventId;
    public $effectId;
    public $amplifier;
    public $particles = true;
    public $duration;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $this->putByte($this->eventId);
        $this->putByte($this->effectId);
        $this->putByte($this->amplifier);
        $this->putByte($this->particles ? 1 : 0);
        $this->putInt($this->duration);
    }

}
