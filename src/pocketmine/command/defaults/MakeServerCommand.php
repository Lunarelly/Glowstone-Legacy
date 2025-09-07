<?php

declare(strict_types=1);

namespace pocketmine\command\defaults;

use Phar;
use PharFileInfo;
use pocketmine\command\CommandSender;
use pocketmine\network\protocol\ProtocolInfo;
use pocketmine\Server;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use const pocketmine\PATH;

class MakeServerCommand extends VanillaCommand
{

    public function __construct($name)
    {
        parent::__construct(
            $name,
            "Creates a PocketMine Phar",
            "/makeserver (nogz)",
            ["ms"]
        );
        $this->setPermission("pocketmine.command.makeserver");
    }

    public function execute(CommandSender $sender, $commandLabel, array $args)
    {
        if (!$this->testPermission($sender)) {
            return false;
        }

        $server = $sender->getServer();
        $pharPath = Server::getInstance()->getPluginPath() . DIRECTORY_SEPARATOR . "Glowstone" . DIRECTORY_SEPARATOR . $server->getName() . ".phar";

        if (file_exists($pharPath)) {
            $sender->sendMessage("Phar file already exists, overwriting...");
            @unlink($pharPath);
        }

        $phar = new Phar($pharPath);
        $phar->setMetadata([
            "name" => $server->getName(),
            "version" => $server->getPocketMineVersion(),
            "api" => $server->getApiVersion(),
            "minecraft" => $server->getVersion(),
            "protocol" => ProtocolInfo::CURRENT_PROTOCOL,
            "creator" => "Glowstone MakeServer Command",
            "creationDate" => time()
        ]);

        $phar->setStub('<?php
declare(strict_types=1);
define("pocketmine\\\\PATH", "phar://". __FILE__ ."/");
require_once("phar://". __FILE__ ."/src/pocketmine/PocketMine.php");
__HALT_COMPILER();');

        $phar->setSignatureAlgorithm(Phar::SHA1);
        $phar->startBuffering();

        $basePath = rtrim(str_replace("\\", "/", (str_starts_with(PATH, "phar://") ? PATH : realpath(PATH))), "/");
        $srcPath = $basePath . "/src";

        if (!is_dir($srcPath)) {
            $sender->sendMessage("Source folder not found: $srcPath");
            return false;
        }

        /** @var SplFileInfo $file */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($srcPath, RecursiveDirectoryIterator::SKIP_DOTS)) as $file) {
            if ($file->isDir()) {
                continue;
            }
            $fullPath = str_replace("\\", "/", $file->getPathname());
            $localPath = ltrim(str_replace($basePath . "/", "", $fullPath), "/");

            // Игнорируем скрытые файлы и папки
            if ($localPath[0] === "." || strpos($localPath, "/.") !== false) {
                continue;
            }

            $phar->addFile($fullPath, $localPath);
        }

        if (!isset($args[0]) || $args[0] !== "nogz") {
            $phar->compressFiles(Phar::GZ);
        }

        $phar->stopBuffering();
        $sender->sendMessage($server->getName() . " " . $server->getPocketMineVersion() . " Phar file has been created at: " . $pharPath);
        return true;
    }
}
