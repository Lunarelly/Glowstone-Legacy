<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class ExplodePacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::EXPLODE_PACKET;

    public $x;
    public $y;
    public $z;
    public $radius;
    public $records = [];

    public function clean(): static
    {
        $this->records = [];
        return parent::clean();
    }

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putFloat($this->x);
        $this->putFloat($this->y);
        $this->putFloat($this->z);
        $this->putFloat($this->radius);
        $this->putInt(count($this->records));
        if (count($this->records) > 0) {
            foreach ($this->records as $record) {
                $this->putByte($record->x);
                $this->putByte($record->y);
                $this->putByte($record->z);
            }
        }
    }

}