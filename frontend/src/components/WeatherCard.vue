<template>
  <div v-if="location" class="weather-card">
    <div class="location-header">
      <h2>{{ location.name }}</h2>
      <p class="coordinates">
        {{ location.latitude.toFixed(4) }}°, {{ location.longitude.toFixed(4) }}°
      </p>
      <p v-if="location.country || location.region" class="region">
        <span v-if="location.region">{{ location.region }}, </span>
        <span v-if="location.country">{{ location.country }}</span>
      </p>
    </div>

    <div v-if="weather && weather.current" class="current-weather">
      <div class="temperature">
        <span class="value">{{ (weather.current.temperature_2m as number).toFixed(1) }}°C</span>
        <span class="feels-like">
          Ressenti {{ (weather.current.apparent_temperature as number).toFixed(1) }}°C
        </span>
      </div>

      <div class="details">
        <div class="detail-item">
          <span class="label">Vitesse du vent</span>
          <span class="value">{{ (weather.current.wind_speed_10m as number).toFixed(1) }} m/s</span>
        </div>
        <div class="detail-item">
          <span class="label">Humidité</span>
          <span class="value"
            >{{ weather.current.relative_humidity_2m ?? weather.current.humidity }}%</span
          >
        </div>
      </div>
    </div>

    <div class="actions">
      <button @click="saveFavorite" class="save-button">
        {{ isSaved ? '✓ Enregistré' : 'Ajouter aux favoris' }}
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import type { Location, WeatherData, SearchResult } from '@/types'

const props = defineProps<{
  location: Location
  weather: WeatherData
  savedSearches: SearchResult[]
}>()

const emit = defineEmits<{
  save: [label: string]
}>()

const customLabel = ref('')
const isSaved = computed(() => {
  return props.savedSearches.some(
    (s) => s.latitude === props.location.latitude && s.longitude === props.location.longitude
  )
})

const saveFavorite = () => {
  const label = customLabel.value || props.location.name
  emit('save', label)
  customLabel.value = ''
}
</script>

<style scoped>
.weather-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-radius: 1rem;
  padding: 2rem;
  margin-bottom: 2rem;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.location-header h2 {
  margin: 0;
  font-size: 2rem;
  margin-bottom: 0.5rem;
}

.coordinates {
  margin: 0.5rem 0;
  opacity: 0.9;
  font-size: 0.9rem;
}

.region {
  opacity: 0.85;
  font-size: 0.85rem;
}

.current-weather {
  margin: 2rem 0;
  padding: 1.5rem 0;
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.temperature {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  margin-bottom: 1.5rem;
}

.temperature .value {
  font-size: 3rem;
  font-weight: bold;
}

.feels-like {
  font-size: 1rem;
  opacity: 0.9;
}

.details {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 1rem;
}

.detail-item {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.detail-item .label {
  font-size: 0.85rem;
  opacity: 0.8;
}

.detail-item .value {
  font-size: 1.25rem;
  font-weight: 600;
}

.actions {
  display: flex;
  gap: 1rem;
  margin-top: 1.5rem;
}

.save-button {
  padding: 0.75rem 1.5rem;
  background-color: rgba(255, 255, 255, 0.2);
  color: white;
  border: 2px solid white;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s;
}

.save-button:hover {
  background-color: white;
  color: #667eea;
}
</style>
