<?php

declare(strict_types=1);

namespace pocketmine\utils;

use SplPriorityQueue;

class ReversePriorityQueue extends SplPriorityQueue
{

    public function compare($priority1, $priority2): int
    {
        return (int)-($priority1 - $priority2);
    }
}