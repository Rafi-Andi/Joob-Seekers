import { createApp } from 'vue'
import App from './App.vue'
import router from './router'

const app = createApp(App)

app.use(router)

import '../public/assets/styles/bootstrap.css'
import '../public/assets/styles/custom.css'

app.mount('#app')
