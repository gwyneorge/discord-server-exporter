import { createApp } from 'vue'
import App from './App.vue'
import store from './store'
import router from './router'

import './style.css'
import '@fortawesome/fontawesome-free/css/all.css'
// import '@fortawesome/free-solid-svg-icons'


createApp(App)
    .use(store)
    .use(router)
    .mount('#app')
