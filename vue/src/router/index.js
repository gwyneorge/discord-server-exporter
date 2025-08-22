import {createRouter, createWebHistory } from 'vue-router'
import Dashboard from '../views/Dashboard.vue'
import home from '../views/home.vue'
import Discord from '../views/Discord.vue'
import Finances from '../views/Finances.vue'
import Analytics from '../views/Analytics.vue'
import Friends from '../views/Friends.vue'
import Image from '../views/Image.vue'

const routes = [
// to do add hereee default route so vue stfu
    {
        path: '/',
        name: '',
        component: home
    },
    // to do add hereee maybe remove this?
    {
        path: '/Dashboard',
        name: 'Dashboard',
        component: Dashboard
    },
    {
        path: '/Discord',
        name: 'Discord',
        component: Discord
    },
    {
        path: '/Finances',
        name: 'Finances',
        component: Finances
    },
    {
        path: '/Analytics',
        name: 'Analytics',
        component: Analytics
    },
    {
        path: '/Friends',
        name: 'Friends',
        component: Friends
    },
    {
        path: '/Image',
        name: 'Image',
        component: Image
    },

]

const router = createRouter({
    history: createWebHistory(),
    routes
})

export default router