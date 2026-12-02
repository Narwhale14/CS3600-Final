import { createApp } from 'vue'
import App from './App.vue'
import router from './router.ts'
import { getSession } from './auth.ts'
import './style.css'

getSession().then(() => createApp(App).use(router).mount('#app'))