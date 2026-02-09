import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import type { SearchResult, CurrentSearch, Location } from '@/types'

export const useWeatherStore = defineStore('weather', () => {
  const currentSearch = ref<CurrentSearch | null>(null)
  const searches = ref<SearchResult[]>([])
  const isLoading = ref(false)
  const error = ref<string | null>(null)

  const recentSearches = computed(() => searches.value.slice(0, 5))

  const setCurrentSearch = (search: CurrentSearch | null) => {
    currentSearch.value = search
  }

  const addSearch = (search: SearchResult) => {
    searches.value.unshift(search)
  }

  const removeSearch = (id: number) => {
    searches.value = searches.value.filter((s) => s.id !== id)
  }

  const setLoading = (loading: boolean) => {
    isLoading.value = loading
  }

  const setError = (err: string | null) => {
    error.value = err
  }

  const clearError = () => {
    error.value = null
  }

  return {
    currentSearch,
    searches,
    isLoading,
    error,
    recentSearches,
    setCurrentSearch,
    addSearch,
    removeSearch,
    setLoading,
    setError,
    clearError,
  }
})
