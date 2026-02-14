<?php

namespace JordJD\Distance\Types;

use JordJD\Distance\Interfaces\TypeInterface;
use JordJD\Distance\Point;

/**
 * Class Euclidean
 * @package JordJD\Distance\Types
 */
class EuclideanSquare implements TypeInterface
{
    /**
     * @param Point $a
     * @param Point $b
     * @return float|int
     */
    public function calculate(Point $a, Point $b)
    {
        $dimensions = $a->getDimensions();
        $aCoords = $a->getCoordinates();
        $bCoords = $b->getCoordinates();

        $distance = 0;

        for($i = 0; $i < $dimensions; $i++) {
            $distance += ($bCoords[$i] - $aCoords[$i]) ** 2;
        }

        return $distance;
    }
}