import {createRouter, createWebHistory } from 'vue-router'
import testVueComponent from '../components/testVueComponent.vue'
import Dashboard from '../views/Dashboard.vue'

const routes = [
// to do add hereee default route so vue stfu
    // {
    //     path: '/',
    //     name: '',
    //     component: 
    // },
    {
        path: '/testVueComponent',
        name: 'testVueComponent',
        component: testVueComponent
    },
    // to do add hereee maybe remove this?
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