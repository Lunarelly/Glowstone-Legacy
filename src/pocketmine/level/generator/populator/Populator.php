<?php

declare(strict_types=1);

/**
 * All the Object populator classes
 */

namespace pocketmine\level\generator\populator;

use pocketmine\level\ChunkManager;
use pocketmine\utils\Random;

abstract class Populator
{
    abstract public function populate(ChunkManager $level, $chunkX, $chunkZ, Random $random);
}