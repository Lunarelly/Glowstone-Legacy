<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class ClientboundMapItemDataPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::CLIENTBOUND_MAP_ITEM_DATA_PACKET;

    public const BITFLAG_TEXTURE_UPDATE = 0x02;
    public const BITFLAG_DECORATION_UPDATE = 0x04;

    public $mapId;
    public $type;
    public $scale = 0;
    public $decorations = [];

    public $width = 128;
    public $height = 128;
    public $xOffset = 0;
    public $yOffset = 0;

    public $colors;

    public $isColorArray = true;

    public function decode(): void
    {
    }

    public function encode(): void
    {
        $this->reset();
        $this->putLong($this->mapId);

        $type = 0x00;

        if (count($this->colors) > 0) {
            $type |= self::BITFLAG_TEXTURE_UPDATE;
        }
        $this->putInt($type);

        if (($type & self::BITFLAG_TEXTURE_UPDATE) !== 0) {
            $this->putByte($this->scale);

            $this->putInt($this->width);
            $this->putInt($this->height);
            $this->putInt($this->xOffset);
            $this->putInt($this->yOffset);

            if ($this->isColorArray) {
                for ($y = 0; $y < $this->height; ++$y) {
                    for ($x = 0; $x < $this->width; ++$x) {
                        $color = $this->colors[$y][$x];

                        $this->putByte($color->getR());
                        $this->putByte($color->getG());
                        $this->putByte($color->getB());
                        $this->putByte($color->getA());
                    }
                }
            } else {
                $this->put($this->colors);
            }
        }
    }
}