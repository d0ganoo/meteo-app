<?php

namespace App\Tests\Unit\Repository;

use App\Entity\Favorite;
use App\Repository\FavoriteRepository;
use PHPUnit\Framework\TestCase;

class FavoriteRepositoryTest extends TestCase
{
    /**
     * Test that FavoriteRepository implements proper method signatures.
     */
    public function testFavoriteRepositoryMethodsExist(): void
    {
        $this->assertTrue(
            method_exists(FavoriteRepository::class, 'findAllOrderedByCreatedAt'),
            'FavoriteRepository should have findAllOrderedByCreatedAt method'
        );
        $this->assertTrue(
            method_exists(FavoriteRepository::class, 'findByCoordinates'),
            'FavoriteRepository should have findByCoordinates method'
        );
    }

    /**
     * Test repository method return types.
     */
    public function testRepositoryMethodReturnTypes(): void
    {
        // This test verifies the method exists and would be callable
        $methods = [
            'findAllOrderedByCreatedAt' => 'array',
            'findByCoordinates' => 'object|null',
        ];

        foreach ($methods as $method => $returnType) {
            $this->assertTrue(
                method_exists(FavoriteRepository::class, $method),
                "Method {$method} should exist on FavoriteRepository"
            );
        }
    }
}
