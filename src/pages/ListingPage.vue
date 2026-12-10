<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { getCar, getSavedCars, saveCar, unsaveCar, getPurchasedCars, buyCar, returnCar, setListingPublished, takeDownListing, type Cars } from '../cars';
import { loggedIn, salesperson, dealership } from '../auth';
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
const canPublish = computed(() => listing.value?.dealership === dealership.value && listing.value?.status !== 'Sold');
const canTakeDown = computed(() => salesperson.value && listing.value?.dealership === dealership.value && listing.value?.status === 'Unlisted');
const confirmingTakeDown = ref(false);
const images = computed(() => listing.value?.images ?? []);
const imageIndex = ref(0);

watch([() => route.params.id, loggedIn], async ([vin, isLoggedIn], _, onCleanup) => {
    let cancelled = false;
    onCleanup(() => { cancelled = true; });

    listing.value = null;
    imageIndex.value = 0;
    saved.value = false;
    bought.value = false;
    confirmingTakeDown.value = false;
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
            listing.value.status = wasBought ? 'Available' : 'Sold';
        }
    } catch(err) {
        console.error(err);
        buyError.value = 'Failed to update purchase.';
    } finally {
        buying.value = false;
    }
}

async function togglePublished() {
    if(!listing.value) return;

    const published = listing.value.status === 'Unlisted';

    try {
        await setListingPublished(listing.value.vin, published);
        listing.value.status = published ? 'Available' : 'Unlisted';
        confirmingTakeDown.value = false;
    } catch(err) {
        console.error(err);
    }
}

async function takeDown() {
    if(!listing.value) return;

    if(!confirmingTakeDown.value) {
        confirmingTakeDown.value = true;
        return;
    }

    try {
        await takeDownListing(listing.value.vin);
        router.replace('/listed');
    } catch(err) {
        console.error(err);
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
      <img class="backdrop" :src="images[imageIndex]"/>
      <img class="photo" :src="images[imageIndex]" :alt="listing.title"/>

      <button class="close-button" aria-label="Close" @click="close">
        <span class="mdi mdi-close"></span>
      </button>

      <template v-if="images.length > 1">
        <button class="gallery-button previous" aria-label="Previous image" @click="imageIndex = (imageIndex + images.length - 1) % images.length">
          <span class="mdi mdi-chevron-left"></span>
        </button>
        <button class="gallery-button next" aria-label="Next image" @click="imageIndex = (imageIndex + 1) % images.length">
          <span class="mdi mdi-chevron-right"></span>
        </button>
        <span class="gallery-count">{{ imageIndex + 1 }} / {{ images.length }}</span>
      </template>
    </div>

    <div class="details-panel">
      <div class="summary">
        <h2 style="margin-bottom: 0;">{{ listing.title }}</h2>
        <h3 style="margin-top: 0;">${{ formatNumber(Number(listing.listing_price)) }}</h3>
        <div class="list-age-location">Listed {{ listedDate }} by {{ listing.dealership }} in {{ listing.city }}, {{ listing.state }}</div>
      </div>

      <div class="actions">
        <button v-if="salesperson" class="buy-button" :class="{ bought: canPublish && listing.status === 'Available' }" :disabled="!canPublish" @click="togglePublished">{{ listing.status === 'Sold' ? 'Listing Bought' : listing.status === 'Unlisted' ? 'Publish Listing' : 'Unpublish Listing' }}</button>
        <button v-else class="buy-button" :class="{ bought }" :disabled="!loggedIn || (!bought && listing.status !== 'Available')" @click="toggleBought">{{ !loggedIn ? 'Log In to Purchase' : bought ? 'Return' : 'Buy Now' }}</button>
        <button class="save-button mdi" :class="saved ? 'mdi-bookmark' : 'mdi-bookmark-outline'" title="Save" :disabled="!loggedIn" @click="toggleSaved"></button>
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

      <button v-if="canTakeDown" class="take-down-button" :class="{ confirming: confirmingTakeDown }" @click="takeDown">{{ confirmingTakeDown ? 'Confirm' : 'Take Down' }}</button>
    </div>
  </div>
</template>

<style scoped>
.listing {
  display: flex;
  height: 100%;
}

.close-button, .gallery-button {
  position: absolute;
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

.close-button:hover, .gallery-button:hover {
  background-color: rgba(0, 0, 0, 0.3);
}

.close-button {
  top: 1rem;
  left: 1rem;
}

.gallery-button {
  top: 50%;
  transform: translateY(-50%);
}

.previous {
  left: 1rem;
}

.next {
  right: 1rem;
}

.gallery-count {
  position: absolute;
  bottom: 1rem;
  left: 50%;
  transform: translateX(-50%);
  padding: 0.25rem 0.75rem;
  border-radius: 1rem;
  background-color: rgba(0, 0, 0, 0.5);
  color: white;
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

.save-button:disabled {
  background-color: color-mix(in oklab, var(--beige), var(--gray) 50%);
  color: var(--gray);
  cursor: not-allowed;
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

.take-down-button {
  width: 100%;
  height: 2.5rem;
  margin-top: 1rem;
  border: 2px solid var(--accent-red);
  border-radius: 2px;
  background-color: var(--gray);
  color: var(--accent-red);
  font-weight: bold;
  cursor: pointer;
}

.take-down-button.confirming {
  background-color: var(--accent-red);
  color: var(--gray);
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