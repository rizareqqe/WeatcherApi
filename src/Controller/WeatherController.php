<?php

namespace App\Controller;

use App\Service\WeatherService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class WeatherController extends AbstractController
{
  #[Route('/api/weather', name: 'api_weather', methods: ['GET'])]
  public function getWeather(Request $request, WeatherService $weatherService): JsonResponse
  {
    $city = $request->query->get('city');

    if (!$city) {
      return $this->json(['message' => 'City parameter is required'], Response::HTTP_BAD_REQUEST);
    }

    $weatherData = $weatherService->getWeather($city);

    if (isset($weatherData['error'])) {
      if ($weatherData['error'] === 'City not found') {
        return $this->json(['message' => 'City not found'], Response::HTTP_BAD_REQUEST);
      }
      return $this->json(['message' => $weatherData['error']], Response::HTTP_SERVICE_UNAVAILABLE);
    }

    return $this->json($weatherData, Response::HTTP_OK);
  }
}
