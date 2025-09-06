<?php

declare(strict_types=1);

use pmmp\thread\ThreadSafe;
use pmmp\thread\ThreadSafeArray;

class BaseClassLoader extends ThreadSafe implements ClassLoader
{
    public function __construct(
        private readonly ?ClassLoader $parent = null,
        private ThreadSafeArray $lookup = new ThreadSafeArray(),
        private ThreadSafeArray $classes = new ThreadSafeArray()
    ) {}

    public function addPath(string $path, bool $prepend = false): void
    {
        foreach ($this->lookup as $p) {
            if ($p === $path) {
                return;
            }
        }

        if ($prepend) {
            $this->synchronized(function (string $path): void {
                $entries = $this->getAndRemoveLookupEntries();
                $this->lookup[] = $path;
                foreach ($entries as $entry) {
                    $this->lookup[] = $entry;
                }
            }, $path);
        } else {
            $this->lookup[] = $path;
        }
    }

    protected function getAndRemoveLookupEntries(): array
    {
        $entries = [];
        while ($this->lookup->count() > 0) {
            $entries[] = $this->lookup->shift();
        }
        return $entries;
    }

    public function removePath(string $path): void
    {
        foreach ($this->lookup as $i => $p) {
            if ($p === $path) {
                unset($this->lookup[$i]);
            }
        }
    }

    public function getClasses(): array
    {
        $classes = [];
        foreach ($this->classes as $class) {
            $classes[] = $class;
        }
        return $classes;
    }

    public function register(bool $prepend = false): void
    {
        spl_autoload_register([$this, "loadClass"], true, $prepend);
    }

    public function loadClass(string $name): bool
    {
        $path = $this->findClass($name);
        if ($path !== null) {
            include $path;
            if (!class_exists($name, false) && !interface_exists($name, false) && !trait_exists($name, false)) {
                if ($this->getParent() === null) {
                    throw new ClassNotFoundException("Class $name not found");
                }
                return false;
            }

            if (method_exists($name, "onClassLoaded") &&
                (new ReflectionClass($name))->getMethod("onClassLoaded")->isStatic()) {
                $name::onClassLoaded();
            }

            $this->classes[] = $name;
            return true;
        } elseif ($this->getParent() === null) {
            throw new ClassNotFoundException("Class $name not found");
        }

        return false;
    }

    public function findClass(string $name): ?string
    {
        $components = explode("\\", $name);
        $baseName = implode(DIRECTORY_SEPARATOR, $components);

        foreach ($this->lookup as $path) {
            if (PHP_INT_SIZE === 8 && file_exists($path . DIRECTORY_SEPARATOR . $baseName . "__64bit.php")) {
                return $path . DIRECTORY_SEPARATOR . $baseName . "__64bit.php";
            } elseif (PHP_INT_SIZE === 4 && file_exists($path . DIRECTORY_SEPARATOR . $baseName . "__32bit.php")) {
                return $path . DIRECTORY_SEPARATOR . $baseName . "__32bit.php";
            } elseif (file_exists($path . DIRECTORY_SEPARATOR . $baseName . ".php")) {
                return $path . DIRECTORY_SEPARATOR . $baseName . ".php";
            }
        }
        return null;
    }

    public function getParent(): ?ClassLoader
    {
        return $this->parent;
    }
}