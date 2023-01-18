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

class MoveEntityPacket extends DataPacket
{
    const NETWORK_ID = Info::MOVE_ENTITY_PACKET;


    // eid, x, y, z, yaw, pitch
    /** @var array[] */
    public $entities = [];

    public function clean()
    {
        $this->entities = [];
        return parent::clean();
    }

    public function decode()
    {
        if ($this->getAdditionalChar() === chr(PacketUtils::CHAR_0_15)) {
            $eid = $this->getLong();
            $x = $this->getFloat();
            $y = $this->getFloat();
            $z = $this->getFloat();
            $pitch = $this->getByte() * (360.0 / 256);
            $yaw = $this->getByte() * (360.0 / 256);
            $headYaw = $this->getByte() * (360.0 / 256);
            $this->entities[] = [$eid, $x, $y, $z, $yaw, $headYaw, $pitch];
        }
    }

    public function encode()
    {
        $this->reset();
        if ($this->getAdditionalChar() === chr(PacketUtils::CHAR_0_14)) {
            $this->putInt(count($this->entities));
        }
        foreach ($this->entities as $d) {
            $this->putLong($d[0]); //eid
            $this->putFloat($d[1]); //x
            $this->putFloat($d[2]); //y
            $this->putFloat($d[3]); //z
            if ($this->getAdditionalChar() === chr(PacketUtils::CHAR_0_14)) {
                $this->putFloat($d[4]); //yaw
                $this->putFloat($d[5]); //headYaw
                $this->putFloat($d[6]); //pitch
            } else {
                $this->putByte($d[6] / (360.0 / 256)); //pitch
                $this->putByte($d[4] / (360.0 / 256)); //yaw
                $this->putByte($d[5] / (360.0 / 256)); //headYaw
            }
        }
    }

}
