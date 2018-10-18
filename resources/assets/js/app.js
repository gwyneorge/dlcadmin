import Vue from 'vue'
import VueRouter from 'vue-router'
import BootstrapVue from 'bootstrap-vue'

Vue.use(VueRouter)
Vue.use(BootstrapVue);

import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap-vue/dist/bootstrap-vue.css'

import App from './views/App'
import Home from './views/Home'
import MainParameters from './views/MainParameters'

const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            path: '/',
            name: 'home',
            component: Home
        },
        {
            path: '/main-parameters',
            name: 'main.parameters',
            component: MainParameters,
        },
    ],
});

const app = new Vue({
    el: '#app',
    components: { App },
    router,
});