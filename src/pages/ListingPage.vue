<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { getCar, getSavedCars, saveCar, unsaveCar, getPurchasedCars, buyCar, returnCar, type Cars } from '../cars';
import { loggedIn, salesperson, userID } from '../auth';
import { formatNumber } from '../utils';

const route = useRoute();
const router = useRouter();
const listing = ref<Cars | null>(null);
const saved = ref(false);
const saving = ref(false);
const saveError = ref('');
const bought = ref(false);
const buying = ref(false);
const buyError = ref('');
const ownListing = computed(() => listing.value?.salesperson_id === userID.value);

watch([() => route.params.id, loggedIn], async ([vin, isLoggedIn], _, onCleanup) => {
    let cancelled = false;
    onCleanup(() => { cancelled = true; });

    listing.value = null;
    saved.value = false;
    bought.value = false;
    saveError.value = '';
    buyError.value = '';

    try {
        const car = await getCar(String(vin));
        const savedCars = isLoggedIn ? await getSavedCars() : [];
        const purchasedCars = isLoggedIn && !salesperson.value ? await getPurchasedCars() : [];

        if (!cancelled) {
            listing.value = car;
            saved.value = savedCars.some(car => car.vin === String(vin));
            bought.value = purchasedCars.some(car => car.vin === String(vin));
        }
    } catch (err) {
        if (!cancelled) {
            console.error(err);
            saveError.value = 'Failed to load listing or saved status.';
        }
    }
}, { immediate: true });

async function toggleSaved() {
    if (!listing.value || saving.value) return;

    if (!loggedIn.value) {
        saveError.value = 'Please log in to save vehicles.';
        return;
    }

    const vin = listing.value.vin;
    const wasSaved = saved.value;

    saving.value = true;
    saveError.value = '';

    try {
        if (wasSaved) {
            await unsaveCar(vin);
        } else {
            await saveCar(vin);
        }

        if (listing.value?.vin === vin) {
            saved.value = !wasSaved;
        }
    } catch (err) {
        console.error(err);
        saveError.value = 'Failed to update saved vehicle.';
    } finally {
        saving.value = false;
    }
}

async function toggleBought() {
    if(!listing.value || buying.value) return;

    if(!loggedIn.value) {
        buyError.value = 'Please log in to buy vehicles.';
        return;
    }

    const vin = listing.value.vin;
    const wasBought = bought.value;

    buying.value = true;
    buyError.value = '';

    try {
        if(wasBought) {
            await returnCar(vin);
        } else {
            await buyCar(vin);
        }

        if(listing.value?.vin === vin) {
            bought.value = !wasBought;
        }
    } catch(err) {
        console.error(err);
        buyError.value = 'Failed to update purchase.';
    } finally {
        buying.value = false;
    }
}

const listedDate = computed(() => {
  if(!listing.value) return '';
  return new Date(listing.value.created_at.replace(' ', 'T')).toLocaleDateString('en-US', { month: '2-digit', day: '2-digit', year: '2-digit' });
});

const listedMiles = computed(() => {
  if(!listing.value) return 0;
  return new Intl.NumberFormat('en-US').format(listing.value.mileage);
});

function close() {
  if(router.options.history.state.back) router.back();
  else router.push('/browse');
}
</script>

<template>
  <div v-if="listing" class="listing">
    <div class="image-panel">
      <img class="backdrop" :src="listing.image_url ?? undefined"/>
      <img class="photo" :src="listing.image_url ?? undefined" :alt="listing.title"/>

      <button class="close-button" aria-label="Close" @click="close">
        <span class="mdi mdi-close"></span>
      </button>
    </div>

    <div class="details-panel">
      <div class="summary">
        <h2 style="margin-bottom: 0;">{{ listing.title }}</h2>
        <h3 style="margin-top: 0;">${{ formatNumber(Number(listing.listing_price)) }}</h3>
        <div class="list-age-location">Listed {{ listedDate }} in {{ listing.city }}, {{ listing.state }}</div>
      </div>

      <div class="actions">
        <button v-if="salesperson" class="buy-button" :class="{ bought: ownListing }" :disabled="!ownListing">Take Down Listing</button>
        <button v-else class="buy-button" :class="{ bought }" @click="toggleBought">{{ bought ? 'Return' : 'Buy Now' }}</button>
        <button class="save-button mdi" :class="saved ? 'mdi-bookmark' : 'mdi-bookmark-outline'" title="Save" @click="toggleSaved"></button>
      </div>

      <hr/>
      <h3>About this vehicle</h3>
      <div class="details-container">
        <div class="details-cell">
          <span class="mdi mdi-factory details-icon"></span>
          <span>Make: {{ listing.make }}</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-car-info details-icon"></span>
          <span>Model: {{ listing.model }}</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-calendar details-icon"></span>
          <span>Year: {{ listing.year }}</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-car-side details-icon"></span>
          <span>Body type: {{ listing.body_type }}</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-palette details-icon"></span>
          <span>Exterior color: {{ listing.exterior_color }}</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-palette details-icon"></span>
          <span>Interior color: {{ listing.interior_color }}</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-speedometer details-icon"></span>
          <span>Driven {{ listedMiles }} miles</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-car-shift-pattern details-icon"></span>
          <span>{{ listing.transmission }} transmission</span>
        </div>
        <div class=details-cell>
          <span class="mdi mdi-car-traction-control details-icon"></span>
          <span>{{ listing.drivetrain }} drivetrain</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-gas-station details-icon"></span>
          <span>Fuel type: {{ listing.fuel_type }}</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-file-certificate details-icon"></span>
          <span>{{ listing.papers }} title</span>
        </div>
        <div class="details-cell">
          <span class="mdi mdi-account-multiple details-icon"></span>
          <span>{{ listing.owners }} owner(s)</span>
        </div>
      </div>

      <div v-if="listing.description">
        <hr/>
        <h3>Seller's description</h3>
        <p>{{ listing.description }}</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.listing {
  display: flex;
  height: 100%;
}

.close-button {
  position: absolute;
  top: 1rem;
  left: 1rem;
  z-index: 1;

  display: flex;
  align-items: center;
  justify-content: center;
  width: 2.5rem;
  padding: 0;
  border-radius: 50%;

  background-color: rgba(0, 0, 0, 0.5);
  color: white;
  font-size: 1.5rem;
  cursor: pointer;
}

.close-button:hover {
  background-color: rgba(0, 0, 0, 0.3);
}

.actions {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-top: 1rem;
}

.save-button {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 2.5rem;
  height: 2.5rem;
  border-radius: 50%;
  background-color: var(--gray);
  color: var(--beige);
  font-size: 1.5rem;
  cursor: pointer;
}

.save-button:hover {
  background-color: color-mix(in oklab, var(--gray), white 10%);
}

.save-button.mdi-bookmark::before {
  background: var(--accent-gradient);
  background-clip: text;
  color: transparent;
}

.buy-button {
  flex: 1;
  height: 2.5rem;
  background: var(--accent-gradient);
  color: var(--gray);
  font-weight: bold;
  cursor: pointer;
  clip-path: polygon(0 0, calc(100% - 1rem) 0, 100% 100%, 1rem 100%);
}

.buy-button:hover {
  filter: brightness(1.1);
}

.buy-button.bought {
  border: 2px solid var(--accent-red);
  border-radius: 2px;
  background: var(--gray);
  color: var(--accent-red);
  clip-path: none;
}

.buy-button.bought:hover {
  background-color: var(--accent-red);
  color: var(--gray);
  filter: none;
}

.buy-button:disabled {
  background: color-mix(in oklab, var(--beige), var(--gray) 50%);
  color: var(--gray);
  filter: none;
  cursor: not-allowed;
}

.list-age-location {
  font-size: 1rem;
  opacity: 0.5;
}

.details-container {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
}

.details-cell {
  display: flex;
  flex-direction: row;
  justify-content: left;
  align-items: center;
  padding: 0.5rem;
  min-height: 2rem;
  gap: 1rem;
}

.details-icon {
  font-size: 1.5rem;
}

.image-panel {
  flex: 2;
  min-width: 0;
  position: relative;
  overflow: hidden;
  background-color: black;
}

.details-panel {
  flex: 1;
  min-width: 0;
  overflow-y: auto;
  padding: 1rem;
  background-color: var(--canvas-dark);
}

.backdrop {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: blur(0.5rem) brightness(0.5);
  transform: scale(1.25);
}

.photo {
  position: relative;
  display: block;
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.description {
  white-space: pre-line;
}
</style>