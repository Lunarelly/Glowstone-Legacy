<?php

declare(strict_types=1);

namespace pocketmine\inventory;

/**
 * Saves all the information regarding default inventory sizes and types
 */
class InventoryType
{
    public const CHEST = 0;
    public const DOUBLE_CHEST = 1;
    public const PLAYER = 2;
    public const FURNACE = 3;
    public const CRAFTING = 4;
    public const WORKBENCH = 5;
    public const STONECUTTER = 6;
    public const BREWING_STAND = 7;
    public const ANVIL = 8;
    public const ENCHANT_TABLE = 9;
    public const DISPENSER = 10;
    public const DROPPER = 11;
    public const HOPPER = 12;

    private static $default = [];

    private $size;
    private $title;
    private $typeId;

    /**
     * @param int $defaultSize
     * @param string $defaultTitle
     * @param int $typeId
     */
    private function __construct($defaultSize, $defaultTitle, $typeId = 0)
    {
        $this->size = $defaultSize;
        $this->title = $defaultTitle;
        $this->typeId = $typeId;
    }

    /**
     * @param $index
     *
     * @return InventoryType
     */
    public static function get($index)
    {
        return isset(static::$default[$index]) ? static::$default[$index] : null;
    }

    public static function init($num = 36)
    {
        if (count(static::$default) > 0) {
            return;
        }

        static::$default[static::CHEST] = new InventoryType(27, "Chest", 0);
        static::$default[static::DOUBLE_CHEST] = new InventoryType(27 + 27, "Double Chest", 0);
        static::$default[static::PLAYER] = new InventoryType($num + 4 + 9, "Player", 0); //27 CONTAINER, 4 ARMOR (9 reference HOTBAR slots)
        static::$default[static::FURNACE] = new InventoryType(3, "Furnace", 2);
        static::$default[static::CRAFTING] = new InventoryType(5, "Crafting", 1); //4 CRAFTING slots, 1 RESULT
        static::$default[static::WORKBENCH] = new InventoryType(10, "Crafting", 1); //9 CRAFTING slots, 1 RESULT
        static::$default[static::STONECUTTER] = new InventoryType(10, "Crafting", 1); //9 CRAFTING slots, 1 RESULT
        static::$default[static::ENCHANT_TABLE] = new InventoryType(2, "Enchant", 3); //1 INPUT/OUTPUT, 1 LAPIS
        static::$default[static::BREWING_STAND] = new InventoryType(4, "Brewing", 4); //1 INPUT, 3 POTION
        static::$default[static::ANVIL] = new InventoryType(3, "Anvil", 5); //2 INPUT, 1 OUTPUT
        static::$default[static::DISPENSER] = new InventoryType(9, "Dispenser", 6); //9 CONTAINER
        static::$default[static::DROPPER] = new InventoryType(9, "Dropper", 7); //9 CONTAINER
        static::$default[static::HOPPER] = new InventoryType(5, "Hopper", 8); //5 CONTAINER
    }

    /**
     * @return int
     */
    public function getDefaultSize()
    {
        return $this->size;
    }

    /**
     * @return string
     */
    public function getDefaultTitle()
    {
        return $this->title;
    }

    /**
     * @return int
     */
    public function getNetworkType()
    {
        return $this->typeId;
    }
}