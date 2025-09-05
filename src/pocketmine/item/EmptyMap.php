<?php

declare(strict_types=1);

namespace pocketmine\item;
class EmptyMap extends Item
{

    /**
     * @param $meta
     * @param $count
     */
    public function __construct($meta = 0, $count = 1)
    {
        parent::__construct(self::EMPTY_MAP, 0, $count, "Empty Map");
    }
}
