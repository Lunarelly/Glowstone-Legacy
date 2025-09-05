<?php

declare(strict_types=1);

namespace pocketmine\entity;

use pocketmine\level\format\FullChunk;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\protocol\AddEntityPacket;
use pocketmine\Player;

class Ocelot extends Animal
{
    public const NETWORK_ID = 22;

    public const DATA_CAT_TYPE = 18;

    public const TYPE_WILD = 0;
    public const TYPE_TUXEDO = 1;
    public const TYPE_TABBY = 2;
    public const TYPE_SIAMESE = 3;

    public $width = 0.312;
    public $length = 2.188;
    public $height = 0.75;

    public $dropExp = [1, 3];

    public function __construct(FullChunk $chunk, CompoundTag $nbt)
    {
        if (!isset($nbt->CatType)) {
            $nbt->CatType = new ByteTag("CatType", mt_rand(0, 3));
        }
        parent::__construct($chunk, $nbt);

        $this->setDataProperty(self::DATA_CAT_TYPE, self::DATA_TYPE_BYTE, $this->getCatType());
    }

    public function getCatType(): int
    {
        return (int)$this->namedtag["CatType"];
    }

    public function getName(): string
    {
        return "Ocelot";
    }

    public function setCatType(int $type)
    {
        $this->namedtag->CatType = new ByteTag("CatType", $type);
    }

    public function spawnTo(Player $player)
    {
        $pk = new AddEntityPacket();
        $pk->eid = $this->getId();
        $pk->type = self::NETWORK_ID;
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
}