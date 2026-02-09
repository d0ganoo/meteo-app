<template>
  <div class="home-layout">
    <Sidebar
      :searches="weatherStore.searches"
      @select="handleSelectSearch"
      @delete="handleDeleteSearch"
    />

    <main class="main-content">
      <div class="container">
        <header class="app-header">
          <h1>Application Météo</h1>
          <p>Recherchez des informations météorologiques et enregistrez vos emplacements favoris</p>
        </header>

        <SearchBar :is-loading="weatherStore.isLoading" @search="handleSearch" />

        <div
          v-if="weatherStore.currentSearch && weatherStore.currentSearch.location"
          :key="
            weatherStore.currentSearch.location.latitude +
            '_' +
            weatherStore.currentSearch.location.longitude
          "
          class="current-section"
        >
          <WeatherCard
            :location="weatherStore.currentSearch.location"
            :weather="weatherStore.currentSearch.weatherData || {}"
            :saved-searches="weatherStore.searches"
            @save="handleSaveSearch"
          />
        </div>
      </div>
    </main>

    <!-- Toast for errors, success messages, etc -->
    <Toast
      :message="toastMessage"
      :type="toastType"
      :title="toastTitle"
      @close="toastMessage = null"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useWeatherStore } from '@/stores/weatherStore'
import { weatherApi } from '@/services/weatherApi'
import SearchBar from '@/components/SearchBar.vue'
import WeatherCard from '@/components/WeatherCard.vue'
import Sidebar from '@/components/Sidebar.vue'
import Toast from '@/components/Toast.vue'
import type { SearchResult, CurrentSearch } from '@/types'

const weatherStore = useWeatherStore()

// Toast state
const toastMessage = ref<string | null>(null)
const toastType = ref<'error' | 'success' | 'warning' | 'info'>('info')
const toastTitle = ref('Notification')

/**
 * Affiche une erreur toast avec titre et message
 */
const showErrorToast = (error: string | unknown) => {
  toastTitle.value = '❌ Erreur'
  toastType.value = 'error'

  if (error instanceof Error) {
    toastMessage.value = error.message
  } else if (typeof error === 'string') {
    toastMessage.value = error
  } else {
    toastMessage.value = 'Une erreur est survenue'
  }
}

/**
 * Affiche un toast de succès
 */
const showSuccessToast = (message: string) => {
  toastTitle.value = '✅ Succès'
  toastType.value = 'success'
  toastMessage.value = message
}

onMounted(async () => {
  try {
    weatherStore.setLoading(true)
    const searches = await weatherApi.getSearches()
    searches.forEach((s) => {
      const existing = weatherStore.searches.find((search) => search.id === s.id)
      if (!existing) {
        weatherStore.addSearch(s)
      }
    })
  } catch (err) {
    showErrorToast(err)
  } finally {
    weatherStore.setLoading(false)
  }
})

const handleSearch = async (options: { query?: string; latitude?: number; longitude?: number }) => {
  try {
    weatherStore.setLoading(true)

    const result = await weatherApi.searchWeather(
      options.query,
      options.latitude,
      options.longitude
    )

    const currentSearch: CurrentSearch = {
      id: 0,
      name: result.location.name,
      latitude: result.location.latitude,
      longitude: result.location.longitude,
      createdAt: new Date().toISOString(),
      location: result.location,
      weatherData: result.weather,
    }

    weatherStore.setCurrentSearch(currentSearch)
  } catch (err) {
    showErrorToast(err)
  } finally {
    weatherStore.setLoading(false)
  }
}

const handleSaveSearch = async () => {
  if (!weatherStore.currentSearch?.location) return

  try {
    weatherStore.setLoading(true)
    const search = await weatherApi.saveSearch(weatherStore.currentSearch.location!)

    weatherStore.addSearch(search)
    showSuccessToast(`"${search.name}" a été enregistré dans vos favoris !`)
  } catch (err) {
    showErrorToast(err)
  } finally {
    weatherStore.setLoading(false)
  }
}

const handleSelectSearch = async (search: SearchResult) => {
  try {
    weatherStore.setLoading(true)

    // Fetch fresh weather data using the name - will include country/region
    const result = await weatherApi.searchWeather(search.name)

    // Keep the saved favorite's name
    result.location.name = search.name

    // Create CurrentSearch with location object and fresh weather data
    const currentSearch: CurrentSearch = {
      id: search.id,
      name: search.name,
      latitude: search.latitude,
      longitude: search.longitude,
      createdAt: search.createdAt,
      location: result.location,
      weatherData: result.weather,
    }

    weatherStore.setCurrentSearch(currentSearch)
  } catch (err) {
    showErrorToast(err)
  } finally {
    weatherStore.setLoading(false)
  }
}

const handleDeleteSearch = async (id: number) => {
  try {
    const searchName = weatherStore.searches.find((s) => s.id === id)?.name || 'Favori'
    await weatherApi.deleteSearch(id)
    weatherStore.removeSearch(id)
    showSuccessToast(`"${searchName}" a été supprimé de vos favoris`)
  } catch (err) {
    showErrorToast(err)
  }
}
</script>

<style scoped>
.home-layout {
  display: flex;
  min-height: 100vh;
}

.main-content {
  flex: 1;
  margin-left: 280px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 2rem 0;
}

.container {
  max-width: 1024px;
  margin: 0 auto;
  padding: 0 1rem;
}

.app-header {
  text-align: center;
  color: white;
  margin-bottom: 3rem;
}

.app-header h1 {
  font-size: 3rem;
  margin: 0 0 0.5rem 0;
  font-weight: 700;
}

.app-header p {
  font-size: 1.1rem;
  opacity: 0.95;
  margin: 0;
}

.current-section {
  margin-bottom: 3rem;
}

@media (max-width: 1024px) {
  .main-content {
    margin-left: 0;
    padding: 1.5rem 0;
  }

  .app-header h1 {
    font-size: 2rem;
  }

  .app-header p {
    font-size: 0.95rem;
  }
}

@media (max-width: 768px) {
  .app-header h1 {
    font-size: 1.75rem;
  }

  .app-header p {
    font-size: 0.85rem;
  }
}
</style>
