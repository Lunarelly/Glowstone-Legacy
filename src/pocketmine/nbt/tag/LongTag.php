<?php

declare(strict_types=1);

namespace pocketmine\nbt\tag;

use pocketmine\nbt\NBT;

class LongTag extends NamedTag
{

    public function getType()
    {
        return NBT::TAG_Long;
    }

    public function read(NBT $nbt)
    {
        $this->value = $nbt->getLong();
    }

    public function write(NBT $nbt)
    {
        $nbt->putLong($this->value);
    }
}