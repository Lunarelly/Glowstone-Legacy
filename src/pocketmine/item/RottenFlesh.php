<?php

declare(strict_types=1);

namespace pocketmine\item;

class RottenFlesh extends Item
{
    public function __construct($meta = 0, $count = 1)
    {
        parent::__construct(self::ROTTEN_FLESH, 0, $count, "Rotten Flesh");
    }
}