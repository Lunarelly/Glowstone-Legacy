<?php

namespace proxy\network\proxy;

class PingPacket extends ProxyPacket
{
    const NETWORK_ID = Info::PING_PACKET;

    public $ping;

    public function decode()
    {
        $this->ping = $this->getInt();
    }

    public function encode()
    {
        $this->reset();
        $this->putInt($this->ping);
    }
}