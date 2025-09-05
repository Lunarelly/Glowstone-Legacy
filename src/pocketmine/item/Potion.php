<?php

declare(strict_types=1);

namespace pocketmine\item;

use pocketmine\entity\Effect;

class Potion extends Item
{

    public const WATER_BOTTLE = 0;
    public const AWKWARD = 4;
    public const THICK = 3;
    public const MUNDANE_EXTENDED = 2;
    public const MUNDANE = 1;

    public const REGENERATION = 28;
    public const REGENERATION_T = 29;
    public const REGENERATION_TWO = 30;

    public const SPEED = 14;
    public const SPEED_T = 15;
    public const SPEED_TWO = 16;

    public const FIRE_RESISTANCE = 12;
    public const FIRE_RESISTANCE_T = 13;

    public const HEALING = 21;
    public const HEALING_TWO = 22;

    public const NIGHT_VISION = 5;
    public const NIGHT_VISION_T = 6;

    public const STRENGTH = 31;
    public const STRENGTH_T = 32;
    public const STRENGTH_TWO = 33;

    public const LEAPING = 9;
    public const LEAPING_T = 10;
    public const LEAPING_TWO = 11;

    public const WATER_BREATHING = 19;
    public const WATER_BREATHING_T = 20;

    public const INVISIBILITY = 7;
    public const INVISIBILITY_T = 8;

    public const POISON = 25;
    public const POISON_T = 26;
    public const POISON_TWO = 27;

    public const WEAKNESS = 34;
    public const WEAKNESS_T = 35;

    public const SLOWNESS = 17;
    public const SLOWNESS_T = 18;

    public const HARMING = 23;
    public const HARMING_TWO = 24;

    static public $POTION_LIST = [
        self::WATER_BOTTLE => self::WATER_BOTTLE,
        self::MUNDANE => self::MUNDANE,
        self::MUNDANE_EXTENDED => self::MUNDANE_EXTENDED,
        self::THICK => self::THICK,
        self::AWKWARD => self::AWKWARD,

        self::REGENERATION => self::REGENERATION,
        self::REGENERATION_T => self::REGENERATION_T,
        self::REGENERATION_TWO => self::REGENERATION_TWO,

        self::SPEED => self::SPEED,
        self::SPEED_T => self::SPEED_T,
        self::SPEED_TWO => self::SPEED_TWO,

        self::FIRE_RESISTANCE => self::FIRE_RESISTANCE,
        self::FIRE_RESISTANCE_T => self::FIRE_RESISTANCE_T,

        self::HEALING => self::HEALING,
        self::HEALING_TWO => self::HEALING_TWO,

        self::NIGHT_VISION => self::NIGHT_VISION,
        self::NIGHT_VISION_T => self::NIGHT_VISION_T,

        self::STRENGTH => self::STRENGTH,
        self::STRENGTH_T => self::STRENGTH_T,
        self::STRENGTH_TWO => self::STRENGTH_TWO,

        self::LEAPING => self::LEAPING,
        self::LEAPING_T => self::LEAPING_T,
        self::LEAPING_TWO => self::LEAPING_TWO,

        self::WATER_BREATHING => self::WATER_BREATHING,
        self::WATER_BREATHING_T => self::WATER_BREATHING_T,

        self::INVISIBILITY => self::INVISIBILITY,
        self::INVISIBILITY_T => self::INVISIBILITY_T,

        self::POISON => self::POISON,
        self::POISON_T => self::POISON_T,
        self::POISON_TWO => self::POISON_TWO,

        self::WEAKNESS => self::WEAKNESS,
        self::WEAKNESS_T => self::WEAKNESS_T,

        self::SLOWNESS => self::SLOWNESS,
        self::SLOWNESS_T => self::SLOWNESS_T,

        self::HARMING => self::HARMING,
        self::HARMING_TWO => self::HARMING_TWO,
    ];

    public function __construct($meta = 0, $count = 1)
    {
        parent::__construct(self::POTION, $meta, $count, $this->getNameByMeta($meta));
    }

    public function getNameByMeta(int $meta): string
    {
        switch ($meta) {
            case self::WATER_BOTTLE:
                return "Water Bottle";
            case self::MUNDANE:
            case self::MUNDANE_EXTENDED:
                return "Mundane Potion";
            case self::THICK:
                return "Thick Potion";
            case self::AWKWARD:
                return "Awkward Potion";
            case self::INVISIBILITY:
            case self::INVISIBILITY_T:
                return "Potion of Invisibility";
            case self::LEAPING:
            case self::LEAPING_T:
                return "Potion of Leaping";
            case self::LEAPING_TWO:
                return "Potion of Leaping II";
            case self::FIRE_RESISTANCE:
            case self::FIRE_RESISTANCE_T:
                return "Potion of Fire Resistance";
            case self::SPEED:
            case self::SPEED_T:
                return "Potion of Speed";
            case self::SPEED_TWO:
                return "Potion of Speed II";
            case self::SLOWNESS:
            case self::SLOWNESS_T:
                return "Potion of Slowness";
            case self::WATER_BREATHING:
            case self::WATER_BREATHING_T:
                return "Potion of Water Breathing";
            case self::HARMING:
                return "Potion of Harming";
            case self::HARMING_TWO:
                return "Potion of Harming II";
            case self::POISON:
            case self::POISON_T:
                return "Potion of Poison";
            case self::POISON_TWO:
                return "Potion of Poison II";
            case self::HEALING:
                return "Potion of Healing";
            case self::HEALING_TWO:
                return "Potion of Healing II";
            case self::NIGHT_VISION:
            case self::NIGHT_VISION_T:
                return "Potion of Night Vision";
            case self::STRENGTH:
            case self::STRENGTH_T:
                return "Potion of Strength";
            case self::STRENGTH_TWO:
                return "Potion of Strength II";
            case self::REGENERATION:
            case self::REGENERATION_T:
                return "Potion of Regeneration";
            case self::REGENERATION_TWO:
                return "Potion of Regeneration II";
            case self::WEAKNESS:
            case self::WEAKNESS_T:
                return "Potion of Weakness";
            default:
                return "Potion";
        }
    }

    public static function getColor(int $meta)
    {
        return Effect::getEffect(self::getEffectId($meta))->getColor();
    }

    public static function getEffectId(int $meta): int
    {
        switch ($meta) {
            case self::INVISIBILITY:
            case self::INVISIBILITY_T:
                return Effect::INVISIBILITY;
            case self::LEAPING:
            case self::LEAPING_T:
            case self::LEAPING_TWO:
                return Effect::JUMP;
            case self::FIRE_RESISTANCE:
            case self::FIRE_RESISTANCE_T:
                return Effect::FIRE_RESISTANCE;
            case self::SPEED:
            case self::SPEED_T:
            case self::SPEED_TWO:
                return Effect::SPEED;
            case self::SLOWNESS:
            case self::SLOWNESS_T:
                return Effect::SLOWNESS;
            case self::WATER_BREATHING:
            case self::WATER_BREATHING_T:
                return Effect::WATER_BREATHING;
            case self::HARMING:
            case self::HARMING_TWO:
                return Effect::HARMING;
            case self::POISON:
            case self::POISON_T:
            case self::POISON_TWO:
                return Effect::POISON;
            case self::HEALING:
            case self::HEALING_TWO:
                return Effect::HEALING;
            case self::NIGHT_VISION:
            case self::NIGHT_VISION_T:
                return Effect::NIGHT_VISION;
            case self::REGENERATION:
            case self::REGENERATION_T:
            case self::REGENERATION_TWO:
                return Effect::REGENERATION;
            default:
                return Effect::WATER_BREATHING;
        }
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

}
