<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class WeatherService
{
  private $httpClient;
  private $apiKey;

  public function __construct(
    HttpClientInterface $httpClient,
    ParameterBagInterface $params
  ) {
    $this->httpClient = $httpClient;
    $this->apiKey = $params->get('openweather.api_key');

    if (empty($this->apiKey)) {
      error_log('WeatherService: API key is empty!');
    } else {
      error_log('WeatherService: API key loaded successfully');
    }
  }

  public function getWeather(string $city): array
  {
    try {
      if (empty($this->apiKey)) {
        return ['error' => 'API key is not configured'];
      }

      $response = $this->httpClient->request('GET', 'http://api.openweathermap.org/data/2.5/weather', [
        'query' => [
          'q' => $city,
          'appid' => $this->apiKey,
          'units' => 'metric',
          'lang' => 'ru'
        ]
      ]);

      $statusCode = $response->getStatusCode();
      $content = $response->getContent(false);

      if ($statusCode === 404) {
        return ['error' => 'City not found'];
      }

      if ($statusCode !== 200) {
        $errorData = json_decode($content, true);
        $errorMessage = $errorData['message'] ?? 'Unknown error';
        return ['error' => 'API error: ' . $errorMessage];
      }

      $data = $response->toArray();

      return [
        'city' => $data['name'],
        'temperature' => round($data['main']['temp']),
        'feels_like' => round($data['main']['feels_like']),
        'humidity' => $data['main']['humidity'],
        'description' => $data['weather'][0]['description']
      ];
    } catch (\Exception $e) {
      error_log('WeatherService Exception: ' . $e->getMessage());
      return ['error' => 'Service unavailable: ' . $e->getMessage()];
    }
  }
}
