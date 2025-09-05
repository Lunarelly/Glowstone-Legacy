<?php

declare(strict_types=1);

namespace pocketmine\metadata;

use InvalidArgumentException;
use pocketmine\IPlayer;

class PlayerMetadataStore extends MetadataStore
{

    public function disambiguate(Metadatable $player, $metadataKey)
    {
        if (!($player instanceof IPlayer)) {
            throw new InvalidArgumentException("Argument must be an IPlayer instance");
        }

        return strtolower($player->getName()) . ":" . $metadataKey;
    }
}
