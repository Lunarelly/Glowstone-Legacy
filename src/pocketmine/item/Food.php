<?php

declare(strict_types=1);

namespace pocketmine\item;

use pocketmine\entity\Entity;
use pocketmine\entity\Human;
use pocketmine\event\entity\EntityEatItemEvent;
use pocketmine\network\protocol\EntityEventPacket;
use pocketmine\Player;
use pocketmine\Server;

abstract class Food extends Item implements FoodSource
{
    public function canBeConsumed(): bool
    {
        return true;
    }

    public function canBeConsumedBy(Entity $entity): bool
    {
        return $entity instanceof Human and $entity->getFood() < $entity->getMaxFood();
    }

    public function onConsume(Entity $human)
    {
        $pk = new EntityEventPacket();
        $pk->eid = $human->getId();
        $pk->event = EntityEventPacket::USE_ITEM;
        if ($human instanceof Player) {
            $human->dataPacket($pk);
        }
        Server::broadcastPacket($human->getViewers(), $pk);

        $ev = new EntityEatItemEvent($human, $this);

        $human->addSaturation($ev->getSaturationRestore());
        $human->addFood($ev->getFoodRestore());
        foreach ($ev->getAdditionalEffects() as $effect) {
            $human->addEffect($effect);
        }

        $human->getInventory()->setItemInHand($ev->getResidue());
    }

    public function getAdditionalEffects(): array
    {
        return [];
    }

    public function getResidue()
    {
        if ($this->getCount() === 1) {
            return Item::get(0);
        } else {
            $new = clone $this;
            $new->count--;
            return $new;
        }
    }
}
