<?php

declare(strict_types=1);

namespace pocketmine\block;
class FenceGateAcacia extends FenceGate
{

    protected $id = self::FENCE_GATE_ACACIA;

    public function getName(): string
    {
        return "Acacia Fence Gate";
    }
}