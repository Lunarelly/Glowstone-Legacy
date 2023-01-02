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

namespace pocketmine\network;

class AddressCounter
{
    const MAX_COUNT = 5;

    /** @var array<string, int> */
    private static $addressesCount = [];

    public static function addAddress(string $address)
    {
        if (!(isset(self::$addressesCount[$address]))) {
            self::$addressesCount[$address] = 1;
        } else {
            self::$addressesCount[$address]++;
        }
    }

    public static function removeAddress(string $address)
    {
        if (isset(self::$addressesCount[$address])) {
            if (self::$addressesCount[$address] < 2) {
                unset(self::$addressesCount[$address]);
            } else {
                self::$addressesCount[$address]--;
            }
        }
    }

    public static function removeAllAddresses(string $address)
    {
        if (isset(self::$addressesCount[$address])) {
            unset(self::$addressesCount[$address]);
        }
    }

    public static function getAddressesCount(string $address): int
    {
        return self::$addressesCount[$address] ?? 0;
    }
}