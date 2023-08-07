require("./bootstrap")
window.Vue = require('vue').default;
import VueRouter from 'vue-router'
Vue.use(VueRouter)
Vue.config.productionTip = false
/** ALL ROUTE **/
const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            name: 'Auth',
            path: '/auth',
            component: require('./Auth/Login.vue').default,
            meta: {
                guestOnly: true
            }
        },
    ]
})
/** INITIALIZE VUE **/
const app = new Vue({
    el: ".auth-page-wrapper",
    router
})

