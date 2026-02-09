<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Favorite;
use PHPUnit\Framework\TestCase;

class FavoriteTest extends TestCase
{
    /**
     * Test Favorite entity creation and getters/setters.
     */
    public function testFavoriteCreation(): void
    {
        $favorite = new Favorite();
        $favorite->setName('Paris');
        $favorite->setLatitude(48.8566);
        $favorite->setLongitude(2.3522);

        $this->assertEquals('Paris', $favorite->getName());
        $this->assertEquals(48.8566, $favorite->getLatitude());
        $this->assertEquals(2.3522, $favorite->getLongitude());
        $this->assertInstanceOf(\DateTimeImmutable::class, $favorite->getCreatedAt());
    }

    /**
     * Test Favorite fluent setters return self for chaining.
     */
    public function testFluentSetters(): void
    {
        $favorite = new Favorite();

        $result = $favorite->setName('Tokyo')
            ->setLatitude(35.6895)
            ->setLongitude(139.6917);

        $this->assertSame($favorite, $result);
        $this->assertEquals('Tokyo', $favorite->getName());
        $this->assertEquals(35.6895, $favorite->getLatitude());
        $this->assertEquals(139.6917, $favorite->getLongitude());
    }

    /**
     * Test Favorite createdAt is immutable and set at construction.
     */
    public function testCreatedAtIsImmutable(): void
    {
        $before = new \DateTimeImmutable();
        $favorite = new Favorite();
        $after = new \DateTimeImmutable();

        $createdAt = $favorite->getCreatedAt();

        $this->assertInstanceOf(\DateTimeImmutable::class, $createdAt);
        $this->assertTrue($createdAt >= $before);
        $this->assertTrue($createdAt <= $after);
    }
}
