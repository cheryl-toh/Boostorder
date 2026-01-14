import './assets/main.css'

import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router, { setupRouterGuards } from './router'

const app = createApp(App)
const pinia = createPinia()

// Initialize Pinia first
app.use(pinia)

// Setup router guards after Pinia is ready
setupRouterGuards()

// Then add router
app.use(router)

app.mount('#app')
