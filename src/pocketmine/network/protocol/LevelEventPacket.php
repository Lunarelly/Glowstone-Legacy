<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class LevelEventPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::LEVEL_EVENT_PACKET;

    public const EVENT_SOUND_CLICK = 1000;
    public const EVENT_SOUND_CLICK_FAIL = 1001;
    public const EVENT_SOUND_SHOOT = 1002;
    public const EVENT_SOUND_DOOR = 1003;
    public const EVENT_SOUND_FIZZ = 1004;
    public const EVENT_SOUND_TNT = 1005;

    public const EVENT_SOUND_GHAST = 1007;
    public const EVENT_SOUND_GHAST_SHOOT = 1008;
    public const EVENT_SOUND_BLAZE_SHOOT = 1009;

    public const EVENT_SOUND_DOOR_BUMP = 1010;
    public const EVENT_SOUND_DOOR_CRASH = 1012;

    public const EVENT_SOUND_BAT_FLY = 1015;
    public const EVENT_SOUND_ZOMBIE_INFECT = 1016;
    public const EVENT_SOUND_ZOMBIE_HEAL = 1017;
    public const EVENT_SOUND_ENDERMAN_TELEPORT = 1018;

    public const EVENT_SOUND_ANVIL_BREAK = 1020;
    public const EVENT_SOUND_ANVIL_USE = 1021;
    public const EVENT_SOUND_ANVIL_FALL = 1022;

    public const EVENT_SOUND_BUTTON_CLICK = 3500;

    public const EVENT_PARTICLE_SHOOT = 2000;
    public const EVENT_PARTICLE_DESTROY = 2001;
    public const EVENT_PARTICLE_SPLASH = 2002;
    public const EVENT_PARTICLE_EYE_DESPAWN = 2003;
    public const EVENT_PARTICLE_SPAWN = 2004;

    public const EVENT_START_RAIN = 3001;
    public const EVENT_START_THUNDER = 3002;
    public const EVENT_STOP_RAIN = 3003;
    public const EVENT_STOP_THUNDER = 3004;

    public const EVENT_SOUND_EXPLODE = 3501;
    public const EVENT_SOUND_SPELL = 3504;
    public const EVENT_SOUND_SPLASH = 3506;
    public const EVENT_SOUND_GRAY_SPLASH = 3507;//TODO: fix name

    public const EVENT_SET_DATA = 4000;

    public const EVENT_PLAYERS_SLEEPING = 9800;

    public const EVENT_ADD_PARTICLE_MASK = 0x4000;

    public $evid;
    public $x;
    public $y;
    public $z;
    public $data;

    public function decode(): void
    {

    }

    public function encode(): void
    {
        $this->reset();
        $this->putShort($this->evid);
        $this->putFloat($this->x);
        $this->putFloat($this->y);
        $this->putFloat($this->z);
        $this->putInt($this->data);
    }

}
