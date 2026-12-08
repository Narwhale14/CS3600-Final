<script setup lang="ts">
import { ref } from 'vue';
import { getDealerships, type Dealership } from '../cars.ts';

const dealerships = ref<Dealership[]>([]);
getDealerships().then(result => dealerships.value = result).catch(console.error);
</script>

<template>
  <div class="content">
    <div class="page-header">
      <h1>Dealerships</h1>
      <span>{{ dealerships.length }} dealerships</span>
    </div>

    <div class="container">
      <RouterLink v-for="dealership in dealerships" :key="dealership.dealership_id" :to="{ path: '/browse', query: { dealership: dealership.name } }" class="row">
        <span class="name">{{ dealership.name }}</span>
        <span class="stats">Listings: {{ dealership.listings }} | Sold: {{ dealership.sold }} | Salespeople: {{ dealership.salespeople }} | Building Location: {{ dealership.location || 'Unknown' }}</span>
      </RouterLink>
    </div>
  </div>
</template>

<style scoped>
.content {
  display: flex;
  flex-direction: column;
  height: 100%;
  width: 100%;
  min-width: 0;
}

.page-header {
  padding: 0.5rem 2rem 1rem;
  background: var(--gray);
  color: var(--beige);
}

.page-header h1 {
  margin: 0;
}

.container {
  flex: 1;
  min-height: 0;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 1rem;
  padding: 1.5rem 0 2rem;
  background: url('/images/background.jpg') center / cover;
}

.row {
  display: flex;
  align-items: center;
  flex-shrink: 0;
  height: 8rem;
  background: var(--gray);
  text-decoration: none;
}

.row:hover {
  background: color-mix(in oklab, var(--gray), white 10%);
}

.name {
  display: flex;
  align-items: center;
  height: 5rem;
  padding: 0 3rem 0 2rem;
  background: var(--accent-gradient);
  color: var(--gray);
  font-size: 1.5rem;
  font-weight: bold;
  clip-path: polygon(0 0, calc(100% - 2rem) 0, 100% 100%, 0 100%);
}

.stats {
  padding: 0 2rem;
  color: var(--beige);
  font-size: 1.25rem;
}
</style>
