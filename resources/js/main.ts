import '../assets/main.css'
// Import Swiper styles
import 'swiper/css'
import 'swiper/css/navigation'
import 'swiper/css/pagination'
import 'jsvectormap/dist/jsvectormap.css'
import 'flatpickr/dist/flatpickr.css'

import { createApp } from 'vue'
import App from '../js/Pages/Admina/App.vue'
import VueApexCharts from 'vue3-apexcharts'

const app = createApp(App)

app.use(VueApexCharts)

app.mount('#app')
