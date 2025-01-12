import {createRouter, createWebHistory } from 'vue-router'
import testVueComponent from '../components/testVueComponent.vue'
import Dashboard from '../views/Dashboard.vue'

const routes = [
    {
        path: '/testVueComponent',
        name: 'testVueComponent',
        component: testVueComponent
    },
    // maybe remove this?
    {
        path: '/Dashboard',
        name: 'Dashboard',
        component: Dashboard
    }

]

const router = createRouter({
    history: createWebHistory(),
    routes
})

export default router