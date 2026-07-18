<?php

namespace JordJD\Distance\Tests;

use JordJD\Distance\Distance;
use JordJD\Distance\Point;
use JordJD\Distance\Types\Chebyshev;
use JordJD\Distance\Types\Euclidean;
use JordJD\Distance\Types\EuclideanSquare;
use JordJD\Distance\Types\Haversine;
use JordJD\Distance\Types\Manhattan;
use PHPUnit\Framework\TestCase;

class DistanceTest extends TestCase
{
    public function distanceTypeProvider()
    {
        return [
            [new Euclidean(), 28.284271247462],
            [new EuclideanSquare(), 800],
            [new Haversine(), 3040.6028180682],
            [new Manhattan(), 40],
            [new Chebyshev(), 20],
        ];
    }

    public function testDistanceTypesSupportMoreThanTwoDimensions()
    {
        $a = new Point(1, 2, 3);
        $b = new Point(4, -2, 9);

        $manhattan = (new Distance())->type(new Manhattan())->from($a)->to($b)->get();
        $chebyshev = (new Distance())->type(new Chebyshev())->from($a)->to($b)->get();

        $this->assertSame(13, $manhattan);
        $this->assertSame(6, $chebyshev);
    }

    /**
     * @dataProvider distanceTypeProvider
     */
    public function testGetWithSpecificDistance($distanceType, $expectedDistance)
    {
        $a = new Point(10, 20);
        $b = new Point(30, 40);
        $distance = new Distance();
        $actualDistance = $distance
            ->type($distanceType)
            ->from($a)
            ->to($b)
            ->get();

        $this->assertEqualsWithDelta($expectedDistance, $actualDistance, 0.000000000001);
    }

    public function testGetWithDifferentCoordinateDimension()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Points must have the same number of dimensions.');

        $a = new Point(10, 20, 30);
        $b = new Point(30, 40);
        $distance = new Distance();
        $distance
            ->from($a)
            ->to($b)
            ->get();
    }

    public function testGetWithDifferentCoordinateDimensionOnHaversine()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Geographic coordinate points can only have 2 dimensions, latitude and longitude.');

        $a = new Point(10, 20, 30);
        $b = new Point(10, 20, 30);

        $distance = new Distance();
        $distance
            ->type(new Haversine())
            ->from($a)
            ->to($b)
            ->get();
    }
}
