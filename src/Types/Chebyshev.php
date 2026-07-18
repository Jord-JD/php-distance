<?php

namespace JordJD\Distance\Types;

use JordJD\Distance\Interfaces\TypeInterface;
use JordJD\Distance\Point;

class Chebyshev implements TypeInterface
{
    /**
     * @param Point $a
     * @param Point $b
     * @return float|int
     */
    public function calculate(Point $a, Point $b)
    {
        $aCoordinates = $a->getCoordinates();
        $bCoordinates = $b->getCoordinates();
        $distance = 0;

        for ($i = 0; $i < $a->getDimensions(); $i++) {
            $distance = max($distance, abs($bCoordinates[$i] - $aCoordinates[$i]));
        }

        return $distance;
    }
}
