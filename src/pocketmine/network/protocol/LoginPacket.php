<?php

declare(strict_types=1);

namespace pocketmine\network\protocol;

class LoginPacket extends DataPacket
{
    public const int NETWORK_ID = ProtocolInfo::LOGIN_PACKET;

    public $username;
    public $protocol1;
    public $protocol2;
    public $clientId;

    public $clientUUID;
    public $serverAddress;
    public $clientSecret;

    public $skinName = null;
    public $skin = null;

    public function decode(): void
    {
        $this->username = $this->getString();
        $this->protocol1 = $this->getInt();
        $this->protocol2 = $this->getInt();
        $this->clientId = $this->getLong();
        $this->clientUUID = $this->getUUID();
        $this->serverAddress = $this->getString();
        $this->clientSecret = $this->getString();
        $this->skinName = $this->getString();
        $this->skin = $this->getString();
    }

    public function encode(): void
    {
    }
}