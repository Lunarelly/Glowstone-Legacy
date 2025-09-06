<?php

declare(strict_types=1);

namespace raklib\server;

use ClassLoader;
use Exception;
use Phar;
use pmmp\thread\Thread;
use pmmp\thread\ThreadSafeArray;
use ReflectionClass;
use ThreadedLogger;
use function getcwd;

class RakLibServer extends Thread
{
    public ThreadSafeArray $loadPaths;
    protected int $port;
    protected string $interface;

    protected ThreadedLogger $logger;
    protected ClassLoader $loader;
    protected bool $shutdown;

    protected ThreadSafeArray $externalQueue;
    protected ThreadSafeArray $internalQueue;

    protected string $mainPath;

    /**
     * @throws Exception
     */
    public function __construct(ThreadedLogger $logger, ClassLoader $loader, int $port, string $interface = "0.0.0.0")
    {
        $this->port = $port;
        if ($port < 1 or $port > 65536) {
            throw new Exception("Invalid port range");
        }

        $this->interface = $interface;
        $this->logger = $logger;
        $this->loader = $loader;
        $loadPaths = [];
        $this->addDependency($loadPaths, new ReflectionClass($logger));
        $this->addDependency($loadPaths, new ReflectionClass($loader));
        $this->loadPaths = ThreadSafeArray::fromArray(array_reverse($loadPaths));
        $this->shutdown = false;

        $this->externalQueue = new ThreadSafeArray();
        $this->internalQueue = new ThreadSafeArray();

        $this->mainPath = Phar::running() !== "" ? Phar::running() : getcwd() . DIRECTORY_SEPARATOR;
        $this->start(Thread::INHERIT_NONE);
    }

    protected function addDependency(array &$loadPaths, ReflectionClass $dep): void
    {
        if ($dep->getFileName() !== false) {
            $loadPaths[$dep->getName()] = $dep->getFileName();
        }

        if ($dep->getParentClass() instanceof ReflectionClass) {
            $this->addDependency($loadPaths, $dep->getParentClass());
        }

        foreach ($dep->getInterfaces() as $interface) {
            $this->addDependency($loadPaths, $interface);
        }
    }

    public function isShutdown(): bool
    {
        return $this->shutdown;
    }

    public function shutdown(): void
    {
        $this->shutdown = true;
    }

    public function getPort(): int
    {
        return $this->port;
    }

    public function getInterface(): string
    {
        return $this->interface;
    }

    public function getExternalQueue(): ThreadSafeArray
    {
        return $this->externalQueue;
    }

    public function getInternalQueue(): ThreadSafeArray
    {
        return $this->internalQueue;
    }

    public function pushMainToThreadPacket($str): void
    {
        $this->internalQueue[] = $str;
    }

    public function readMainToThreadPacket()
    {
        return $this->internalQueue->shift();
    }

    public function pushThreadToMainPacket($str): void
    {
        $this->externalQueue[] = $str;
    }

    public function readThreadToMainPacket()
    {
        return $this->externalQueue->shift();
    }

    public function shutdownHandler(): void
    {
        if (!$this->shutdown) {
            $this->getLogger()->emergency("RakLib crashed!");
        }
    }

    public function getLogger(): ThreadedLogger
    {
        return $this->logger;
    }

    public function errorHandler($errno, $errstr, $errfile, $errline, $trace = null): bool
    {
        if (error_reporting() === 0) {
            return false;
        }
        $errorConversion = [
            E_ERROR => "E_ERROR",
            E_WARNING => "E_WARNING",
            E_PARSE => "E_PARSE",
            E_NOTICE => "E_NOTICE",
            E_CORE_ERROR => "E_CORE_ERROR",
            E_CORE_WARNING => "E_CORE_WARNING",
            E_COMPILE_ERROR => "E_COMPILE_ERROR",
            E_COMPILE_WARNING => "E_COMPILE_WARNING",
            E_USER_ERROR => "E_USER_ERROR",
            E_USER_WARNING => "E_USER_WARNING",
            E_USER_NOTICE => "E_USER_NOTICE",
            E_STRICT => "E_STRICT",
            E_RECOVERABLE_ERROR => "E_RECOVERABLE_ERROR",
            E_DEPRECATED => "E_DEPRECATED",
            E_USER_DEPRECATED => "E_USER_DEPRECATED",
        ];
        $errno = $errorConversion[$errno] ?? $errno;
        if (($pos = strpos($errstr, "\n")) !== false) {
            $errstr = substr($errstr, 0, $pos);
        }
        $errfile = $this->cleanPath($errfile);

        $this->getLogger()->debug("An $errno error happened: \"$errstr\" in \"$errfile\" at line $errline");

        foreach ($this->getTrace($trace === null ? 3 : 0, $trace) as $line) {
            $this->getLogger()->debug($line);
        }

        return true;
    }

    public function cleanPath(string $path): string
    {
        return rtrim(str_replace(["\\", ".php", "phar:// ", rtrim(str_replace(["\\", "phar:// "], ["/", ""], $this->mainPath), "/")], ["/", "", "", ""], $path), "/");
    }

    public function getTrace(int $start = 1, ?array $trace = null): array
    {
        if ($trace === null) {
            if (function_exists("xdebug_get_function_stack") && ini_get("xdebug.mode") === "develop") {
                $trace = array_reverse(xdebug_get_function_stack());
            } else {
                $e = new Exception();
                $trace = $e->getTrace();
            }
        }

        $messages = [];
        $j = 0;
        for ($i = $start; isset($trace[$i]); ++$i, ++$j) {
            $params = "";
            if (isset($trace[$i]["args"]) or isset($trace[$i]["params"])) {
                if (isset($trace[$i]["args"])) {
                    $args = $trace[$i]["args"];
                } else {
                    $args = $trace[$i]["params"];
                }
                foreach ($args as $value) {
                    $params .= (is_object($value) ? get_class($value) . " " . (method_exists($value, "__toString") ? $value->__toString() : "object") : gettype($value) . " " . @strval($value)) . ", ";
                }
            }
            $messages[] = "#$j " . (isset($trace[$i]["file"]) ? $this->cleanPath($trace[$i]["file"]) : "") . "(" . ($trace[$i]["line"] ?? "") . "): " . (isset($trace[$i]["class"]) ? $trace[$i]["class"] . (($trace[$i]["type"] === "dynamic" or $trace[$i]["type"] === "->") ? "->" : "::") : "") . $trace[$i]["function"] . "(" . substr($params, 0, -2) . ")";
        }

        return $messages;
    }

    public function run(): void
    {
        foreach ($this->loadPaths as $name => $path) {
            if (!class_exists($name, false) and !interface_exists($name, false)) {
                require($path);
            }
        }
        $this->loader->register(true);

        gc_enable();
        error_reporting(-1);
        ini_set("display_errors", 1);
        ini_set("display_startup_errors", 1);

        set_error_handler([$this, "errorHandler"]);
        register_shutdown_function([$this, "shutdownHandler"]);

        $socket = new UDPServerSocket($this->getLogger(), $this->port, $this->interface);
        new SessionManager($this, $socket);
    }
}