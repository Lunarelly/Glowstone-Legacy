<?php

declare(strict_types=1);

namespace pocketmine\entity;
interface Ageable
{
    public const DATA_AGEABLE_FLAGS = 14;

    public const DATA_FLAG_BABY = 0;

    public function isBaby();
}