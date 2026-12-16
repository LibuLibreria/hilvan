import { createRouter, createWebHistory } from 'vue-router';
import PersonasLista from './views/PersonasLista.vue';
import PersonaFormulario from './views/PersonaFormulario.vue';

const routes = [
    { path: '/', name: 'personas', component: PersonasLista },
    { path: '/personas/nueva', name: 'persona-nueva', component: PersonaFormulario },
    { path: '/personas/:id(\\d+)/editar', name: 'persona-editar', component: PersonaFormulario, props: true },
    { path: '/:pathMatch(.*)*', redirect: '/' },
];

export default createRouter({
    history: createWebHistory(),
    routes,
});
