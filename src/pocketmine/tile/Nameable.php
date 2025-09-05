<?php

declare(strict_types=1);

namespace pocketmine\tile;
interface Nameable
{
    /**
     * @return string
     */
    public function getName();

    /**
     * @param void $str
     */
    public function setName($str);

    /**
     * @return bool
     */
    public function hasName();
}
