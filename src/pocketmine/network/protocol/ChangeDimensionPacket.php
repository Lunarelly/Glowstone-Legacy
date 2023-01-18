<?php

/**
 *
 *    ____ _                   _
 *  / ___| | _____      _____| |_ ___  _ __   ___
 * | |  _| |/ _ \ \ /\ / / __| __/ _ \| '_ \ / _ \
 * | |_| | | (_) \ V  V /\__ \ || (_) | | | |  __/
 *  \____|_|\___/ \_/\_/ |___/\__\___/|_| |_|\___|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author Glowstone (Lunarelly)
 * @link https://github.com/Lunarelly
 *
 */

namespace pocketmine\network\protocol;

#include <rules/DataPacket.h>

use pocketmine\network\PacketUtils;

class ChangeDimensionPacket extends DataPacket
{
    const NETWORK_ID = Info::CHANGE_DIMENSION_PACKET;

    const DIMENSION_NORMAL = 0;
    const DIMENSION_NETHER = 1;

    public $dimension;

    public $x = 0;
    public $y = 0;
    public $z = 0;

    public function decode()
    {
    }

    public function encode()
    {
        $this->reset();
        $this->putByte($this->dimension);
        if ($this->getAdditionalChar() === chr(PacketUtils::CHAR_0_15)) {
            $this->putFloat($this->x);
            $this->putFloat($this->y);
            $this->putFloat($this->z);
        }
        $this->putByte(0);
    }
}