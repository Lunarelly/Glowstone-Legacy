<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class ContainerSetContentPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::CONTAINER_SET_CONTENT_PACKET;

    public const SPECIAL_INVENTORY = 0;
    public const SPECIAL_ARMOR = 0x78;
    public const SPECIAL_CREATIVE = 0x79;

    public $windowid;
    public $slots = [];
    public $hotbar = [];

    public function clean(): static
    {
        $this->slots = [];
        $this->hotbar = [];
        return parent::clean();
    }

    public function decode(): void
    {
        $this->windowid = $this->getByte();
        $count = $this->getShort();
        for ($s = 0; $s < $count and !$this->feof(); ++$s) {
            $this->slots[$s] = $this->getSlot();
        }
        if ($this->windowid === self::SPECIAL_INVENTORY) {
            $count = $this->getShort();
            for ($s = 0; $s < $count and !$this->feof(); ++$s) {
                $this->hotbar[$s] = $this->getInt();
            }
        }
    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->windowid);
        $this->putShort(count($this->slots));
        foreach ($this->slots as $slot) {
            $this->putSlot($slot);
        }
        if ($this->windowid === self::SPECIAL_INVENTORY and count($this->hotbar) > 0) {
            $this->putShort(count($this->hotbar));
            foreach ($this->hotbar as $slot) {
                $this->putInt($slot);
            }
        } else {
            $this->putShort(0);
        }
    }

}