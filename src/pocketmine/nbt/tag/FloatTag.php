<?php

declare(strict_types=1);

namespace pocketmine\nbt\tag;

use pocketmine\nbt\NBT;

class FloatTag extends NamedTag
{

    public function getType()
    {
        return NBT::TAG_Float;
    }

    public function read(NBT $nbt)
    {
        $this->value = $nbt->getFloat();
    }

    public function write(NBT $nbt)
    {
        $nbt->putFloat($this->value);
    }
}