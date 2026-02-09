export interface SearchResult {
  id: number
  name: string
  latitude: number
  longitude: number
  createdAt: string
}

export interface CurrentSearch extends SearchResult {
  location?: Location
  weatherData?: WeatherData
}

export interface Location {
  id?: number
  name: string
  latitude: number
  longitude: number
  country?: string
  region?: string
  createdAt?: string
}

export interface WeatherData {
  current?: {
    temperature_2m: number
    weather_code: number
    wind_speed_10m: number
    humidity?: number
    relative_humidity_2m?: number
    apparent_temperature: number
  }
  daily?: {
    weather_code: number[]
    temperature_2m_max: number[]
    temperature_2m_min: number[]
    wind_speed_10m_max: number[]
  }
}

export interface APIResponse<T> {
  data?: T
  error?: string
  message?: string
}
