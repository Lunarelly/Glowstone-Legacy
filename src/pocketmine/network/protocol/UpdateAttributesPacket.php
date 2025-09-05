<?php

declare(strict_types=1);
namespace pocketmine\network\protocol;

use pocketmine\entity\Attribute;

class UpdateAttributesPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::UPDATE_ATTRIBUTES_PACKET;

    public $entityId;
    /** @var Attribute[] */
    public $entries = [];

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->entityId);
        $this->putShort(count($this->entries));
        foreach ($this->entries as $entry) {
            $this->putFloat($entry->getMinValue());
            $this->putFloat($entry->getMaxValue());
            $this->putFloat($entry->getValue());
            $this->putString($entry->getName());
        }
    }
}