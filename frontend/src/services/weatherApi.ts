import type { SearchResult, Location, WeatherData } from '@/types'

const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

export class WeatherApiService {
  private baseUrl: string

  constructor(baseUrl: string = API_BASE_URL) {
    this.baseUrl = baseUrl
  }

  /**
   * Search weather by city name or coordinates
   */
  async searchWeather(
    query?: string,
    latitude?: number,
    longitude?: number
  ): Promise<{
    location: Location
    weather: WeatherData
  }> {
    const params = new URLSearchParams()

    if (query) {
      params.append('query', query)
    } else if (latitude !== undefined && longitude !== undefined) {
      params.append('latitude', latitude.toString())
      params.append('longitude', longitude.toString())
    } else {
      throw new Error('Please provide either a city name or coordinates')
    }

    const response = await fetch(`${this.baseUrl}/weather?${params}`)
    if (!response.ok) {
      const error = await response.json()
      throw new Error(error.error || 'Failed to search weather')
    }

    return response.json()
  }

  /**
   * Save a search to favorites
   */
  async saveSearch(
    location: Location,
    weatherData?: WeatherData
  ): Promise<SearchResult> {
    const response = await fetch(`${this.baseUrl}/searches`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        latitude: location.latitude,
        longitude: location.longitude,
        name: location.name,
        weatherData,
      }),
    })

    if (!response.ok) {
      const error = await response.json()
      throw new Error(error.error || 'Failed to save search')
    }

    return response.json()
  }

  /**
   * Get all saved searches
   */
  async getSearches(): Promise<SearchResult[]> {
    const response = await fetch(`${this.baseUrl}/searches`)

    if (!response.ok) {
      throw new Error('Failed to fetch searches')
    }

    return response.json()
  }

  /**
   * Get a specific search
   */
  async getSearch(id: number): Promise<SearchResult> {
    const response = await fetch(`${this.baseUrl}/searches/${id}`)

    if (!response.ok) {
      throw new Error('Failed to fetch search')
    }

    return response.json()
  }

  /**
   * Delete a search
   */
  async deleteSearch(id: number): Promise<void> {
    const response = await fetch(`${this.baseUrl}/searches/${id}`, {
      method: 'DELETE',
    })

    if (!response.ok) {
      throw new Error('Failed to delete search')
    }
  }
}

export const weatherApi = new WeatherApiService()
