<?php

declare(strict_types=1);

namespace pocketmine\nbt\tag;

use pocketmine\nbt\NBT;

class ShortTag extends NamedTag
{

    public function getType()
    {
        return NBT::TAG_Short;
    }

    public function read(NBT $nbt)
    {
        $this->value = $nbt->getShort();
    }

    public function write(NBT $nbt)
    {
        $nbt->putShort($this->value);
    }
}