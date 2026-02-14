<?php

namespace JordJD\Distance\Types;

use JordJD\Distance\Interfaces\TypeInterface;
use JordJD\Distance\Point;

/**
 * Class Euclidean
 * @package JordJD\Distance\Types
 */
class Euclidean extends EuclideanSquare implements TypeInterface
{
    /**
     * @param Point $a
     * @param Point $b
     * @return float|int
     */
    public function calculate(Point $a, Point $b)
    {
        $distance = parent::calculate($a, $b);
        $distance = sqrt($distance);

        return $distance;
    }
}