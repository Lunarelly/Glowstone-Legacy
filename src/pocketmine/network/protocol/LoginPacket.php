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
use pocketmine\utils\UUID;

class LoginPacket extends DataPacket
{
    const NETWORK_ID = Info::LOGIN_PACKET;

    public $username;
    public $protocol1;
    public $protocol2 = null;
    public $clientId;

    public $clientUUID;
    public $serverAddress;
    public $clientSecret;
    public $identityPublicKey = null;

    public $skinName = null;
    public $skin = null;

    public function decode()
    {
        if ($this->getAdditionalChar() === chr(PacketUtils::CHAR_0_14)) {
            $this->username = $this->getString();
            $this->protocol1 = $this->getInt();
            $this->protocol2 = $this->getInt();
            $this->clientId = $this->getLong();
            $this->clientUUID = $this->getUUID();
            $this->serverAddress = $this->getString();
            $this->clientSecret = $this->getString();
            $this->skinName = $this->getString();
            $this->skin = $this->getString();
        } else {
            $this->protocol1 = $this->getInt();
            $str = zlib_decode($this->get($this->getInt()), 1024 * 1024 * 64);
            $this->setBuffer($str);

            $chainData = json_decode($this->get($this->getLInt()));
            foreach ($chainData->{"chain"} as $chain) {
                $webtoken = $this->decodeToken($chain);
                if (isset($webtoken["extraData"])) {
                    if (isset($webtoken["extraData"]["displayName"])) {
                        $this->username = $webtoken["extraData"]["displayName"];
                    }
                    if (isset($webtoken["extraData"]["identity"])) {
                        $this->clientUUID = UUID::fromString($webtoken["extraData"]["identity"]);
                    }
                    if (isset($webtoken["identityPublicKey"])) {
                        $this->identityPublicKey = $webtoken["identityPublicKey"];
                    }
                }
            }

            $skinToken = $this->decodeToken($this->get($this->getLInt()));
            if (isset($skinToken["ClientRandomId"])) {
                $this->clientSecret = $skinToken["ClientRandomId"];
                $this->clientId = $skinToken["ClientRandomId"];
            }
            if (isset($skinToken["ServerAddress"])) {
                $this->serverAddress = $skinToken["ServerAddress"];
            }
            if (isset($skinToken["SkinData"])) {
                $this->skin = base64_decode($skinToken["SkinData"]);
            }
            if (isset($skinToken["SkinId"])) {
                $this->skinName = $skinToken["SkinId"];
            }
        }
    }

    public function decodeToken($token)
    {
        $tokens = explode(".", $token);
        list($headB64, $payloadB64, $sigB64) = $tokens;

        return json_decode(base64_decode($payloadB64), true);
    }

    public function encode()
    {
    }
}