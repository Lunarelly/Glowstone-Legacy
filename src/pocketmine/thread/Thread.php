<?php

declare(strict_types=1);

namespace pocketmine\thread;

use pmmp\thread\Thread as NativeThread;

abstract class Thread extends NativeThread
{
    use CommonThreadPartsTrait;
}