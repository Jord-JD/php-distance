<?php

namespace JordJD\Distance\Interfaces;

use JordJD\Distance\Point;

/**
 * Interface TypeInterface
 * @package JordJD\Distance\Interfaces
 */
interface TypeInterface
{
    /**
     * @param Point $a
     * @param Point $b
     * @return mixed
     */
    public function calculate(Point $a, Point $b);
}