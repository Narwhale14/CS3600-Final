<script setup lang="ts">

import { ref, watch } from 'vue';
import Card from '../Card.vue';
import { getListedCars, type Cars } from '../cars';
import { loggedIn } from '../auth';

const listings = ref<Cars[]>([]);
const loading = ref(false);
const error = ref('');

watch(loggedIn, async (isLoggedIn, _, onCleanup) => {
    let cancelled = false;
    onCleanup(() => { cancelled = true; });

    listings.value = [];
    error.value = '';
    loading.value = false;

    if(!isLoggedIn) return;

    loading.value = true;

    try {
        const cars = await getListedCars();

        if(!cancelled) {
            listings.value = cars;
        }
    } catch(err) {
        if(!cancelled) {
            console.error(err);
            error.value = 'Failed to load listed vehicles.';
        }
    } finally {
        if(!cancelled) {
            loading.value = false;
        }
    }
}, { immediate: true });

</script>

<template>
    <div class="content">

        <div class="page-header">
            <div>
                <h1>Listed Vehicles</h1>
                <span>{{ listings.length }} listed vehicles</span>
            </div>
            <RouterLink to="/listing-form" class="create-button">+ Create Listing</RouterLink>
        </div>

        <div class="container">

            <p v-if="!loggedIn">
                Please log in to view your listed vehicles.
            </p>

            <p v-else-if="loading">
                Loading listed vehicles...
            </p>

            <p v-else-if="error">
                {{ error }}
            </p>

            <p v-else-if="listings.length === 0">
                You haven't listed any vehicles yet.
            </p>

            <template v-else>
                <RouterLink
                    v-for="listing in listings"
                    :key="listing.vin"
                    :to="`/listing/${listing.vin}`"
                    class="link">

                    <Card
                        :title="listing.title"
                        :price="Number(listing.listing_price)"
                        :city="listing.city"
                        :state="listing.state"
                        :image="listing.image_url ?? undefined"
                        :tag="listing.status === 'Available' ? 'Listed' : listing.status">
                    </Card>

                </RouterLink>
            </template>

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
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 2rem 1rem;
    background: var(--gray);
    color: var(--beige);
}

.page-header h1 {
    margin: 0;
}

.create-button {
    display: flex;
    align-items: center;
    height: 2.5rem;
    padding: 0 2rem;
    background: var(--accent-gradient);
    color: var(--gray);
    font-weight: bold;
    text-decoration: none;
    clip-path: polygon(0 0, calc(100% - 1rem) 0, 100% 100%, 1rem 100%);
}

.create-button:hover {
    filter: brightness(1.1);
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

.link {
    color: inherit;
    text-decoration: none;
}

</style>
