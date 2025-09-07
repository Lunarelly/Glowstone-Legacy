<?php

declare(strict_types=1);

namespace pocketmine\block;

class UnlitRedstoneTorch extends RedstoneTorch
{
    protected $id = self::UNLIT_REDSTONE_TORCH;

    public function getLightLevel()
    {
        return 0;
    }

    public function isActivated(?Block $from = null)
    {
        return false;
    }
}