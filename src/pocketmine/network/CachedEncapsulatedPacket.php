<?php

declare(strict_types=1);

namespace pocketmine\network;

use raklib\protocol\EncapsulatedPacket;

class CachedEncapsulatedPacket extends EncapsulatedPacket
{
    private $internalData = null;

    public function toBinary($internal = false)
    {
        return $this->internalData === null ? ($this->internalData = parent::toBinary($internal)) : $this->internalData;
    }
}