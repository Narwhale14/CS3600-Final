<script setup lang="ts">
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { loggedIn, api, checkEmail } from '../auth.ts';

const router = useRouter();

const email = ref('');
const password = ref('');
const errors = reactive({ email: '', password: '' });

async function submit() {
  errors.email = checkEmail(email.value);
  errors.password = password.value === '' ? 'Password is required' : '';
  if(errors.email || errors.password) return;

  const data = await api('login', { email: email.value.trim(), password: password.value });
  errors.password = data.error ?? '';
  if(data.error) return;

  loggedIn.value = true;
  router.push('/browse');
}
</script>

<template>
  <div class="page">
    <form class="form" novalidate @submit.prevent="submit">
      <h1 class="title-text">Log in</h1>

      <div class="fields">
        <div class="field">
          <input class="form-input" :class="{ invalid: errors.email }" v-model="email" type="email" placeholder="Email" autocomplete="email"/>
          <p v-if="errors.email" class="error">{{ errors.email }}</p>
        </div>

        <div class="field">
          <input class="form-input" :class="{ invalid: errors.password }" v-model="password" type="password" placeholder="Password" autocomplete="current-password"/>
          <p v-if="errors.password" class="error">{{ errors.password }}</p>
        </div>
      </div>

      <button class="submit-button">Log In</button>
      <p class="switch-text">Don't have an account? <RouterLink to="/signup">Sign Up</RouterLink></p>
    </form>
  </div>
</template>

<style scoped src="./form.css"></style>
