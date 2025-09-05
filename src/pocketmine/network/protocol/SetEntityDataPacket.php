<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

use pocketmine\utils\Binary;

class SetEntityDataPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::SET_ENTITY_DATA_PACKET;

    public $eid;
    public $metadata;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->eid);
        $meta = Binary::writeMetadata($this->metadata);
        $this->put($meta);
    }

}
