<script setup lang="ts">
import { computed, ref } from 'vue';
import { useRouter } from 'vue-router';
import { loggedIn } from './auth.ts';

const router = useRouter();

const menuOpen = ref(false);

const navItems = [
  { label: 'All', to: '/browse' },
  { label: 'Popular' },
  { label: 'Recent Sales' }
];
const profileItems = computed(() => loggedIn.value ? [
  { label: 'Profile Settings', to: '/settings' },
  { label: 'Preferences', to: '/preferences' },
  { label: 'Saved', to: '/saved' },
  { label: 'Purchases', to: '/purchases' }
] : [
  { label: 'Sign In', to: '/login' },
  { label: 'Sign Up', to: '/signup' }
]);
</script>

<template>
  <div class="header">
    <RouterLink to="/browse" class="logo">
      <h1>WheelSteal</h1>
    </RouterLink>

    <div class="header-nav" :class="{ 'menu-open': menuOpen }">
      <div class="shard-track">
        <button v-for="(item, i) in navItems" :key="item.label" class="shard nav-shard" :style="{ '--i': navItems.length - 1 - i }" @click="item.to && router.push(item.to)">
          {{ item.label }}
        </button>

        <div class="profile-menu">
          <button v-for="(item, i) in profileItems" :key="item.to" class="shard menu-shard" :style="{ '--i': profileItems.length - 1 - i }" @click="router.push(item.to)">
            {{ item.label }}
          </button>
        </div>
      </div>

      <div class="profile-shard" @click="menuOpen = !menuOpen">
        <button class="profile-button pi" :class="menuOpen ? 'pi-times' : 'pi-user'"></button>
      </div>
    </div>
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

.shard-track {
  flex: 1;
  display: flex;
  position: relative;
}

.shard {
  flex: 1;
  margin-left: -1.5rem;
  background-color: var(--gray);
  padding: 0 2.5rem;
  color: var(--beige);
  cursor: pointer;
  clip-path: polygon(0 0, calc(100% - 2rem) 0, 100% 100%, 2rem 100%);
  font-size: 1.25rem;
}

.shard:hover, .profile-shard:hover {
  background: color-mix(in oklab, var(--gray), white 10%);
}

.nav-shard, .menu-shard {
  transition-property: transform, opacity, visibility;
  transition-duration: 450ms;
  transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
}

.nav-shard {
  transition-delay: calc(var(--i) * 50ms);
}

.menu-open .nav-shard {
  transform: translateX(-40%);
  opacity: 0;
  visibility: hidden;
}

.profile-menu {
  position: absolute;
  inset: 0;
  display: flex;
  justify-content: flex-end;
  pointer-events: none;
}

.menu-shard {
  pointer-events: auto;
  transform: translateX(calc((var(--i) + 1) * 100%));
  visibility: hidden;
}

.menu-open .menu-shard {
  transform: none;
  visibility: visible;
}

.profile-shard {
  position: relative;
  z-index: 2;
  display: flex;
  align-items: center;
  margin-left: -1.5rem;
  background: var(--gray);
  padding: 0 1rem 0 3rem;
  clip-path: polygon(0 0, 100% 0, 100% 100%, 2rem 100%);
  cursor: pointer;
}

.profile-button {
  width: 2.5rem;
  height: 2.5rem;
  border-radius: 50%;
  border: none;
  background: var(--accent-gradient);
  color: var(--gray);
  cursor: pointer;
  font-size: x-large;
}
</style>