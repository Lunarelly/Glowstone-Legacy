<?php

declare(strict_types=1);

namespace pocketmine\thread;

use pmmp\thread\Worker as NativeWorker;

abstract class Worker extends NativeWorker
{
    use CommonThreadPartsTrait;
}
