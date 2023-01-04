<?php

/**
 *
 *    ____ _                   _
 *  / ___| | _____      _____| |_ ___  _ __   ___
 * | |  _| |/ _ \ \ /\ / / __| __/ _ \| '_ \ / _ \
 * | |_| | | (_) \ V  V /\__ \ || (_) | | | |  __/
 *  \____|_|\___/ \_/\_/ |___/\__\___/|_| |_|\___|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author Glowstone (Lunarelly)
 * @link https://github.com/Lunarelly
 *
 */

namespace pocketmine\network;

use pocketmine\network\protocol\Info;
use pocketmine\network\protocol\InfoNew;

class PacketUtils
{
    const CHAR_0_14 = 0x8e;
    const CHAR_0_15 = 0xfe;

    /** @var array<int, int> */
    const PACKET_IDS = [
        Info::LOGIN_PACKET => InfoNew::LOGIN_PACKET,
        Info::PLAY_STATUS_PACKET => InfoNew::PLAY_STATUS_PACKET,
        Info::DISCONNECT_PACKET => InfoNew::DISCONNECT_PACKET,
        Info::BATCH_PACKET => InfoNew::BATCH_PACKET,
        Info::TEXT_PACKET => InfoNew::TEXT_PACKET,
        Info::SET_TIME_PACKET => InfoNew::SET_TIME_PACKET,
        Info::START_GAME_PACKET => InfoNew::START_GAME_PACKET,
        Info::ADD_PLAYER_PACKET => InfoNew::ADD_PLAYER_PACKET,
        Info::REMOVE_PLAYER_PACKET => InfoNew::REMOVE_ENTITY_PACKET,
        Info::ADD_ENTITY_PACKET => InfoNew::ADD_ENTITY_PACKET,
        Info::REMOVE_ENTITY_PACKET => InfoNew::REMOVE_ENTITY_PACKET,
        Info::ADD_ITEM_ENTITY_PACKET => InfoNew::ADD_ITEM_ENTITY_PACKET,
        Info::TAKE_ITEM_ENTITY_PACKET => InfoNew::TAKE_ITEM_ENTITY_PACKET,
        Info::MOVE_ENTITY_PACKET => InfoNew::MOVE_ENTITY_PACKET,
        Info::MOVE_PLAYER_PACKET => InfoNew::MOVE_PLAYER_PACKET,
        Info::REMOVE_BLOCK_PACKET => InfoNew::REMOVE_BLOCK_PACKET,
        Info::UPDATE_BLOCK_PACKET => InfoNew::UPDATE_BLOCK_PACKET,
        Info::ADD_PAINTING_PACKET => InfoNew::ADD_PAINTING_PACKET,
        Info::EXPLODE_PACKET => InfoNew::EXPLODE_PACKET,
        Info::LEVEL_EVENT_PACKET => InfoNew::LEVEL_EVENT_PACKET,
        Info::BLOCK_EVENT_PACKET => InfoNew::BLOCK_EVENT_PACKET,
        Info::ENTITY_EVENT_PACKET => InfoNew::ENTITY_EVENT_PACKET,
        Info::MOB_EFFECT_PACKET => InfoNew::MOB_EFFECT_PACKET,
        Info::UPDATE_ATTRIBUTES_PACKET => InfoNew::UPDATE_ATTRIBUTES_PACKET,
        Info::MOB_EQUIPMENT_PACKET => InfoNew::MOB_EQUIPMENT_PACKET,
        Info::MOB_ARMOR_EQUIPMENT_PACKET => InfoNew::MOB_ARMOR_EQUIPMENT_PACKET,
        Info::INTERACT_PACKET => InfoNew::INTERACT_PACKET,
        Info::USE_ITEM_PACKET => InfoNew::USE_ITEM_PACKET,
        Info::PLAYER_ACTION_PACKET => InfoNew::PLAYER_ACTION_PACKET,
        Info::HURT_ARMOR_PACKET => InfoNew::HURT_ARMOR_PACKET,
        Info::SET_ENTITY_DATA_PACKET => InfoNew::SET_ENTITY_DATA_PACKET,
        Info::SET_ENTITY_MOTION_PACKET => InfoNew::SET_ENTITY_MOTION_PACKET,
        Info::SET_ENTITY_LINK_PACKET => InfoNew::SET_ENTITY_LINK_PACKET,
        Info::SET_HEALTH_PACKET => InfoNew::SET_HEALTH_PACKET,
        Info::SET_SPAWN_POSITION_PACKET => InfoNew::SET_SPAWN_POSITION_PACKET,
        Info::ANIMATE_PACKET => InfoNew::ANIMATE_PACKET,
        Info::RESPAWN_PACKET => InfoNew::RESPAWN_PACKET,
        Info::DROP_ITEM_PACKET => InfoNew::DROP_ITEM_PACKET,
        Info::CONTAINER_OPEN_PACKET => InfoNew::CONTAINER_OPEN_PACKET,
        Info::CONTAINER_CLOSE_PACKET => InfoNew::CONTAINER_CLOSE_PACKET,
        Info::CONTAINER_SET_SLOT_PACKET => InfoNew::CONTAINER_SET_SLOT_PACKET,
        Info::CONTAINER_SET_DATA_PACKET => InfoNew::CONTAINER_SET_DATA_PACKET,
        Info::CONTAINER_SET_CONTENT_PACKET => InfoNew::CONTAINER_SET_CONTENT_PACKET,
        Info::CRAFTING_DATA_PACKET => InfoNew::CRAFTING_DATA_PACKET,
        Info::CRAFTING_EVENT_PACKET => InfoNew::CRAFTING_EVENT_PACKET,
        Info::ADVENTURE_SETTINGS_PACKET => InfoNew::ADVENTURE_SETTINGS_PACKET,
        Info::BLOCK_ENTITY_DATA_PACKET => InfoNew::BLOCK_ENTITY_DATA_PACKET,
        Info::PLAYER_INPUT_PACKET => InfoNew::PLAYER_INPUT_PACKET,
        Info::FULL_CHUNK_DATA_PACKET => InfoNew::FULL_CHUNK_DATA_PACKET,
        Info::SET_DIFFICULTY_PACKET => InfoNew::SET_DIFFICULTY_PACKET,
        Info::CHANGE_DIMENSION_PACKET => InfoNew::CHANGE_DIMENSION_PACKET,
        Info::SET_PLAYER_GAMETYPE_PACKET => InfoNew::SET_PLAYER_GAMETYPE_PACKET,
        Info::PLAYER_LIST_PACKET => InfoNew::PLAYER_LIST_PACKET,
        Info::REQUEST_CHUNK_RADIUS_PACKET => InfoNew::REQUEST_CHUNK_RADIUS_PACKET,
        Info::CHUNK_RADIUS_UPDATE_PACKET => InfoNew::CHUNK_RADIUS_UPDATED_PACKET,
        Info::ITEM_FRAME_DROP_ITEM_PACKET => InfoNew::ITEM_FRAME_DROP_ITEM_PACKET,
        Info::MAP_INFO_REQUEST_PACKET => InfoNew::MAP_INFO_REQUEST_PACKET,
        Info::CLIENTBOUND_MAP_ITEM_DATA_PACKET => InfoNew::CLIENTBOUND_MAP_ITEM_DATA_PACKET,
        Info::STRANGE_PACKET => Info::STRANGE_PACKET,
        InfoNew::CLIENT_TO_SERVER_HANDSHAKE_PACKET => InfoNew::CLIENT_TO_SERVER_HANDSHAKE_PACKET,
        InfoNew::SERVER_TO_CLIENT_HANDSHAKE_PACKET => InfoNew::SERVER_TO_CLIENT_HANDSHAKE_PACKET
    ];

    /**
     * Converts Packet ID from 0.14 to 0.15
     *
     * @param int $packetId
     * @return int|null
     */
    public static function convertFromOldToNew(int $packetId)
    {
        return self::PACKET_IDS[$packetId] ?? null;
    }

    /**
     * Converts Packet ID from 0.15 to 0.14
     *
     * @param int $packetId
     * @return int|null
     */
    public static function convertFromNewToOld(int $packetId)
    {
        return (array_flip(self::PACKET_IDS))[$packetId] ?? null;
    }
}