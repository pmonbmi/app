document.body.style.zoom = "80%"
require("./bootstrap")
window.Vue = require('vue').default;
import VueRouter from 'vue-router'
Vue.use(VueRouter)
/** GENERAL COMPONENTS **/
Vue.component("template-utilitize", require("./App/Utilitize.vue").default)
Vue.component("template-navbar", require("./App/NavbarStatus.vue").default)
Vue.component("template-header", require("./App/HeaderStatus.vue").default)
Vue.component("template-footer", require("./App/Footer.vue").default)
Vue.config.productionTip = false
Vue.config.devtools = false

import * as VueGoogleMaps from 'vue2-google-maps'

Vue.use(VueGoogleMaps, {
    load: {
        key: 'AIzaSyCsbzuJDUEOoq-jS1HO-LUXW4qo0gW9FNs',
    },
    installComponents: true
})
/** ALL ROUTE **/
const router = new VueRouter({
    mode: 'history',
    routes: [
        { name: 'Status', path: '/status/:id', component: require('./App/ProjectsStatus/ProjectsStatusDetail.vue').default, meta: { guestOnly: true } },
    ]
})
/** INITIALIZE VUE **/
const app = new Vue({
    el: "#layout-wrapper",
    data: {
        onLine: navigator.onLine,
        showBackOnline: false,
    },
    router,
    created() {
        // check is logged_in api:sanctum
    },
    methods: {
        updateOnlineStatus(e) {
            const { type } = e
            this.onLine = type === "online"
            this.onLine
                ? alert("Internet kembali normal!")
                : alert("Harap periksa internet anda!")
        },
    },
    watch: {
        onLine(v) {
            if (v) {
                this.showBackOnline = true
                setTimeout(() => {
                    this.showBackOnline = false
                }, 1000)
            }
        }
    },
    mounted() {
        window.addEventListener("online", this.updateOnlineStatus)
        window.addEventListener("offline", this.updateOnlineStatus)
    },
    beforeDestroy() {
        window.removeEventListener("online", this.updateOnlineStatus)
        window.removeEventListener("offline", this.updateOnlineStatus)
    }
})

