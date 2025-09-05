<?php

declare(strict_types=1);

namespace pocketmine\block;
class GlowingObsidian extends Solid
{

    protected $id = self::GLOWING_OBSIDIAN;

    public function __construct($meta = 0)
    {
        $this->meta = $meta;
    }

    public function getName(): string
    {
        return "Glowing Obsidian";
    }

    public function getLightLevel()
    {
        return 12;
    }

}