import { createApp } from 'vue';
import ElementPlus from 'element-plus';
import es from 'element-plus/es/locale/lang/es';
import dayjs from 'dayjs';
import 'dayjs/locale/es';
import 'element-plus/dist/index.css';
import './styles/app.css';

import App from './vue/App.vue';
import router from './vue/router';

// Calendarios en español, con la semana empezando en lunes.
dayjs.locale('es');

createApp(App)
    .use(router)
    .use(ElementPlus, { locale: es })
    .mount('#app');
