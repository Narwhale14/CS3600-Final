<script setup lang="ts">
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { loggedIn, api, checkName, checkEmail, checkPassword, checkConfirmPassword } from '../auth.ts';

const router = useRouter();

const firstName = ref('');
const lastName = ref('');
const email = ref('');
const password = ref('');
const confirmPassword = ref('');
const errors = reactive({ firstName: '', lastName: '', email: '', password: '', confirmPassword: '' });

async function submit() {
  errors.firstName = checkName(firstName.value, 'First name');
  errors.lastName = checkName(lastName.value, 'Last name');
  errors.email = checkEmail(email.value);
  errors.password = checkPassword(password.value);
  errors.confirmPassword = checkConfirmPassword(password.value, confirmPassword.value);
  if(Object.values(errors).some(error => error)) return;

  const data = await api('signup', { firstName: firstName.value.trim(), lastName: lastName.value.trim(), email: email.value.trim(), password: password.value });
  errors.email = data.error ?? '';
  if(data.error) return;

  loggedIn.value = true;
  router.push('/browse');
}
</script>

<template>
  <div class="page">
    <form class="form" novalidate @submit.prevent="submit">
      <h1 class="title-text">Sign up</h1>

      <div class="fields">
        <div class="field">
          <input class="form-input" :class="{ invalid: errors.firstName }" v-model="firstName" placeholder="First Name" autocomplete="given-name"/>
          <p v-if="errors.firstName" class="error">{{ errors.firstName }}</p>
        </div>

        <div class="field">
          <input class="form-input" :class="{ invalid: errors.lastName }" v-model="lastName" placeholder="Last Name" autocomplete="family-name"/>
          <p v-if="errors.lastName" class="error">{{ errors.lastName }}</p>
        </div>

        <div class="field">
          <input class="form-input" :class="{ invalid: errors.email }" v-model="email" type="email" placeholder="Email" autocomplete="email"/>
          <p v-if="errors.email" class="error">{{ errors.email }}</p>
        </div>

        <div class="field">
          <input class="form-input" :class="{ invalid: errors.password }" v-model="password" type="password" placeholder="Password" autocomplete="new-password"/>
          <p v-if="errors.password" class="error">{{ errors.password }}</p>
        </div>

        <div class="field">
          <input class="form-input" :class="{ invalid: errors.confirmPassword }" v-model="confirmPassword" type="password" placeholder="Confirm Password" autocomplete="new-password"/>
          <p v-if="errors.confirmPassword" class="error">{{ errors.confirmPassword }}</p>
        </div>
      </div>

      <button class="submit-button">Sign Up</button>
      <p class="switch-text">Already have an account? <RouterLink to="/login">Log In</RouterLink></p>
    </form>
  </div>
</template>

<style scoped src="./form.css"></style>
