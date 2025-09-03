<?php

declare(strict_types=1);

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

class StrangePacket extends DataPacket
{
    // TransferPacket
    const NETWORK_ID = Info::STRANGE_PACKET;

    /**
     * Endpoint format: ip:port (127.0.0.1:19132)
     *
     * @var string
     */
    public $endpoint;

    public function decode()
    {
        $this->endpoint = $this->getString();
    }

    public function encode()
    {
        $this->reset();
        $this->putString($this->endpoint);
    }
}