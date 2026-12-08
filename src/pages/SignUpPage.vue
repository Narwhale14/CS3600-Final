<script setup lang="ts">
import { computed, reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { getSession, api, checkName, checkEmail, checkPassword, checkConfirmPassword } from '../auth.ts';
import { getDealerships, type Dealership } from '../cars.ts';

const route = useRoute();
const router = useRouter();

const salesperson = computed(() => route.query.as === 'salesperson');

const firstName = ref('');
const lastName = ref('');
const email = ref('');
const password = ref('');
const confirmPassword = ref('');
const dealership = ref('');
const dealerships = ref<Dealership[]>([]);
getDealerships().then(result => dealerships.value = result).catch(console.error);
const errors = reactive({ firstName: '', lastName: '', email: '', password: '', confirmPassword: '', dealership: '' });

async function submit() {
  errors.firstName = checkName(firstName.value, 'First name');
  errors.lastName = checkName(lastName.value, 'Last name');
  errors.email = checkEmail(email.value);
  errors.password = checkPassword(password.value);
  errors.confirmPassword = checkConfirmPassword(password.value, confirmPassword.value);
  errors.dealership = salesperson.value && dealership.value.trim() === '' ? 'Dealership is required' : '';
  if(Object.values(errors).some(error => error)) return;

  const data = await api('signup', { firstName: firstName.value.trim(), lastName: lastName.value.trim(), email: email.value.trim(), password: password.value, dealership: salesperson.value ? dealership.value.trim() : undefined });
  errors.email = data.error ?? '';
  if(data.error) return;

  await getSession();
  router.push('/browse');
}
</script>

<template>
  <div class="page">
    <form class="form" novalidate @submit.prevent="submit">
      <h1 class="title-text">Sign up</h1>

      <div class="fields">
        <div class="field-row">
          <div class="field">
            <input class="form-input" :class="{ invalid: errors.firstName }" v-model="firstName" placeholder="First Name" autocomplete="given-name"/>
            <p v-if="errors.firstName" class="error">{{ errors.firstName }}</p>
          </div>

          <div class="field">
            <input class="form-input" :class="{ invalid: errors.lastName }" v-model="lastName" placeholder="Last Name" autocomplete="family-name"/>
            <p v-if="errors.lastName" class="error">{{ errors.lastName }}</p>
          </div>
        </div>

        <div v-if="salesperson" class="field">
          <input class="form-input" :class="{ invalid: errors.dealership }" v-model="dealership" list="dealerships" placeholder="Dealership" autocomplete="off"/>
          <datalist id="dealerships">
            <option v-for="option in dealerships" :key="option.dealership_id" :value="option.name"></option>
          </datalist>
          <p v-if="errors.dealership" class="error">{{ errors.dealership }}</p>
        </div>

        <div class="field">
          <input class="form-input" :class="{ invalid: errors.email }" v-model="email" type="email" placeholder="Email" autocomplete="email"/>
          <p v-if="errors.email" class="error">{{ errors.email }}</p>
        </div>

        <div class="field-row">
          <div class="field">
            <input class="form-input" :class="{ invalid: errors.password }" v-model="password" type="password" placeholder="Password" autocomplete="new-password"/>
            <p v-if="errors.password" class="error">{{ errors.password }}</p>
          </div>

          <div class="field">
            <input class="form-input" :class="{ invalid: errors.confirmPassword }" v-model="confirmPassword" type="password" placeholder="Confirm Password" autocomplete="new-password"/>
            <p v-if="errors.confirmPassword" class="error">{{ errors.confirmPassword }}</p>
          </div>
        </div>
      </div>

      <button class="submit-button">Sign Up</button>
      <p class="switch-text">
        Already have an account? <RouterLink to="/login">Log In</RouterLink><br/>
        <template v-if="salesperson">Buying cars? <RouterLink to="/signup">Customer Sign Up</RouterLink></template>
        <template v-else>Selling cars? <RouterLink to="/signup?as=salesperson">Salesperson Sign Up</RouterLink></template>
      </p>
    </form>
  </div>
</template>

<style scoped src="./form.css"></style>
