<?php

declare(strict_types=1);

namespace pocketmine\entity;

use pocketmine\level\format\FullChunk;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\protocol\AddEntityPacket;
use pocketmine\Player;

class Villager extends Creature implements NPC, Ageable
{
    public const PROFESSION_FARMER = 0;
    public const PROFESSION_LIBRARIAN = 1;
    public const PROFESSION_PRIEST = 2;
    public const PROFESSION_BLACKSMITH = 3;
    public const PROFESSION_BUTCHER = 4;
    //public const PROFESSION_GENERIC = 5;

    public const NETWORK_ID = 15;

    public const DATA_PROFESSION_ID = 16;

    public $width = 0.6;
    public $length = 0.6;
    public $height = 1.8;

    public function __construct(FullChunk $chunk, CompoundTag $nbt)
    {
        if (!isset($nbt->Profession)) {
            $nbt->Profession = new ByteTag("Profession", mt_rand(0, 4));
        }

        parent::__construct($chunk, $nbt);

        $this->setDataProperty(self::DATA_PROFESSION_ID, self::DATA_TYPE_BYTE, $this->getProfession());
    }

    public function getProfession(): int
    {
        $pro = (int)$this->namedtag["Profession"];
        return min(4, max(0, $pro));
    }

    public function getName(): string
    {
        return "Villager";
    }

    public function spawnTo(Player $player)
    {
        $pk = new AddEntityPacket();
        $pk->eid = $this->getId();
        $pk->type = Villager::NETWORK_ID;
        $pk->x = $this->x;
        $pk->y = $this->y;
        $pk->z = $this->z;
        $pk->speedX = $this->motionX;
        $pk->speedY = $this->motionY;
        $pk->speedZ = $this->motionZ;
        $pk->yaw = $this->yaw;
        $pk->pitch = $this->pitch;
        $pk->metadata = $this->dataProperties;
        $player->dataPacket($pk);

        parent::spawnTo($player);
    }

    public function isBaby()
    {
        return $this->getDataFlag(self::DATA_AGEABLE_FLAGS, self::DATA_FLAG_BABY);
    }

    protected function initEntity()
    {
        parent::initEntity();
        if (!isset($this->namedtag->Profession)) {
            $this->setProfession(self::PROFESSION_FARMER);
        }
    }

    /**
     * Sets the villager profession
     *
     * @param int $profession
     */
    public function setProfession(int $profession)
    {
        $this->namedtag->Profession = new ByteTag("Profession", $profession);
    }
}
