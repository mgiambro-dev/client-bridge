import { createApp } from 'vue'
import { createPinia } from 'pinia'
//import './style.css'
import App from './App.vue'
import router from './router'
import './assets/main.css'
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";
import VueApexCharts from 'vue3-apexcharts';

//createApp(App).mount('#app')
const app = createApp(App)
const pinia = createPinia()
app.use(pinia)
app.use(router)
app.use(VueApexCharts)
app.use(Toast, {
  position: "top-right",
  timeout: 3000,
  closeOnClick: true,
  pauseOnHover: true,
  draggable: true,
})
app.mount('#app')