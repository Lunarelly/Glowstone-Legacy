<?php

declare(strict_types=1);

namespace pocketmine\block;
class FenceGateBirch extends FenceGate
{

    protected $id = self::FENCE_GATE_BIRCH;

    public function getName(): string
    {
        return "Birch Fence Gate";
    }
}