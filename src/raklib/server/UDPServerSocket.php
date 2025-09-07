<?php

declare(strict_types=1);

namespace raklib\server;

use Logger;
use ThreadedLogger;

class UDPServerSocket
{
    protected Logger $logger;
    protected mixed $socket;

    public function __construct(ThreadedLogger $logger, int $port = 19132, string $interface = "0.0.0.0")
    {
        $this->socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if (@socket_bind($this->socket, $interface, $port) === true) {
            socket_set_option($this->socket, SOL_SOCKET, SO_REUSEADDR, 0);
            $this->setSendBuffer(1024 * 1024 * 8)->setRecvBuffer(1024 * 1024 * 8);
        } else {
            $logger->critical("Server is already running at: " . $interface . ":" . $port . "!");
            $logger->critical("Can't start the server");
            exit(1);
        }
        socket_set_nonblock($this->socket);
    }

    public function setRecvBuffer(int $size): self
    {
        @socket_set_option($this->socket, SOL_SOCKET, SO_RCVBUF, $size);
        return $this;
    }

    public function setSendBuffer(int $size): self
    {
        @socket_set_option($this->socket, SOL_SOCKET, SO_SNDBUF, $size);
        return $this;
    }

    public function getSocket(): mixed
    {
        return $this->socket;
    }

    public function close(): void
    {
        socket_close($this->socket);
    }

    public function readPacket(?string &$buffer, ?string &$source, ?int &$port): int|false
    {
        return socket_recvfrom($this->socket, $buffer, 65535, 0, $source, $port);
    }

    public function writePacket(string $buffer, string $dest, int $port): int
    {
        return socket_sendto($this->socket, $buffer, strlen($buffer), 0, $dest, $port);
    }
}