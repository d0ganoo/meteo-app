<template>
  <div class="search-history">
    <h3>Recherches enregistrées</h3>
    <div v-if="searches.length === 0" class="empty-state">
      <p>Aucune recherche enregistrée pour le moment. Commencez par rechercher une ville!</p>
    </div>

    <div v-else class="searches-list">
      <div v-for="search in searches" :key="search.id" class="search-item">
        <div class="search-info" @click="selectSearch(search)">
          <h4>{{ search.name }}</h4>
          <p class="coordinates">
            {{ search.latitude.toFixed(4) }}°, {{ search.longitude.toFixed(4) }}°
          </p>
          <p class="date">
            {{ formatDate(search.createdAt) }}
          </p>
        </div>
        <button @click="deleteSearch(search.id)" class="delete-button" title="Delete">×</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { SearchResult } from '@/types'

defineProps<{
  searches: SearchResult[]
}>()

const emit = defineEmits<{
  select: [search: SearchResult]
  delete: [id: number]
}>()

const selectSearch = (search: SearchResult) => {
  emit('select', search)
}

const deleteSearch = (id: number) => {
  emit('delete', id)
}

const formatDate = (dateString: string): string => {
  const date = new Date(dateString)
  return date.toLocaleDateString('fr-FR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
</script>

<style scoped>
.search-history {
  background: white;
  border-radius: 1rem;
  padding: 1.5rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

h3 {
  margin: 0 0 1rem 0;
  color: #2d3748;
}

.empty-state {
  text-align: center;
  color: #718096;
  padding: 2rem;
}

.searches-list {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.search-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem;
  background-color: #f7fafc;
  border-radius: 0.75rem;
  transition: background-color 0.2s;
}

.search-item:hover {
  background-color: #edf2f7;
}

.search-info {
  flex: 1;
  cursor: pointer;
}

.search-info h4 {
  margin: 0 0 0.25rem 0;
  color: #2d3748;
  font-size: 1rem;
}

.coordinates {
  margin: 0.25rem 0;
  color: #718096;
  font-size: 0.85rem;
}

.date {
  margin: 0.25rem 0 0 0;
  color: #a0aec0;
  font-size: 0.8rem;
}

.delete-button {
  width: 2rem;
  height: 2rem;
  padding: 0;
  margin-left: 1rem;
  background-color: #fed7d7;
  color: #c53030;
  border: none;
  border-radius: 0.5rem;
  font-size: 1.5rem;
  cursor: pointer;
  transition: background-color 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.delete-button:hover {
  background-color: #fc8181;
  color: white;
}
</style>
