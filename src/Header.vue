<script setup lang="ts">
import { computed } from 'vue';
import { loggedIn, salesperson } from './auth.ts';

const navItems = computed(() => [
  { label: 'Dealerships', to: '/dealerships' },
  ...(loggedIn.value ? [
    { label: 'Preferences', to: '/preferences' },
    { label: 'Saved', to: '/saved' },
    salesperson.value ? { label: 'Listed', to: '/listed' } : { label: 'Purchases', to: '/purchases' }
  ] : [
    { label: 'Log In', to: '/login' },
    { label: 'Sign Up', to: '/signup' }
  ])
]);
</script>

<template>
  <div class="header">
    <RouterLink to="/browse" class="logo">
      <h1>WheelSteal</h1>
    </RouterLink>

    <nav class="header-nav">
      <RouterLink v-for="item in navItems" :key="item.to" :to="item.to" class="shard">
        {{ item.label }}
      </RouterLink>

      <RouterLink :to="loggedIn ? '/settings' : '/login'" class="profile-shard">
        <span class="profile-icon pi pi-user"></span>
      </RouterLink>
    </nav>
  </div>
</template>

<style scoped>
.header {
  display: flex;
  flex-shrink: 0;
  height: 5rem;
  padding-bottom: 0.5rem;
  border-bottom: 1rem solid var(--gray);
  overflow: hidden;
}

.logo {
  position: relative;
  z-index: 2;
  display: flex;
  align-items: center;
  margin: 0;
  padding: 0 3rem 0 1rem;
  background: var(--accent-gradient);
  width: var(--logo-width);
  color: var(--gray);
  font-weight: bold;
  text-decoration: none;
  clip-path: polygon(0 0, calc(100% - 2rem) 0, 100% 100%, 0 100%);
  box-sizing: border-box;
  flex-shrink: 0;
}

.logo h1 {
  margin: 0;
}

.header-nav {
  flex: 1;
  display: flex;
}

.shard {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-left: -1.5rem;
  background-color: var(--gray);
  padding: 0 2.5rem;
  color: var(--beige);
  text-decoration: none;
  clip-path: polygon(0 0, calc(100% - 2rem) 0, 100% 100%, 2rem 100%);
  font-size: 1.25rem;
}

.shard:hover, .profile-shard:hover {
  background: color-mix(in oklab, var(--gray), white 10%);
}

.profile-shard {
  position: relative;
  z-index: 2;
  display: flex;
  align-items: center;
  margin-left: -1.5rem;
  background: var(--gray);
  padding: 0 1rem 0 3rem;
  text-decoration: none;
  clip-path: polygon(0 0, 100% 0, 100% 100%, 2rem 100%);
}

.profile-icon {
  display: grid;
  place-items: center;
  width: 2.5rem;
  height: 2.5rem;
  border-radius: 50%;
  background: var(--accent-gradient);
  color: var(--gray);
  font-size: x-large;
}
</style>
