<template>
  <div class="search-container">
    <form @submit.prevent="handleSearch" class="search-form">
      <div class="input-group">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Entrez le nom de la ville ou les coordonnées (lat, lon)"
          class="search-input"
          :disabled="isLoading"
        />
        <button type="submit" class="search-button" :disabled="isLoading">
          {{ isLoading ? 'Recherche en cours...' : 'Rechercher' }}
        </button>
      </div>
    </form>

    <div v-if="showCoordinatesInput" class="coordinates-input">
      <label>
        Latitude:
        <input v-model.number="latitude" type="number" step="0.0001" />
      </label>
      <label>
        Longitude:
        <input v-model.number="longitude" type="number" step="0.0001" />
      </label>
      <button @click="searchByCoordinates" :disabled="isLoading">Rechercher par coordonnées</button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

defineProps<{
  isLoading: boolean
}>()

const emit = defineEmits<{
  search: [options: { query?: string; latitude?: number; longitude?: number }]
}>()

const searchQuery = ref('')
const showCoordinatesInput = ref(false)
const latitude = ref(0)
const longitude = ref(0)

const handleSearch = async () => {
  if (!searchQuery.value.trim()) {
    return
  }

  const input = searchQuery.value.trim()

  // Essayer de parser comme coordonnées (lat,lon ou lat, lon)
  if (input.includes(',')) {
    const parts = input.split(',').map((s) => s.trim())
    if (parts.length === 2 && parts[0] && parts[1]) {
      const lat = parseFloat(parts[0])
      const lon = parseFloat(parts[1])

      // Valider que les deux parties sont des nombres valides
      if (!isNaN(lat) && !isNaN(lon)) {
        emit('search', {
          latitude: lat,
          longitude: lon,
        })
        searchQuery.value = ''
        return
      }
    }
  }

  // Sinon, traiter comme une recherche de ville
  emit('search', {
    query: input,
  })
  searchQuery.value = ''
}

const searchByCoordinates = () => {
  if (latitude.value && longitude.value) {
    emit('search', {
      latitude: latitude.value,
      longitude: longitude.value,
    })
  }
}
</script>

<style scoped>
.search-container {
  margin-bottom: 2rem;
}

.search-form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.input-group {
  display: flex;
  gap: 0.5rem;
}

.search-input {
  flex: 1;
  padding: 0.75rem;
  border: 2px solid #e0e0e0;
  border-radius: 0.5rem;
  font-size: 1rem;
  transition: border-color 0.3s;
}

.search-input:focus {
  outline: none;
  border-color: #3b82f6;
}

.search-button {
  padding: 0.75rem 1.5rem;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.3s;
}

.search-button:hover:not(:disabled) {
  background-color: #2563eb;
}

.search-button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.error-message {
  color: #ef4444;
  padding: 0.75rem;
  background-color: #fecaca;
  border-radius: 0.5rem;
}

.coordinates-input {
  display: flex;
  gap: 1rem;
  align-items: flex-end;
}

.coordinates-input label {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
  font-weight: 500;
}

.coordinates-input input {
  padding: 0.5rem;
  border: 2px solid #e0e0e0;
  border-radius: 0.25rem;
}
</style>
