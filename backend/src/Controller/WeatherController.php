<?php

namespace App\Controller;

use App\Entity\Favorite;
use App\Repository\FavoriteRepository;
use App\Service\OpenMeteoService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api', format: 'json')]
class WeatherController extends AbstractController
{
    public function __construct(
        private readonly OpenMeteoService $openMeteoService,
        private readonly FavoriteRepository $favoriteRepository,
    ) {
    }

    /**
     * Search weather for a city by name or coordinates.
     * GET /api/weather?query=Paris
     * GET /api/weather?latitude=48.8566&longitude=2.3522
     */
    #[Route('/weather', name: 'app_weather_search', methods: ['GET', 'OPTIONS'])]
    public function search(Request $request): Response
    {
        if ($request->isMethod('OPTIONS')) {
            return $this->createCorsResponse();
        }

        try {
            $query = $request->query->get('query');
            $latitude = $request->query->get('latitude');
            $longitude = $request->query->get('longitude');

            $this->validateSearchParams($query, $latitude, $longitude);

            if ($query) {
                [$latitude, $longitude, $location] = $this->openMeteoService->geocodeLocation($query);
            } else {
                $location = $this->createLocationFromCoordinates((float) $latitude, (float) $longitude);
            }

            $weather = $this->openMeteoService->fetchWeather((float) $latitude, (float) $longitude);

            return $this->createCorsResponse(
                $this->json([
                    'location' => $location,
                    'weather' => $weather,
                ])
            );
        } catch (\Exception $e) {
            return $this->handleSearchError($e);
        }
    }

    /**
     * Create a new favorite location.
     * POST /api/searches
     */
    #[Route('/searches', name: 'app_search_create', methods: ['POST', 'OPTIONS'])]
    public function createSearch(Request $request): Response
    {
        if ($request->isMethod('OPTIONS')) {
            return $this->createCorsResponse();
        }

        try {
            $data = json_decode($request->getContent(), true);

            if (!isset($data['latitude'], $data['longitude'])) {
                return $this->createCorsResponse(
                    $this->json(
                        ['error' => 'latitude and longitude are required'],
                        Response::HTTP_BAD_REQUEST
                    )
                );
            }

            $favorite = new Favorite();
            $favorite->setLatitude((float) $data['latitude']);
            $favorite->setLongitude((float) $data['longitude']);
            $favorite->setName($data['name'] ?? 'Location');

            $this->favoriteRepository->getEntityManager()->persist($favorite);
            $this->favoriteRepository->getEntityManager()->flush();

            return $this->createCorsResponse(
                $this->json([
                    'id' => $favorite->getId(),
                    'name' => $favorite->getName(),
                    'latitude' => $favorite->getLatitude(),
                    'longitude' => $favorite->getLongitude(),
                    'createdAt' => $favorite->getCreatedAt()->format('c'),
                ], Response::HTTP_CREATED)
            );
        } catch (\Exception $e) {
            return $this->createCorsResponse(
                $this->json(
                    ['error' => $e->getMessage()],
                    Response::HTTP_INTERNAL_SERVER_ERROR
                )
            );
        }
    }

    /**
     * List all favorite locations.
     * GET /api/searches
     */
    #[Route('/searches', name: 'app_searches_list', methods: ['GET', 'OPTIONS'])]
    public function listSearches(Request $request): Response
    {
        if ($request->isMethod('OPTIONS')) {
            return $this->createCorsResponse();
        }

        $favorites = $this->favoriteRepository->findAllOrderedByCreatedAt();

        $data = array_map($this->formatFavorite(...), $favorites);

        return $this->createCorsResponse($this->json($data));
    }

    /**
     * Get a specific favorite location.
     * GET /api/searches/{id}
     */
    #[Route('/searches/{id}', name: 'app_search_get', methods: ['GET', 'OPTIONS'])]
    public function getSearch(int $id, Request $request): Response
    {
        if ($request->isMethod('OPTIONS')) {
            return $this->createCorsResponse();
        }

        $favorite = $this->favoriteRepository->find($id);

        if (!$favorite) {
            return $this->createCorsResponse(
                $this->json(
                    ['error' => 'Favorite not found'],
                    Response::HTTP_NOT_FOUND
                )
            );
        }

        return $this->createCorsResponse($this->json($this->formatFavorite($favorite)));
    }

    /**
     * Delete a favorite location.
     * DELETE /api/searches/{id}
     */
    #[Route('/searches/{id}', name: 'app_search_delete', methods: ['DELETE', 'OPTIONS'])]
    public function deleteSearch(int $id, Request $request): Response
    {
        if ($request->isMethod('OPTIONS')) {
            return $this->createCorsResponse();
        }

        $favorite = $this->favoriteRepository->find($id);

        if (!$favorite) {
            return $this->createCorsResponse(
                $this->json(
                    ['error' => 'Favorite not found'],
                    Response::HTTP_NOT_FOUND
                )
            );
        }

        $this->favoriteRepository->getEntityManager()->remove($favorite);
        $this->favoriteRepository->getEntityManager()->flush();

        return $this->createCorsResponse(new Response(null, Response::HTTP_NO_CONTENT));
    }

    /**
     * Validate search parameters.
     *
     * @throws \Exception
     */
    private function validateSearchParams(?string $query, ?string $latitude, ?string $longitude): void
    {
        // Case 1: Neither query nor coordinates provided
        if (!$query && (null === $latitude && null === $longitude)) {
            throw new \Exception('Veuillez fournir soit le nom d\'une ville, soit des coordonnées (latitude et longitude)');
        }

        // Case 2: Partially provided coordinates
        if (($latitude !== null && null === $longitude) || (null === $latitude && $longitude !== null)) {
            throw new \Exception('Latitude et longitude doivent être fournies ensemble');
        }

        // Case 3: Validate coordinate ranges
        if (null !== $latitude && null !== $longitude) {
            $lat = (float) $latitude;
            $lon = (float) $longitude;

            if ($lat < -90 || $lat > 90) {
                throw new \Exception('Latitude invalide : doit être entre -90 et 90');
            }

            if ($lon < -180 || $lon > 180) {
                throw new \Exception('Longitude invalide : doit être entre -180 et 180');
            }
        }
    }

    /**
     * Create a location array from coordinates.
     */
    private function createLocationFromCoordinates(float $latitude, float $longitude): array
    {
        return [
            'name' => "Location ({$latitude}, {$longitude})",
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];
    }

    /**
     * Format a favorite for JSON response.
     */
    private function formatFavorite(Favorite $favorite): array
    {
        return [
            'id' => $favorite->getId(),
            'name' => $favorite->getName(),
            'latitude' => $favorite->getLatitude(),
            'longitude' => $favorite->getLongitude(),
            'createdAt' => $favorite->getCreatedAt()->format('c'),
        ];
    }

    /**
     * Handle search errors.
     */
    private function handleSearchError(\Exception $e): Response
    {
        $message = $e->getMessage();
        $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR;

        if (str_contains($message, 'Location not found')) {
            $statusCode = Response::HTTP_NOT_FOUND;
            $message = 'Ville non trouvée. Vérifiez l\'orthographe et réessayez.';
        } elseif (str_contains($message, 'Geocoding failed')) {
            $statusCode = Response::HTTP_BAD_REQUEST;
            $message = 'Erreur lors de la recherche. Vérifiez les paramètres et réessayez.';
        } elseif (str_contains($message, 'Unable to fetch weather')) {
            $statusCode = Response::HTTP_SERVICE_UNAVAILABLE;
            $message = 'Impossible de récupérer les données météorologiques. Veuillez réessayer.';
        }

        return $this->createCorsResponse(
            $this->json(['error' => $message], $statusCode)
        );
    }

    /**
     * Create a response with CORS headers.
     */
    private function createCorsResponse(Response|JsonResponse|null $response = null): Response
    {
        if (null === $response) {
            $response = new Response();
        }

        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        $response->headers->set('Access-Control-Max-Age', '3600');

        return $response;
    }
}
