<?php

declare(strict_types=1);

namespace pocketmine;

use BaseClassLoader;

class CompatibleClassLoader extends BaseClassLoader
{

    /**
     * @deprecated
     */
    public function add($namespace, $paths)
    {
        $this->addPath(array_shift($paths));
    }
}