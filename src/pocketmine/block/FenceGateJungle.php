<?php

declare(strict_types=1);

namespace pocketmine\block;
class FenceGateJungle extends FenceGate
{

    protected $id = self::FENCE_GATE_JUNGLE;

    public function getName(): string
    {
        return "Jungle Fence Gate";
    }
}