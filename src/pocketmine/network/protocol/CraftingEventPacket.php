<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class CraftingEventPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::CRAFTING_EVENT_PACKET;

    public $windowId;
    public $type;
    public $id;
    public $input = [];
    public $output = [];

    public function clean(): static
    {
        $this->input = [];
        $this->output = [];
        return parent::clean();
    }

    public function decode(): void
    {
        $this->windowId = $this->getByte();
        $this->type = $this->getInt();
        $this->id = $this->getUUID();

        $size = $this->getInt();
        for ($i = 0; $i < $size and $i < 128; ++$i) {
            $this->input[] = $this->getSlot();
        }

        $size = $this->getInt();
        for ($i = 0; $i < $size and $i < 128; ++$i) {
            $this->output[] = $this->getSlot();
        }
    }

    public function encode(): void
    {

    }

}
