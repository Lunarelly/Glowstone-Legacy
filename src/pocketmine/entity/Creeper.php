<?php

declare(strict_types=1);

namespace pocketmine\entity;

use pocketmine\event\entity\CreeperPowerEvent;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\network\protocol\AddEntityPacket;
use pocketmine\Player;

class Creeper extends Monster
{
    public const NETWORK_ID = 33;

    public const DATA_SWELL_DIRECTION = 16;
    public const DATA_SWELL = 17;
    public const DATA_SWELL_OLD = 18;
    public const DATA_POWERED = 19;

    public $dropExp = [5, 5];

    public function getName(): string
    {
        return "Creeper";
    }

    public function initEntity()
    {
        parent::initEntity();

        if (!isset($this->namedtag->powered)) {
            $this->setPowered(false);
        }
        $this->setDataProperty(self::DATA_POWERED, self::DATA_TYPE_BYTE, $this->isPowered() ? 1 : 0);
    }

    public function setPowered(bool $powered, Lightning $lightning = null)
    {
        if ($lightning != null) {
            $powered = true;
            $cause = CreeperPowerEvent::CAUSE_LIGHTNING;
        } else $cause = $powered ? CreeperPowerEvent::CAUSE_SET_ON : CreeperPowerEvent::CAUSE_SET_OFF;

        $this->getLevel()->getServer()->getPluginManager()->callEvent($ev = new CreeperPowerEvent($this, $lightning, $cause));

        if (!$ev->isCancelled()) {
            $this->namedtag->powered = new ByteTag("powered", $powered ? 1 : 0);
            $this->setDataProperty(self::DATA_POWERED, self::DATA_TYPE_BYTE, $powered ? 1 : 0);
        }
    }

    public function isPowered(): bool
    {
        return $this->namedtag["powered"] == 0 ? false : true;
    }

    public function spawnTo(Player $player)
    {
        $pk = new AddEntityPacket();
        $pk->eid = $this->getId();
        $pk->type = Creeper::NETWORK_ID;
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