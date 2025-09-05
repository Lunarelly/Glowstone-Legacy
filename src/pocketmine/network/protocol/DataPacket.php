<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

use pocketmine\utils\BinaryStream;
use pocketmine\utils\Utils;

abstract class DataPacket extends BinaryStream
{
    public const int NETWORK_ID = 0;

    public bool $isEncoded = false;
    private int $channel = 0;

    public function pid(): int
    {
        return $this::NETWORK_ID;
    }

    abstract public function encode(): void;

    abstract public function decode(): void;

    public function reset(): void
    {
        $this->buffer = chr($this::NETWORK_ID);
        $this->offset = 0;
    }

    public function getChannel(): int
    {
        return $this->channel;
    }

    public function setChannel(int $channel): static
    {
        $this->channel = $channel;
        return $this;
    }

    public function clean(): static
    {
        $this->buffer = null;
        $this->isEncoded = false;
        $this->offset = 0;
        return $this;
    }

    public function __debugInfo(): array
    {
        $data = [];
        foreach ($this as $k => $v) {
            if ($k === "buffer") {
                $data[$k] = bin2hex($v);
            } elseif (is_string($v) or (is_object($v) and method_exists($v, "__toString"))) {
                $data[$k] = Utils::printable((string)$v);
            } else {
                $data[$k] = $v;
            }
        }
        return $data;
    }
}
