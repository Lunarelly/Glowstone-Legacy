<?php

declare(strict_types=1);

interface ClassLoader
{
    /**
     * Adds a path to the lookup list
     */
    public function addPath(string $path, bool $prepend = false): void;

    /**
     * Removes a path from the lookup list
     */
    public function removePath(string $path): void;

    /**
     * Returns an array of the classes loaded
     */
    public function getClasses(): array;

    /**
     * Returns the parent ClassLoader, if any
     */
    public function getParent(): ?ClassLoader;

    /**
     * Attaches the ClassLoader to the PHP runtime
     */
    public function register(bool $prepend = false): void;

    /**
     * Called when there is a class to load
     * @throws ClassNotFoundException
     */
    public function loadClass(string $name): bool;

    /**
     * Returns the path for the class, if any
     */
    public function findClass(string $name): ?string;
}