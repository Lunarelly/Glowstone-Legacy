<?php

declare(strict_types=1);

namespace pocketmine\network;

class AddressCounter
{
    public const MAX_COUNT = 5;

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
            if (self::$addressesCount[$address] <= 1) {
                unset(self::$addressesCount[$address]);
            } else {
                self::$addressesCount[$address]--;
            }
        }
    }

    public static function removeAllAddresses(string $address)
    {
        unset(self::$addressesCount[$address]);
    }

    public static function getAddressesCount(string $address): int
    {
        return self::$addressesCount[$address] ?? 0;
    }
}