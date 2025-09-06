<?php

declare(strict_types=1);

namespace pocketmine\console;

use function fclose;
use function fgets;
use function fopen;
use function is_resource;
use function stream_select;
use function trim;
use function usleep;

final class ConsoleReader
{
    /** @var resource */
    private $stdin;

    public function __construct()
    {
        $this->initStdin();
    }

    private function initStdin(): void
    {
        if (is_resource($this->stdin)) {
            fclose($this->stdin);
        }

        $this->stdin = fopen("php://stdin", "r");
        assert($this->stdin !== false, "Opening stdin should never fail");
    }

    public function readLine(): ?string
    {
        if (!is_resource($this->stdin)) {
            $this->initStdin();
        }

        $r = [$this->stdin];
        $w = $e = null;
        if (($count = stream_select($r, $w, $e, 0, 200000)) === 0) {
            return null;
        } elseif ($count === false) {
            return null;
        }

        if (($raw = fgets($this->stdin)) === false) {
            usleep(200000);
            return null;
        }

        $line = trim($raw);
        return $line !== "" ? $line : null;
    }

    public function __destruct()
    {
        fclose($this->stdin);
    }
}