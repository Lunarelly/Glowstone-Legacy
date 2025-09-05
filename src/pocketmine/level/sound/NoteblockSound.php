<?php

declare(strict_types=1);

namespace pocketmine\level\sound;

use pocketmine\math\Vector3;
use pocketmine\network\protocol\BlockEventPacket;

class NoteblockSound extends GenericSound
{
    public const INSTRUMENT_PIANO = 0;
    public const INSTRUMENT_BASS_DRUM = 1;
    public const INSTRUMENT_CLICK = 2;
    public const INSTRUMENT_TABOUR = 3;
    public const INSTRUMENT_BASS = 4;
    protected $instrument;
    protected $pitch;

    public function __construct(Vector3 $pos, $instrument = self::INSTRUMENT_PIANO, $pitch = 0)
    {
        parent::__construct($pos, $instrument, $pitch);
        $this->instrument = $instrument;
        $this->pitch = $pitch;
    }

    public function encode()
    {
        $pk = new BlockEventPacket();
        $pk->x = $this->x;
        $pk->y = $this->y;
        $pk->z = $this->z;
        $pk->case1 = $this->instrument;
        $pk->case2 = $this->pitch;

        return $pk;
    }
}
