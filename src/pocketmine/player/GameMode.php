<?php

namespace pocketmine\player;

enum GameMode: int
{
    case Survival = 0;
    case Creative = 1;
    case Adventure = 2;
    case Spectator = 3;

    public function getEnglishName(): string
    {
        return $this->name;
    }
}