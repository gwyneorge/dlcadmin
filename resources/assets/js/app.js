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
import AuxilaryParameters from './views/AuxilaryParameters'
import TimeParameters from './views/TimeParameters'
import InputParameters from './views/InputParameters'
import OutputParameters from './views/OutputParameters'
import COP from './views/COP'
import LOP from './views/LOP'

const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            path: '/',
            name: 'home',
            component: Home
        },
        {
            path: '/cop',
            name: 'cop',
            component: COP
        },
        {
            path: '/lop',
            name: 'lop',
            component: LOP
        },
        {
            path: '/main-parameters',
            name: 'main.parameters',
            component: MainParameters,
        },
        {
            path: '/auxilary-parameters',
            name: 'auxilary.parameters',
            component: AuxilaryParameters,
        },
        {
            path: '/time-parameters',
            name: 'time.parameters',
            component: TimeParameters,
        },
        {
            path: '/input-parameters',
            name: 'input.parameters',
            component: InputParameters,
        },
        {
            path: '/output-parameters',
            name: 'output.parameters',
            component: OutputParameters,
        },
    ],
});

const app = new Vue({
    el: '#app',
    components: { App },
    router,
});