<?php

declare(strict_types=1);

namespace pocketmine\level\particle;

use pocketmine\math\Vector3;
use pocketmine\network\protocol\DataPacket;

abstract class Particle extends Vector3
{

    public const TYPE_BUBBLE = 1;
    public const TYPE_CRITICAL = 2;
    public const TYPE_SMOKE = 3;
    public const TYPE_EXPLODE = 4;
    public const TYPE_WHITE_SMOKE = 5;
    public const TYPE_FLAME = 6;
    public const TYPE_LAVA = 7;
    public const TYPE_LARGE_SMOKE = 8;
    public const TYPE_REDSTONE = 9;
    public const TYPE_ITEM_BREAK = 10;
    public const TYPE_SNOWBALL_POOF = 11;
    public const TYPE_LARGE_EXPLODE = 12;
    public const TYPE_HUGE_EXPLODE = 13;
    public const TYPE_MOB_FLAME = 14;
    public const TYPE_HEART = 15;
    public const TYPE_TERRAIN = 16;
    public const TYPE_TOWN_AURA = 17;
    public const TYPE_PORTAL = 18;
    public const TYPE_WATER_SPLASH = 19;
    public const TYPE_WATER_WAKE = 20;
    public const TYPE_DRIP_WATER = 21;
    public const TYPE_DRIP_LAVA = 22;
    public const TYPE_DUST = 23;
    public const TYPE_MOB_SPELL = 24;
    public const TYPE_MOB_SPELL_AMBIENT = 25;
    public const TYPE_MOB_SPELL_INSTANTANEOUS = 26;
    public const TYPE_INK = 27;
    public const TYPE_SLIME = 28;
    public const TYPE_RAIN_SPLASH = 29;
    public const TYPE_VILLAGER_ANGRY = 30;
    public const TYPE_VILLAGER_HAPPY = 31;
    public const TYPE_ENCHANTMENT_TABLE = 32;

    /**
     * @return DataPacket|DataPacket[]
     */
    abstract public function encode();

}
