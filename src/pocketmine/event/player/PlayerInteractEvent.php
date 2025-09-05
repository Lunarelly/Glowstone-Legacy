<?php

declare(strict_types=1);

namespace pocketmine\event\player;

use pocketmine\block\Block;
use pocketmine\event\Cancellable;
use pocketmine\item\Item;
use pocketmine\level\Position;
use pocketmine\math\Vector3;
use pocketmine\Player;

/**
 * Called when a player interacts or touches a block (including air?)
 */
class PlayerInteractEvent extends PlayerEvent implements Cancellable
{
    public const LEFT_CLICK_BLOCK = 0;
    public const RIGHT_CLICK_BLOCK = 1;
    public const LEFT_CLICK_AIR = 2;
    public const RIGHT_CLICK_AIR = 3;
    public const PHYSICAL = 4;
    public static $handlerList = null;
    /**
     * @var Block;
     */
    protected $blockTouched;

    protected $touchVector;

    /** @var int */
    protected $blockFace;

    /** @var Item */
    protected $item;

    protected $action;

    public function __construct(Player $player, Item $item, Vector3 $block, $face, $action = PlayerInteractEvent::RIGHT_CLICK_BLOCK)
    {
        if ($block instanceof Block) {
            $this->blockTouched = $block;
            $this->touchVector = new Vector3(0, 0, 0);
        } else {
            $this->touchVector = $block;
            $this->blockTouched = Block::get(0, 0, new Position(0, 0, 0, $player->level));
        }
        $this->player = $player;
        $this->item = $item;
        $this->blockFace = (int)$face;
        $this->action = (int)$action;
    }

    /**
     * @return int
     */
    public function getAction()
    {
        return $this->action;
    }

    /**
     * @return Item
     */
    public function getItem()
    {
        return $this->item;
    }

    /**
     * @return Block
     */
    public function getBlock()
    {
        return $this->blockTouched;
    }

    /**
     * @return Vector3
     */
    public function getTouchVector()
    {
        return $this->touchVector;
    }

    /**
     * @return int
     */
    public function getFace()
    {
        return $this->blockFace;
    }
}
