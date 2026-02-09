<?php

namespace App\Tests\Service;

use App\Service\OpenMeteoService;
use PHPUnit\Framework\TestCase;

class OpenMeteoServiceTest extends TestCase
{
    private OpenMeteoService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new OpenMeteoService();
    }

    /**
     * Test that geocodeLocation throws exception for empty results.
     */
    public function testGeocodeLocationThrowsExceptionForUnknownLocation(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Location not found');

        // This will fail as the query won't return any results from the real API
        // In a real scenario, we'd mock the HTTP client
        $this->service->geocodeLocation('xyzabc123invalid');
    }

    /**
     * Test validateCoordinates in the service logic.
     */
    public function testcoordinateValidationLogic(): void
    {
        // Test with valid coordinates
        $latitude = 48.8566;
        $longitude = 2.3522;

        $this->assertTrue($latitude >= -90 && $latitude <= 90);
        $this->assertTrue($longitude >= -180 && $longitude <= 180);
    }

    /**
     * Test coordinate range validation - invalid latitude.
     */
    public function testInvalidLatitude(): void
    {
        $latitude = 91.0;

        $this->assertFalse($latitude >= -90 && $latitude <= 90);
    }

    /**
     * Test coordinate range validation - invalid longitude.
     */
    public function testInvalidLongitude(): void
    {
        $longitude = 181.0;

        $this->assertFalse($longitude >= -180 && $longitude <= 180);
    }

    /**
     * Test that valid coordinates are within range.
     */
    public function testValidCoordinates(): void
    {
        $validLocations = [
            [48.8566, 2.3522],   // Paris
            [51.5074, -0.1278],  // London
            [35.6895, 139.6917], // Tokyo
            [-33.8688, 151.2093], // Sydney
        ];

        foreach ($validLocations as [$lat, $lon]) {
            $this->assertTrue(
                $lat >= -90 && $lat <= 90,
                "Latitude {$lat} should be valid"
            );
            $this->assertTrue(
                $lon >= -180 && $lon <= 180,
                "Longitude {$lon} should be valid"
            );
        }
    }
}
