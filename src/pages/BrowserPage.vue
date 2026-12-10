<script setup lang="ts">
import Card from '../Card.vue';
import BrowserFilters from '../BrowserFilters.vue';
import { ref, watch, computed } from 'vue';
import { useRoute } from 'vue-router';
import { getCars, type Cars, type CarFilters, type CarRelaxation } from '../cars.ts';
import { formatNumber } from '../utils.ts';

const route = useRoute();
const listings = ref<Cars[]>([]);
const filters = ref<CarFilters>({ dealership: route.query.dealership as string | undefined });
const relaxation = ref<CarRelaxation | null>(null);

const relaxationLabels = computed(() => {
  const labels: string[] = [];

  if (relaxation.value?.bodyType) {
    labels.push('body types');
  }

  if (relaxation.value?.drivetrain) {
    labels.push('drivetrains');
  }

  if (relaxation.value?.numeric?.includes('price')) {
    labels.push('prices');
  }

  if (relaxation.value?.numeric?.includes('mileage')) {
    labels.push('mileage');
  }

  if (relaxation.value?.numeric?.includes('year')) {
    labels.push('model years');
  }

  if (labels.length <= 1) {
    return labels.join('');
  }

  if (labels.length === 2) {
    return labels.join(' and ');
  }

  return labels.slice(0, -1).join(', ') + ', and ' + labels[labels.length - 1];
});

const loading = ref(false);
const error = ref('');

const refreshKey = ref(0);

watch(
  [() => route.path, () => route.query.dealership],
  ([path, dealership], [previousPath]) => {
    if (path !== '/browse') return;

    if (typeof dealership === 'string' &&
        (previousPath === '/dealerships' || previousPath === '/browse')) {
      filters.value.dealership = dealership;
    }

    refreshKey.value++;
  }
);

watch([filters, refreshKey], ([currentFilters], _, onCleanup) => {
    const controller = new AbortController();
    const selectedFilters = { ...currentFilters };

    loading.value = true;
    error.value = '';

    const timeout = setTimeout(async () => {
      try {
        const result = await getCars(
          selectedFilters,
          controller.signal
        );

        if (!controller.signal.aborted) {
          listings.value = result.cars;
          relaxation.value = result.relaxation;
          loading.value = false;
        }
      } catch (err) {
        if (!controller.signal.aborted) {
          console.error(err);
          error.value = 'Failed to load vehicle listings.';
          relaxation.value = null;
          loading.value = false;
        }
      }
    }, 250);

    onCleanup(() => {
      clearTimeout(timeout);
      controller.abort();
    });
  },
  {
    deep: true,
    immediate: true
  }
);
</script>

<template>
  <div class="content">
    <div class="search-bar">
      <label class="search">
        <span class="pi pi-search"></span>
        <input v-model="filters.search" type="search" placeholder="Search by make, model, title, etc.">
      </label>
    </div>

    <div v-if="!loading && !error && relaxationLabels" class="relaxation-notice">
      Results: Showcasing similar {{ relaxationLabels }} outside of your requested filters.
    </div>

    <div class="container">
      <p v-if="loading">Loading vehicles...</p>
      <p v-else-if="error">{{ error }}</p>
      <p v-else-if="listings.length === 0">
        No vehicles match your selected filters.
      </p>

      <template v-else>
        <RouterLink v-for="listing in loading || error ? [] : listings" :key="listing.vin" :to="`/listing/${listing.vin}`" class="link">
          <Card :title="listing.title" :price="Number(listing.listing_price)" :city="listing.city" :state="listing.state" :image="listing.image_url ?? undefined" :tag="listing.match_score === null ? undefined : `Match: ${formatNumber(Number(listing.match_score))}`"></Card>
        </RouterLink>
      </template>
    </div>
  </div>

  <BrowserFilters v-model="filters"></BrowserFilters>
</template>

<style scoped>
.content {
  display: flex;
  flex-direction: column;
  height: 100%;
  margin-left: var(--logo-width);
}

.container {
  flex: 1;
  min-height: 0;
  overflow-y: auto;
  padding: 1.5rem 2rem 2rem;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(18rem, 1fr));
  align-content: start;
  gap: 1.5rem 0.75rem;
  background: url('/images/background.jpg') center / cover;
}

.search-bar {
  padding: 0rem 1rem 1rem 1rem;
  background: var(--gray);
}

.search {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 0.75rem;
  color: var(--beige);
  border: 2px solid var(--beige);
  border-radius: 2px;
}

.search input {
  flex: 1;
  min-width: 0;
  background: none;
  color: inherit;
}

.link {
  color: inherit;
  text-decoration: none;
}

.relaxation-notice {
  color: #c46a00;
  font-size: 0.9rem;
  font-weight: 600;
  margin: 1rem 2rem;
}
</style>
