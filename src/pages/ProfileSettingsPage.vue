<script setup lang="ts">
import { reactive, ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { getSession, salesperson, api, checkName, checkEmail, checkPassword, checkConfirmPassword } from '../auth.ts';
import { getDealerships, type Dealership } from '../cars.ts';

const router = useRouter();

let saved = { firstName: '', lastName: '', email: '', dealership: '' };

const editing = ref(false);
const firstName = ref('');
const lastName = ref('');
const email = ref('');
const dealership = ref('');
const dealerships = ref<Dealership[]>([]);
getDealerships().then(result => dealerships.value = result).catch(console.error);
const currentPassword = ref('');
const password = ref('');
const confirmPassword = ref('');
const error = ref('');

const noErrors = () => ({ firstName: '', lastName: '', email: '', dealership: '', currentPassword: '', password: '', confirmPassword: '' });
const errors = reactive(noErrors());

async function getUser() {
  const data = await api('getUser');
  error.value = data.error ?? '';
  if(data.error) return;

  saved = { ...data, dealership: data.dealership ?? '' };
  stop();
}

function stop() {
  firstName.value = saved.firstName;
  lastName.value = saved.lastName;
  email.value = saved.email;
  dealership.value = saved.dealership;
  currentPassword.value = '';
  password.value = '';
  confirmPassword.value = '';

  Object.assign(errors, noErrors());
  error.value = '';
  editing.value = false;
}

async function save() {
  errors.firstName = checkName(firstName.value, 'First name');
  errors.lastName = checkName(lastName.value, 'Last name');
  errors.email = checkEmail(email.value);
  errors.dealership = salesperson.value && dealership.value.trim() === '' ? 'Dealership is required' : '';
  errors.currentPassword = password.value && !currentPassword.value ? 'Current password is required' : '';
  errors.password = password.value ? checkPassword(password.value) : '';
  errors.confirmPassword = password.value ? checkConfirmPassword(password.value, confirmPassword.value) : '';
  if(Object.values(errors).some(error => error)) return;

  const user = { firstName: firstName.value.trim(), lastName: lastName.value.trim(), email: email.value.trim(), dealership: dealership.value.trim() };
  const data = await api('editUser', { ...user, currentPassword: currentPassword.value, newPassword: password.value });
  error.value = data.error ?? '';
  if(data.error) return;

  saved = user;
  stop();
  await getSession();
}

async function logout() {
  const data = await api('logout');
  error.value = data.error ?? '';
  if(data.error) return;

  await getSession();
  router.push('/browse');
}

onMounted(getUser);
</script>

<template>
  <div class="page">
    <form class="form" novalidate @submit.prevent="save">
      <h1 class="title-text">Profile</h1>

      <p v-if="error" class="error">{{ error }}</p>

      <div class="fields">
        <div class="field-row">
          <div class="field">
            <input class="form-input" :class="{ invalid: errors.firstName }" v-model="firstName" :disabled="!editing" placeholder="First Name" autocomplete="given-name"/>
            <p v-if="errors.firstName" class="error">{{ errors.firstName }}</p>
          </div>

          <div class="field">
            <input class="form-input" :class="{ invalid: errors.lastName }" v-model="lastName" :disabled="!editing" placeholder="Last Name" autocomplete="family-name"/>
            <p v-if="errors.lastName" class="error">{{ errors.lastName }}</p>
          </div>
        </div>

        <div v-if="salesperson" class="field">
          <input class="form-input" :class="{ invalid: errors.dealership }" v-model="dealership" :disabled="!editing" list="dealerships" placeholder="Dealership" autocomplete="off"/>
          <datalist id="dealerships">
            <option v-for="option in dealerships" :key="option.dealership_id" :value="option.name"></option>
          </datalist>
          <p v-if="errors.dealership" class="error">{{ errors.dealership }}</p>
        </div>

        <div class="field">
          <input class="form-input" :class="{ invalid: errors.email }" v-model="email" :disabled="!editing" type="email" placeholder="Email" autocomplete="email"/>
          <p v-if="errors.email" class="error">{{ errors.email }}</p>
        </div>

        <div v-if="editing" class="field">
          <input class="form-input" :class="{ invalid: errors.currentPassword }" v-model="currentPassword" type="password" placeholder="Current Password" autocomplete="current-password"/>
          <p v-if="errors.currentPassword" class="error">{{ errors.currentPassword }}</p>
        </div>

        <div class="field-row">
          <div class="field">
            <input class="form-input" :class="{ invalid: errors.password }" v-model="password" :disabled="!editing" type="password" :placeholder="editing ? 'New Password (Optional)' : '********'" autocomplete="new-password"/>
            <p v-if="errors.password" class="error">{{ errors.password }}</p>
          </div>

          <div v-if="editing" class="field">
            <input class="form-input" :class="{ invalid: errors.confirmPassword }" v-model="confirmPassword" type="password" placeholder="Confirm Password" autocomplete="new-password"/>
            <p v-if="errors.confirmPassword" class="error">{{ errors.confirmPassword }}</p>
          </div>
        </div>
      </div>

      <div v-if="editing" class="actions">
        <button type="button" class="submit-button" @click="stop">Cancel</button>
        <button class="submit-button">Save</button>
      </div>
      <button v-else type="button" class="submit-button" @click="editing = true">Edit</button>

      <button type="button" class="logout-button" @click="logout">Log Out</button>
    </form>
  </div>
</template>

<style scoped>
.actions {
  display: flex;
  width: 20rem;
  max-width: 100%;
}

.actions .submit-button {
  flex: 1;
}

.form-input:disabled {
  border-color: color-mix(in oklab, var(--beige), var(--gray) 50%);
}

.logout-button {
  width: 20rem;
  max-width: 100%;
  height: 2.5rem;
  border: 2px solid var(--accent-red);
  border-radius: 2px;
  background: none;
  color: var(--accent-red);
  font-weight: bold;
  cursor: pointer;
}

.logout-button:hover {
  background-color: var(--accent-red);
  color: var(--gray);
}
</style>

<style scoped src="./form.css"></style>
