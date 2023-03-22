<?php

namespace proxy\network\protocol;

class LoginPacket extends DataPacket
{

    const NETWORK_ID = Info::LOGIN_PACKET;

    public $username;
    public $protocol1;
    public $protocol2;
    public $clientId;
    public $clientUUID;
    public $serverAddress;
    public $clientSecret;
    public $skin;
    public $skinName;
    //public $chainsDataLength;
    //public $chains;
    //public $playerData;
    public $isValidProtocol = true;

    private function getFromString(&$body, $len)
    {
        $res = substr($body, 0, $len);
        $body = substr($body, $len);
        return $res;
    }

    public function decode()
    {
        $acceptedProtocols = Info::ACCEPTED_PROTOCOLS;
        $this->username = $this->getString();
        $this->protocol1 = $this->getInt();
        $this->protocol2 = $this->getInt();
        if (!in_array($this->protocol1, $acceptedProtocols)) {
            $this->isValidProtocol = false;
            return;
        }
        $this->clientId = $this->getLong();
        $this->clientUUID = $this->getUUID();
        $this->serverAddress = $this->getString();
        $this->clientSecret = $this->getString();
        $this->skinName = $this->getString();
        $this->skin = $this->getString();

    }

    public function encode()
    {

    }

}
