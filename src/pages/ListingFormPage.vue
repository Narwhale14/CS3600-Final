<script setup lang="ts">
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { BODY_TYPES, PAPERS, FUEL_TYPES, TRANSMISSIONS, DRIVETRAINS, createListing } from '../cars.ts';

const router = useRouter();

function noListing() {
  return {
    title: '', description: '', price: '', year: '', make: '', model: '', bodyType: '', fuelType: '', transmission: '', drivetrain: '',
    exteriorColor: '', interiorColor: '', mileage: '', owners: '', papers: '', city: '', state: ''
  };
}

const currentYear = new Date().getFullYear();

const listing = reactive(noListing());
const images = ref<File[]>([]);
const dragging = ref(false);
const error = ref('');

function digitsOnly(event: KeyboardEvent) {
  if(['-', '+', 'e', 'E', '.'].includes(event.key)) {
    event.preventDefault();
  }
}

function addImages(files?: FileList | null) {
  dragging.value = false;
  images.value.push(...Array.from(files ?? []).filter(file => file.type.startsWith('image/')));
}

async function create() {
  const missing = Object.entries(listing).some(([key, value]) => key !== 'description' && String(value).trim() === '');
  error.value = missing || images.value.length === 0 ? 'Please fill out every field and add at least one image' : '';
  if(error.value) return;

  const body = new FormData();
  Object.entries(listing).forEach(([key, value]) => body.append(key, String(value)));
  images.value.forEach(image => body.append('images[]', image));

  try {
    await createListing(body);
    router.push('/listed');
  } catch(err) {
    console.error(err);
    error.value = 'Failed to create listing.';
  }
}

function clear() {
  Object.assign(listing, noListing());
  images.value = [];
  error.value = '';
}
</script>

<template>
  <div class="content">
    <div class="page-header">
      <h1>Create Listing</h1>
    </div>

    <div class="container">
      <form class="form" novalidate @submit.prevent="create">
        <h1 class="title-text">Create Listing</h1>

        <p v-if="error" class="error">{{ error }}</p>

        <label class="drop-zone" :class="{ dragging }" @dragover.prevent="dragging = true" @dragleave="dragging = false" @drop.prevent="addImages($event.dataTransfer?.files)">
          <span class="mdi mdi-image-plus"></span>
          <span>{{ images.length ? `${images.length} image(s) selected` : 'Drop images here or click to browse' }}</span>
          <input type="file" accept="image/*" multiple hidden @change="addImages(($event.target as HTMLInputElement).files)"/>
        </label>

        <div class="details">
          <label class="detail wide">
            <span class="detail-label"><span class="mdi mdi-format-title"></span>Title</span>
            <input class="form-input" v-model="listing.title" maxlength="100"/>
          </label>

          <label class="detail wide">
            <span class="detail-label"><span class="mdi mdi-text"></span>Description</span>
            <textarea class="form-input description-input" v-model="listing.description" placeholder="Optional"></textarea>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-cash"></span>Price</span>
            <input class="form-input" v-model="listing.price" type="number" min="0" @keydown="digitsOnly"/>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-calendar"></span>Year</span>
            <input class="form-input" v-model="listing.year" type="number" min="1960" :max="currentYear" @keydown="digitsOnly"/>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-factory"></span>Make</span>
            <input class="form-input" v-model="listing.make"/>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-car-info"></span>Model</span>
            <input class="form-input" v-model="listing.model"/>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-car-side"></span>Body type</span>
            <select class="form-input" v-model="listing.bodyType">
              <option value="">Select</option>
              <option v-for="option in BODY_TYPES" :key="option" :value="option">{{ option }}</option>
            </select>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-gas-station"></span>Fuel type</span>
            <select class="form-input" v-model="listing.fuelType">
              <option value="">Select</option>
              <option v-for="option in FUEL_TYPES" :key="option" :value="option">{{ option }}</option>
            </select>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-car-shift-pattern"></span>Transmission</span>
            <select class="form-input" v-model="listing.transmission">
              <option value="">Select</option>
              <option v-for="option in TRANSMISSIONS" :key="option" :value="option">{{ option }}</option>
            </select>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-car-traction-control"></span>Drivetrain</span>
            <select class="form-input" v-model="listing.drivetrain">
              <option value="">Select</option>
              <option v-for="option in DRIVETRAINS" :key="option" :value="option">{{ option }}</option>
            </select>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-palette"></span>Exterior color</span>
            <input class="form-input" v-model="listing.exteriorColor"/>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-palette"></span>Interior color</span>
            <input class="form-input" v-model="listing.interiorColor"/>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-speedometer"></span>Mileage</span>
            <input class="form-input" v-model="listing.mileage" type="number" min="0" @keydown="digitsOnly"/>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-account-multiple"></span>Owners</span>
            <input class="form-input" v-model="listing.owners" type="number" min="0" @keydown="digitsOnly"/>
          </label>

          <label class="detail">
            <span class="detail-label"><span class="mdi mdi-file-certificate"></span>Title status</span>
            <select class="form-input" v-model="listing.papers">
              <option value="">Select</option>
              <option v-for="option in PAPERS" :key="option" :value="option">{{ option }}</option>
            </select>
          </label>

          <div class="detail">
            <span class="detail-label"><span class="mdi mdi-map-marker"></span>Location</span>
            <div class="pair">
              <input class="form-input" v-model="listing.city" placeholder="City" aria-label="City"/>
              <input class="form-input state-input" v-model="listing.state" maxlength="2" placeholder="ST" aria-label="State"/>
            </div>
          </div>
        </div>

        <div class="actions">
          <button type="button" class="clear-button" @click="clear">Clear</button>
          <button class="submit-button">Create</button>
        </div>
      </form>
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
  justify-content: center;
  align-items: safe center;
  padding: 1.5rem 2rem 2rem;
  background: url('/images/background.jpg') center / cover;
}

.drop-zone {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
  box-sizing: border-box;
  width: 44rem;
  max-width: 100%;
  padding: 2rem;
  border: 2px dashed var(--beige);
  border-radius: 2px;
  cursor: pointer;
}

.drop-zone > * {
  pointer-events: none;
}

.drop-zone.dragging {
  border-color: var(--accent-yellow);
}

.drop-zone .mdi {
  font-size: 3rem;
  line-height: 1;
}

.details {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1.5rem 2.5rem;
  width: 44rem;
  max-width: 100%;
}

.detail {
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.wide {
  grid-column: 1 / -1;
}

.description-input {
  height: 6rem;
  padding: 0.5rem;
  resize: vertical;
}

.detail-label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.detail-label .mdi {
  font-size: 1.5rem;
  line-height: 1;
}

.pair {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.pair .form-input {
  flex: 1;
  min-width: 0;
}

.pair .state-input {
  flex: 0 0 4rem;
  text-transform: uppercase;
}

.actions {
  display: flex;
  gap: 0.5rem;
  width: 20rem;
  max-width: 100%;
}

.actions .submit-button {
  flex: 1;
}

.clear-button {
  flex: 1;
  height: 2.5rem;
  border: 2px solid var(--accent-red);
  border-radius: 2px;
  background: var(--gray);
  color: var(--accent-red);
  font-weight: bold;
  cursor: pointer;
}

.clear-button:hover {
  background-color: var(--accent-red);
  color: var(--gray);
}

@media (max-width: 52rem) {
  .details {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>

<style scoped src="./form.css"></style>
