<template>
  <aside class="sidebar">
    <div class="sidebar-header">
      <h2>⭐ Favoris</h2>
    </div>

    <div v-if="searches.length === 0" class="empty-state">
      <p>Aucun favori enregistré</p>
      <p class="hint">Recherchez une ville et cliquez sur ♥ pour l'ajouter</p>
    </div>

    <div v-else class="favorites-list">
      <div
        v-for="search in searches"
        :key="search.id"
        class="favorite-item"
        :class="{ active: isActive(search) }"
        @click="selectFavorite(search)"
      >
        <div class="favorite-info">
          <h4>{{ search.name }}</h4>
        </div>
        <button @click.stop="deleteFavorite(search.id)" class="delete-btn" title="Supprimer">
          ×
        </button>
      </div>
    </div>
  </aside>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { SearchResult } from '@/types'
import { useWeatherStore } from '@/stores/weatherStore'

defineProps<{
  searches: SearchResult[]
}>()

const emit = defineEmits<{
  select: [search: SearchResult]
  delete: [id: number]
}>()

const weatherStore = useWeatherStore()

const selectFavorite = (search: SearchResult) => {
  emit('select', search)
}

const deleteFavorite = (id: number) => {
  emit('delete', id)
}

const isActive = (search: SearchResult) => {
  if (!weatherStore.currentSearch?.location) return false
  const current = weatherStore.currentSearch.location
  return current.latitude === search.latitude && current.longitude === search.longitude
}
</script>

<style scoped>
.sidebar {
  width: 280px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  height: 100vh;
  position: fixed;
  left: 0;
  top: 0;
  overflow-y: auto;
  box-shadow: 2px 0 8px rgba(0, 0, 0, 0.15);
  color: white;
  display: flex;
  flex-direction: column;
}

.sidebar-header {
  padding: 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  background: rgba(0, 0, 0, 0.1);
}

.sidebar-header h2 {
  margin: 0;
  font-size: 1.3rem;
  font-weight: 600;
}

.empty-state {
  padding: 2rem 1.5rem;
  text-align: center;
  opacity: 0.9;
}

.empty-state p {
  margin: 0.5rem 0;
  font-size: 0.9rem;
}

.empty-state .hint {
  font-size: 0.8rem;
  opacity: 0.8;
}

.favorites-list {
  flex: 1;
  overflow-y: auto;
  padding: 1rem 0.75rem;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.favorite-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.875rem;
  background: rgba(255, 255, 255, 0.15);
  border-radius: 0.5rem;
  cursor: pointer;
  transition: all 0.2s ease;
  border: 2px solid transparent;
}

.favorite-item:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: translateX(4px);
}

.favorite-item.active {
  background: rgba(255, 255, 255, 0.3);
  border-color: rgba(255, 255, 255, 0.5);
  font-weight: 600;
}

.favorite-info {
  flex: 1;
  min-width: 0;
}

.favorite-info h4 {
  margin: 0 0 0.25rem 0;
  font-size: 0.95rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  font-weight: 600;
}

.location-detail {
  margin: 0;
  font-size: 0.75rem;
  opacity: 0.8;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.weather-hint {
  margin: 0.25rem 0 0 0;
  font-size: 0.8rem;
  opacity: 0.9;
  font-weight: 500;
}

.delete-btn {
  background: rgba(255, 255, 255, 0.2);
  border: none;
  color: white;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  font-size: 1.2rem;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  margin-left: 0.5rem;
}

.delete-btn:hover {
  background: rgba(255, 0, 0, 0.6);
}

.delete-btn:active {
  transform: scale(0.95);
}

/* Scrollbar styling */
.favorites-list::-webkit-scrollbar {
  width: 6px;
}

.favorites-list::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.1);
}

.favorites-list::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.3);
  border-radius: 3px;
}

.favorites-list::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.5);
}
</style>
