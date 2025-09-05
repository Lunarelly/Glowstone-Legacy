<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class TextPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::TEXT_PACKET;

    public const TYPE_RAW = 0;
    public const TYPE_CHAT = 1;
    public const TYPE_TRANSLATION = 2;
    public const TYPE_POPUP = 3;
    public const TYPE_TIP = 4;
    public const TYPE_SYSTEM = 5;

    public $type;
    public $source;
    public $message;
    public $parameters = [];

    public function decode(): void
    {
        $this->type = $this->getByte();
        switch ($this->type) {
            case self::TYPE_POPUP:
            case self::TYPE_CHAT:
                $this->source = $this->getString();
            case self::TYPE_RAW:
            case self::TYPE_TIP:
            case self::TYPE_SYSTEM:
                $this->message = $this->getString();
                break;
            case self::TYPE_TRANSLATION:
                $this->message = $this->getString();
                $count = $this->getByte();
                for ($i = 0; $i < $count; ++$i) {
                    $this->parameters[] = $this->getString();
                }
        }
    }

    public function encode(): void
    {
        $this->reset();
        $this->putByte($this->type);
        switch ($this->type) {
            case self::TYPE_POPUP:
            case self::TYPE_CHAT:
                $this->putString($this->source);
            case self::TYPE_RAW:
            case self::TYPE_TIP:
            case self::TYPE_SYSTEM:
                $this->putString($this->message);
                break;
            case self::TYPE_TRANSLATION:
                $this->putString($this->message);
                $this->putByte(count($this->parameters));
                foreach ($this->parameters as $p) {
                    $this->putString($p);
                }
        }
    }
}
