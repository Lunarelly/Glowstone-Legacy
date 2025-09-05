<?php

declare(strict_types=1);

namespace pocketmine\metadata;

use pocketmine\plugin\Plugin;
use WeakRef;

abstract class MetadataValue
{
    /** @var WeakRef<Plugin> */
    protected $owningPlugin;

    protected function __construct(Plugin $owningPlugin)
    {
        $this->owningPlugin = new WeakRef($owningPlugin);
    }

    /**
     * @return Plugin
     */
    public function getOwningPlugin()
    {
        return $this->owningPlugin->get();
    }

    /**
     * Fetches the value of this metadata item.
     *
     * @return mixed
     */
    abstract public function value();

    /**
     * Invalidates this metadata item, forcing it to recompute when next
     * accessed.
     */
    abstract public function invalidate();
}