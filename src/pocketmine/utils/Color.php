<?php

declare(strict_types=1);

namespace pocketmine\utils;

use SplFixedArray;

class Color
{

    public const COLOR_DYE_BLACK = 0;//dye colors
    public const COLOR_DYE_RED = 1;
    public const COLOR_DYE_GREEN = 2;
    public const COLOR_DYE_BROWN = 3;
    public const COLOR_DYE_BLUE = 4;
    public const COLOR_DYE_PURPLE = 5;
    public const COLOR_DYE_CYAN = 6;
    public const COLOR_DYE_LIGHT_GRAY = 7;
    public const COLOR_DYE_GRAY = 8;
    public const COLOR_DYE_PINK = 9;
    public const COLOR_DYE_LIME = 10;
    public const COLOR_DYE_YELLOW = 11;
    public const COLOR_DYE_LIGHT_BLUE = 12;
    public const COLOR_DYE_MAGENTA = 13;
    public const COLOR_DYE_ORANGE = 14;
    public const COLOR_DYE_WHITE = 15;
    /** @var SplFixedArray */
    public static $dyeColors = null;
    private $red = 0;
    private $green = 0;
    private $blue = 0;

    public function __construct($r, $g, $b)
    {
        $this->red = $r;
        $this->green = $g;
        $this->blue = $b;
    }

    public static function init()
    {
        if (self::$dyeColors === null) {
            self::$dyeColors = new SplFixedArray(256);
            self::$dyeColors[self::COLOR_DYE_BLACK] = Color::getRGB(30, 27, 27);
            self::$dyeColors[self::COLOR_DYE_RED] = Color::getRGB(179, 49, 44);
            self::$dyeColors[self::COLOR_DYE_GREEN] = Color::getRGB(61, 81, 26);
            self::$dyeColors[self::COLOR_DYE_BROWN] = Color::getRGB(81, 48, 26);
            self::$dyeColors[self::COLOR_DYE_BLUE] = Color::getRGB(37, 49, 146);
            self::$dyeColors[self::COLOR_DYE_PURPLE] = Color::getRGB(123, 47, 190);
            self::$dyeColors[self::COLOR_DYE_CYAN] = Color::getRGB(40, 118, 151);
            self::$dyeColors[self::COLOR_DYE_LIGHT_GRAY] = Color::getRGB(153, 153, 153);
            self::$dyeColors[self::COLOR_DYE_GRAY] = Color::getRGB(67, 67, 67);
            self::$dyeColors[self::COLOR_DYE_PINK] = Color::getRGB(216, 129, 152);
            self::$dyeColors[self::COLOR_DYE_LIME] = Color::getRGB(65, 205, 52);
            self::$dyeColors[self::COLOR_DYE_YELLOW] = Color::getRGB(222, 207, 42);
            self::$dyeColors[self::COLOR_DYE_LIGHT_BLUE] = Color::getRGB(102, 137, 211);
            self::$dyeColors[self::COLOR_DYE_MAGENTA] = Color::getRGB(195, 84, 205);
            self::$dyeColors[self::COLOR_DYE_ORANGE] = Color::getRGB(235, 136, 68);
            self::$dyeColors[self::COLOR_DYE_WHITE] = Color::getRGB(240, 240, 240);
        }
    }

    public static function getRGB($r, $g, $b)
    {
        return new Color((int)$r, (int)$g, (int)$b);
    }

    public static function averageColor(Color ...$colors)
    {
        $tr = 0;//total red
        $tg = 0;//green
        $tb = 0;//blue
        $count = 0;
        foreach ($colors as $c) {
            $tr += $c->getRed();
            $tg += $c->getGreen();
            $tb += $c->getBlue();
            ++$count;
        }
        return Color::getRGB($tr / $count, $tg / $count, $tb / $count);
    }

    public function getRed()
    {
        return (int)$this->red;
    }

    public function getGreen()
    {
        return (int)$this->green;
    }

    public function getBlue()
    {
        return (int)$this->blue;
    }

    public static function getDyeColor($id)
    {
        if (isset(self::$dyeColors[$id])) {
            return clone self::$dyeColors[$id];
        }
        return Color::getRGB(0, 0, 0);
    }

    public function getColorCode()
    {
        return ($this->red << 16 | $this->green << 8 | $this->blue) & 0xffffff;
    }

    public function __toString()
    {
        return "Color(red:" . $this->red . ", green:" . $this->green . ", blue:" . $this->blue . ")";
    }
}