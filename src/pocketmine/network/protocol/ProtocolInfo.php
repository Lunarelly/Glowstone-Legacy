<?php

declare(strict_types=1);

/**
 * Minecraft: PE multiplayer protocol implementation
 */
namespace pocketmine\network\protocol;

final class ProtocolInfo
{
    public const int PROTOCOL_0_14_0_ALPHA_1_2 = 41;
    public const int PROTOCOL_0_14_0_ALPHA_3 = 42;
    public const int PROTOCOL_0_14_0_ALPHA_4_5 = 43;
    public const int PROTOCOL_0_14_0_ALPHA_6 = 44;
    // Alpha 7 protocol is the same as 0.14.0 one.

    public const int PROTOCOL_0_14_0 = 45;
    public const int PROTOCOL_0_14_1 = 46;
    public const int PROTOCOL_0_14_2 = 60;
    public const int PROTOCOL_0_14_3 = 70;

    public const int CURRENT_PROTOCOL = self::PROTOCOL_0_14_3;
    public const array ACCEPTED_PROTOCOLS = [
        self::PROTOCOL_0_14_0_ALPHA_1_2,
        self::PROTOCOL_0_14_0_ALPHA_3,
        self::PROTOCOL_0_14_0_ALPHA_4_5,
        self::PROTOCOL_0_14_0_ALPHA_6,
        self::PROTOCOL_0_14_0,
        self::PROTOCOL_0_14_1,
        self::PROTOCOL_0_14_2,
        self::CURRENT_PROTOCOL
    ];

    public const int LOGIN_PACKET = 0x8f;
    public const int PLAY_STATUS_PACKET = 0x90;
    public const int DISCONNECT_PACKET = 0x91;
    public const int BATCH_PACKET = 0x92;
    public const int TEXT_PACKET = 0x93;
    public const int SET_TIME_PACKET = 0x94;
    public const int START_GAME_PACKET = 0x95;
    public const int ADD_PLAYER_PACKET = 0x96;
    public const int REMOVE_PLAYER_PACKET = 0x97;
    public const int ADD_ENTITY_PACKET = 0x98;
    public const int REMOVE_ENTITY_PACKET = 0x99;
    public const int ADD_ITEM_ENTITY_PACKET = 0x9a;
    public const int TAKE_ITEM_ENTITY_PACKET = 0x9b;
    public const int MOVE_ENTITY_PACKET = 0x9c;
    public const int MOVE_PLAYER_PACKET = 0x9d;
    public const int REMOVE_BLOCK_PACKET = 0x9e;
    public const int UPDATE_BLOCK_PACKET = 0x9f;
    public const int ADD_PAINTING_PACKET = 0xa0;
    public const int EXPLODE_PACKET = 0xa1;
    public const int LEVEL_EVENT_PACKET = 0xa2;
    public const int BLOCK_EVENT_PACKET = 0xa3;
    public const int ENTITY_EVENT_PACKET = 0xa4;
    public const int MOB_EFFECT_PACKET = 0xa5;
    public const int UPDATE_ATTRIBUTES_PACKET = 0xa6;
    public const int MOB_EQUIPMENT_PACKET = 0xa7;
    public const int MOB_ARMOR_EQUIPMENT_PACKET = 0xa8;
    public const int INTERACT_PACKET = 0xa9;
    public const int USE_ITEM_PACKET = 0xaa;
    public const int PLAYER_ACTION_PACKET = 0xab;
    public const int HURT_ARMOR_PACKET = 0xac;
    public const int SET_ENTITY_DATA_PACKET = 0xad;
    public const int SET_ENTITY_MOTION_PACKET = 0xae;
    public const int SET_ENTITY_LINK_PACKET = 0xaf;
    public const int SET_HEALTH_PACKET = 0xb0;
    public const int SET_SPAWN_POSITION_PACKET = 0xb1;
    public const int ANIMATE_PACKET = 0xb2;
    public const int RESPAWN_PACKET = 0xb3;
    public const int DROP_ITEM_PACKET = 0xb4;
    public const int CONTAINER_OPEN_PACKET = 0xb5;
    public const int CONTAINER_CLOSE_PACKET = 0xb6;
    public const int CONTAINER_SET_SLOT_PACKET = 0xb7;
    public const int CONTAINER_SET_DATA_PACKET = 0xb8;
    public const int CONTAINER_SET_CONTENT_PACKET = 0xb9;
    public const int CRAFTING_DATA_PACKET = 0xba;
    public const int CRAFTING_EVENT_PACKET = 0xbb;
    public const int ADVENTURE_SETTINGS_PACKET = 0xbc;
    public const int BLOCK_ENTITY_DATA_PACKET = 0xbd;
    public const int PLAYER_INPUT_PACKET = 0xbe;
    public const int FULL_CHUNK_DATA_PACKET = 0xbf;
    public const int SET_DIFFICULTY_PACKET = 0xc0;
    public const int CHANGE_DIMENSION_PACKET = 0xc1;
    public const int SET_PLAYER_GAMETYPE_PACKET = 0xc2;
    public const int PLAYER_LIST_PACKET = 0xc3;
    public const int REQUEST_CHUNK_RADIUS_PACKET = 0xc8;
    public const int CHUNK_RADIUS_UPDATE_PACKET = 0xc9;
    public const int ITEM_FRAME_DROP_ITEM_PACKET = 0xca;
    public const int STRANGE_PACKET = 0x1b;
    public const int MAP_INFO_REQUEST_PACKET = 0xc7;
    public const int CLIENTBOUND_MAP_ITEM_DATA_PACKET = 0xc6;
}