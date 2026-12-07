<script setup lang="ts">
import { computed, reactive, ref, onMounted } from 'vue';
import { api } from '../auth.ts';
import { BODY_TYPES, PAPERS, FUEL_TYPES, TRANSMISSIONS, DRIVETRAINS, type Preferences } from '../cars.ts';

function noPreferences(): Preferences {
  return {
    minPrice: '', maxPrice: '', minYear: '', maxYear: '',
    make: '', model: '', bodyType: '', fuelType: '', transmission: '', drivetrain: '',
    exteriorColor: '', interiorColor: '', maxMileage: '', maxOwners: '', papers: '',
    city: '', state: ''
  };
}

const currentYear = new Date().getFullYear();

const preferences = reactive(noPreferences());

const saved = ref(noPreferences());
const changed = computed(() => JSON.stringify(preferences) !== JSON.stringify(saved.value));
const unsaved = (key: keyof Preferences) => preferences[key] !== saved.value[key];

const error = ref('');
const noErrors = () => ({ price: '', year: '' });
const errors = reactive(noErrors());

async function getPreferences() {
  const data = await api('getPreferences');
  error.value = data.error ?? '';
  if(data.error) return;

  Object.assign(preferences, data);
  saved.value = { ...preferences };
}

function digitsOnly(event: KeyboardEvent) {
  if(['-', '+', 'e', 'E', '.'].includes(event.key)) {
    event.preventDefault();
  }
}

function checkRange(low: number | '', high: number | '', label: string) {
  if(low !== '' && high !== '' && low > high) return `Min ${label} can't be more than max ${label}`;
  return '';
}

async function save() {
  errors.price = checkRange(preferences.minPrice, preferences.maxPrice, 'price');
  errors.year = checkRange(preferences.minYear, preferences.maxYear, 'year');
  if(Object.values(errors).some(error => error)) return;

  const data = await api('savePreferences', preferences);
  error.value = data.error ?? '';
  if(data.error) return;

  saved.value = { ...preferences };
}

function clear() {
  Object.assign(preferences, noPreferences());
  Object.assign(errors, noErrors());
}

onMounted(getPreferences);
</script>

<template>
  <div class="page">
    <form class="form" novalidate @submit.prevent="save">
      <h1 class="title-text">Preferences</h1>

      <p v-if="error" class="error">{{ error }}</p>

      <div class="preferences">
        <div class="preference">
          <span class="preference-label"><span class="mdi mdi-cash"></span>Price</span>
          <div class="pair">
            <input class="form-input" :class="{ invalid: errors.price, unsaved: unsaved('minPrice') }" v-model="preferences.minPrice" type="number" min="0" placeholder="Min" aria-label="Minimum price" @keydown="digitsOnly"/>
            <span>to</span>
            <input class="form-input" :class="{ invalid: errors.price, unsaved: unsaved('maxPrice') }" v-model="preferences.maxPrice" type="number" min="0" placeholder="Max" aria-label="Maximum price" @keydown="digitsOnly"/>
          </div>
          <p v-if="errors.price" class="error">{{ errors.price }}</p>
        </div>

        <div class="preference">
          <span class="preference-label"><span class="mdi mdi-calendar"></span>Year</span>
          <div class="pair">
            <input class="form-input" :class="{ invalid: errors.year, unsaved: unsaved('minYear') }" v-model="preferences.minYear" type="number" min="1960" :max="currentYear" placeholder="Min" aria-label="Minimum year" @keydown="digitsOnly"/>
            <span>to</span>
            <input class="form-input" :class="{ invalid: errors.year, unsaved: unsaved('maxYear') }" v-model="preferences.maxYear" type="number" min="1960" :max="currentYear" placeholder="Max" aria-label="Maximum year" @keydown="digitsOnly"/>
          </div>
          <p v-if="errors.year" class="error">{{ errors.year }}</p>
        </div>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-factory"></span>Make</span>
          <input class="form-input" :class="{ unsaved: unsaved('make') }" v-model="preferences.make" placeholder="Any"/>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-car-info"></span>Model</span>
          <input class="form-input" :class="{ unsaved: unsaved('model') }" v-model="preferences.model" placeholder="Any"/>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-car-side"></span>Body type</span>
          <select class="form-input" :class="{ unsaved: unsaved('bodyType') }" v-model="preferences.bodyType">
            <option value="">Any</option>
            <option v-for="option in BODY_TYPES" :key="option" :value="option">{{ option }}</option>
          </select>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-gas-station"></span>Fuel type</span>
          <select class="form-input" :class="{ unsaved: unsaved('fuelType') }" v-model="preferences.fuelType">
            <option value="">Any</option>
            <option v-for="option in FUEL_TYPES" :key="option" :value="option">{{ option }}</option>
          </select>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-car-shift-pattern"></span>Transmission</span>
          <select class="form-input" :class="{ unsaved: unsaved('transmission') }" v-model="preferences.transmission">
            <option value="">Any</option>
            <option v-for="option in TRANSMISSIONS" :key="option" :value="option">{{ option }}</option>
          </select>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-car-traction-control"></span>Drivetrain</span>
          <select class="form-input" :class="{ unsaved: unsaved('drivetrain') }" v-model="preferences.drivetrain">
            <option value="">Any</option>
            <option v-for="option in DRIVETRAINS" :key="option" :value="option">{{ option }}</option>
          </select>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-palette"></span>Exterior color</span>
          <input class="form-input" :class="{ unsaved: unsaved('exteriorColor') }" v-model="preferences.exteriorColor" placeholder="Any"/>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-palette"></span>Interior color</span>
          <input class="form-input" :class="{ unsaved: unsaved('interiorColor') }" v-model="preferences.interiorColor" placeholder="Any"/>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-speedometer"></span>Max mileage</span>
          <input class="form-input" :class="{ unsaved: unsaved('maxMileage') }" v-model="preferences.maxMileage" type="number" min="0" placeholder="Any" @keydown="digitsOnly"/>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-account-multiple"></span>Max owners</span>
          <input class="form-input" :class="{ unsaved: unsaved('maxOwners') }" v-model="preferences.maxOwners" type="number" min="0" placeholder="Any" @keydown="digitsOnly"/>
        </label>

        <label class="preference">
          <span class="preference-label"><span class="mdi mdi-file-certificate"></span>Title</span>
          <select class="form-input" :class="{ unsaved: unsaved('papers') }" v-model="preferences.papers">
            <option value="">Any</option>
            <option v-for="option in PAPERS" :key="option" :value="option">{{ option }}</option>
          </select>
        </label>

        <div class="preference">
          <span class="preference-label"><span class="mdi mdi-map-marker"></span>Location</span>
          <div class="pair">
            <input class="form-input" :class="{ unsaved: unsaved('city') }" v-model="preferences.city" placeholder="City" aria-label="City"/>
            <input class="form-input state-input" :class="{ unsaved: unsaved('state') }" v-model="preferences.state" maxlength="2" placeholder="ST" aria-label="State"/>
          </div>
        </div>
      </div>

      <div class="actions">
        <button type="button" class="clear-button" @click="clear">Clear</button>
        <button class="submit-button" :disabled="!changed">Save</button>
      </div>
    </form>
  </div>
</template>

<style scoped>
.preferences {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1.5rem 2.5rem;
  width: 44rem;
  max-width: 100%;
}

.preference {
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.preference-label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.preference-label .mdi {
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

.form-input.unsaved:not(.invalid) {
  border-image: var(--accent-gradient) 1;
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

.submit-button:disabled {
  opacity: 0.5;
  filter: none;
  cursor: default;
}

@media (max-width: 52rem) {
  .preferences {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>

<style scoped src="./form.css"></style>
