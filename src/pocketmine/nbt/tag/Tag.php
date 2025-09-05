<?php

declare(strict_types=1);

/**
 * All the NBT Tags
 */

namespace pocketmine\nbt\tag;

use pocketmine\nbt\NBT;
use stdClass;

abstract class Tag extends stdClass
{

    protected $value;

    public function &getValue()
    {
        return $this->value;
    }

    public function setValue($value)
    {
        $this->value = $value;
    }

    abstract public function getType();

    abstract public function write(NBT $nbt);

    abstract public function read(NBT $nbt);

    public function __toString()
    {
        return (string)$this->value;
    }
}
