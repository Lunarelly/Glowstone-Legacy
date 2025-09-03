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

namespace pocketmine\permission;

use DateTime;

class BanEntry
{
    public static string $format = "Y-m-d H:i:s O";

    private string $name;
    private ?DateTime $creationDate;
    private string $source = "Unknown";
    private ?DateTime $expirationDate = null;
    private string $reason = "not stated";

    public function __construct($name)
    {
        $this->name = strtolower($name);
        $this->creationDate = new DateTime();
    }

    public static function fromString(string $str): ?BanEntry
    {
        if (strlen($str) < 2) {
            return null;
        } else {
            $str = explode("|", trim($str));
            $entry = new BanEntry(trim(array_shift($str)));
            if (count($str) > 0) {
                $entry->setCreated(DateTime::createFromFormat(self::$format, array_shift($str)));
                if (count($str) > 0) {
                    $entry->setSource(trim(array_shift($str)));
                    if (count($str) > 0) {
                        $expire = trim(array_shift($str));
                        if (strtolower($expire) !== "forever" and strlen($expire) > 0) {
                            $entry->setExpires(DateTime::createFromFormat(self::$format, $expire));
                        }
                        if (count($str) > 0) {
                            $entry->setReason(trim(array_shift($str)));
                        }
                    }
                }
            }

            return $entry;
        }
    }

    public function setCreated(DateTime $date): void
    {
        $this->creationDate = $date;
    }

    public function setExpires(DateTime $date): void
    {
        $this->expirationDate = $date;
    }

    public function hasExpired(): bool
    {
        return !$this->expirationDate === null && ($this->expirationDate < new DateTime());
    }

    public function getString(): string
    {
        $str = $this->getName();
        $str .= "|";
        $str .= $this->getCreated()->format(self::$format);
        $str .= "|";
        $str .= $this->getSource();
        $str .= "|";
        $str .= $this->getExpires() === null ? "Forever" : $this->getExpires()->format(self::$format);
        $str .= "|";
        $str .= $this->getReason();

        return $str;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCreated(): ?DateTime
    {
        return $this->creationDate;
    }

    public function getSource(): string
    {
        return $this->source;
    }

    public function setSource(string $source): void
    {
        $this->source = $source;
    }

    public function getExpires(): ?DateTime
    {
        return $this->expirationDate;
    }

    public function getReason(): string
    {
        return $this->reason;
    }

    public function setReason(string $reason): void
    {
        $this->reason = $reason;
    }
}