document.body.style.zoom = "80%"
require("./bootstrap")
window.Vue = require('vue').default;
import VueRouter from 'vue-router'
Vue.use(VueRouter)
import VueClipboard from 'vue-clipboard2'
Vue.use(VueClipboard)
import VueApexCharts from 'vue-apexcharts'
Vue.use(VueApexCharts)
Vue.component('apexchart', VueApexCharts)


// filter to currency idr
Vue.filter('toCurrency', function (value) {
    if (typeof value !== "number") {
        return value;
    }
    var formatter = new Intl.NumberFormat('id-ID')
    return formatter.format(value);
});
// example
// {{ 100000 | currency }}

import { LMap, LTileLayer, LMarker } from 'vue2-leaflet';
import 'leaflet/dist/leaflet.css';

Vue.component('l-map', LMap);
Vue.component('l-tile-layer', LTileLayer);
Vue.component('l-marker', LMarker);


/** GENERAL COMPONENTS **/
Vue.component("template-utilitize", require("./App/Utilitize.vue").default)
Vue.component("template-navbar", require("./App/Navbar.vue").default)
Vue.component("template-header", require("./App/Header.vue").default)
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
        { name: 'Home', path: '/', component: require('./App/Home/Home.vue').default, meta: { authOnly: true } },
        { name: 'Projects/SettingColumn', path: '/projects/settingcolumn/:id', component: require('./App/Projects/SettingColumn.vue').default, meta: { authOnly: true } },
        { name: 'Projects/LogProjects', path: '/projects/logprojects/:id', component: require('./App/Projects/LogProjects.vue').default, meta: { authOnly: true } },
        { name: 'Projects/Tower', path: '/projects/tower', component: require('./App/Projects/ProjectsTower.vue').default, meta: { authOnly: true } },
        { name: 'Projects/Fiber', path: '/projects/fiber', component: require('./App/Projects/ProjectsFiber.vue').default, meta: { authOnly: true } },
        { name: 'ProjectsStatus', path: '/projectsStatus', component: require('./App/ProjectsStatus/ProjectsStatus.vue').default, meta: { authOnly: true } },
        { name: 'TasksTower', path: '/tasks/tower', component: require('./App/Tasks/TasksTower.vue').default, meta: { authOnly: true } },
        { name: 'TasksFiber', path: '/tasks/fiber', component: require('./App/Tasks/TasksFiber.vue').default, meta: { authOnly: true } },
        { name: 'TasksDetail', path: '/tasks/detail/:id', component: require('./App/Tasks/TasksDetail.vue').default, meta: { authOnly: true } },
        { name: 'FileManager', path: '/filemanager', component: require('./App/FileManager/FileManager.vue').default, meta: { authOnly: true } },
        { name: 'Acceptance', path: '/acceptance', component: require('./App/Acceptance/Acceptance.vue').default, meta: { authOnly: true } },
        { name: 'Achievement', path: '/achievement', component: require('./App/Achievement/Achievement.vue').default, meta: { authOnly: true } },
        { name: 'SubconPersonal', path: '/subcon/personal', component: require('./App/Subcon/Personal.vue').default, meta: { authOnly: true } },
        { name: 'SubconGroup', path: '/subcon/group', component: require('./App/Subcon/Group.vue').default, meta: { authOnly: true } },
        { name: 'Settings', path: '/settings', component: require('./App/Settings/Settings.vue').default, meta: { authOnly: true } },
        { name: 'Knowledge', path: '/knowledge', component: require('./App/Knowledge/Knowledge.vue').default, meta: { authOnly: true } },
        { name: 'Changelog', path: '/changelog', component: require('./App/Changelog.vue').default, meta: { authOnly: true } },
        { path: '*', component: require('./App/NotFound.vue').default, meta: { authOnly: true } },

    ]
})
function isLoggedIn() {
    return localStorage.getItem("auth");
}
router.beforeEach((to, from, next) => {
    if (to.matched.some(record => record.meta.authOnly)) {
        if (!isLoggedIn()) {
            location.href = "/auth";
        } else {
            next();
        }
    } else {
        location.href = "/auth";
    }
});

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

