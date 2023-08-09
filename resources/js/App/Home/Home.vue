<template>
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Dashboard</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card crm-widget">
                        <div class="card-body p-0">
                            <div class="row row-cols-xxl-4 row-cols-md-4 row-cols-1 g-0">
                                <div class="col">
                                    <div class="py-4 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Projects Tower (Active) <i
                                                class="ri-arrow-up-circle-line text-success fs-18 float-end align-middle"></i>
                                        </h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ri-pulse-line display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h2 class="mb-0">{{ pta | toCurrency }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-md-0 py-4 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Projects Fiber (Active) <i
                                                class="ri-arrow-up-circle-line text-success fs-18 float-end align-middle"></i>
                                        </h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ri-pulse-line display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h2 class="mb-0">{{ pfa | toCurrency }}</h2>
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-md-0 py-4 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Projects Tower (All) <i
                                                class="ri-arrow-down-circle-line text-danger fs-18 float-end align-middle"></i>
                                        </h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ri-pulse-line display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h2 class="mb-0">{{ pt | toCurrency }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-lg-0 py-4 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Projects Fiber (All) <i
                                                class="ri-arrow-up-circle-line text-success fs-18 float-end align-middle"></i>
                                        </h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ri-pulse-line display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h2 class="mb-0">{{ pf | toCurrency }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                            </div><!-- end row -->

                            <div class="row row-cols-xxl-4 row-cols-md-4 row-cols-1 g-0">
                                <div class="col">
                                    <div class="py-4 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Projects Tower (Finish) <i
                                                class="ri-arrow-up-circle-line text-success fs-18 float-end align-middle"></i>
                                        </h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ri-pulse-line display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h2 class="mb-0">{{ ptf | toCurrency }}</h2>

                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-md-0 py-4 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Projects Fiber (Finish) <i
                                                class="ri-arrow-up-circle-line text-success fs-18 float-end align-middle"></i>
                                        </h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ri-pulse-line display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h2 class="mb-0">{{ pff | toCurrency }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-md-0 py-4 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Total PO (Tower) <i
                                                class="ri-arrow-down-circle-line text-danger fs-18 float-end align-middle"></i>
                                        </h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ri-pulse-line display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h2 class="mb-0">{{ po_tower }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-lg-0 py-4 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Total PO (Fiber) <i
                                                class="ri-arrow-up-circle-line text-success fs-18 float-end align-middle"></i>
                                        </h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ri-pulse-line display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h2 class="mb-0">{{ po_fiber }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                            </div><!-- end row -->
                        </div><!-- end card body -->
                    </div>
                </div>
                <div class="col-8">
                    <div class="card crm-widget">
                        <div class="card-header">
                            Project Growth / Increased (Tower & Fiber)
                        </div>
                        <div class="card-body">
                            <apexchart type="bar" :options="options_bar" :series="series_bar"></apexchart>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card crm-widget">
                        <div class="card-header">
                            Project Growth / Increased (Tower & Fiber)
                        </div>
                        <div class="card-body">
                            <apexchart type="pie" width="480" :options="options" :series="series"></apexchart>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card crm-widget">
                        <div class="card-header">
                            Project location (Tower & Fiber)
                        </div>
                        <div class="card-body">
                            <div class="openstreetmap">
                                <l-map style="height: 550px" :zoom="zoom" :center="center" @click="onMapClick">
                                    <l-tile-layer :url="url" :attribution="attribution"></l-tile-layer>
                                    <l-marker v-for="(location, index) in locations" :lat-lng="location.position"
                                        v-bind:key="index">
                                        <l-popup :content="location.name"></l-popup>
                                    </l-marker>
                                </l-map>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

        </div>
        <!-- container-fluid -->
    </div>
</template>

<style type="text/css">
.leaflet-popup-close-button {
    display: none;
}
</style>
<script>
import { Bar } from 'vue-chartjs'
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js'
ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale)

import Dashboard from '../../Api/Dashboard/Dashboard';


import { LMap, LTileLayer, LMarker, LPopup } from 'vue2-leaflet';
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
delete L.Icon.Default.prototype._getIconUrl
L.Icon.Default.imagePath = ''
L.Icon.Default.mergeOptions({
    iconRetinaUrl: require('leaflet/dist/images/marker-icon-2x.png'),
    iconUrl: require('leaflet/dist/images/marker-icon.png'),
    shadowUrl: require('leaflet/dist/images/marker-shadow.png')
})
export default {
    name: "Home",
    data() {
        return {
            options: {
                chart: {
                    width: 380,
                    type: 'pie',
                },
                labels: ['Tower', 'Fiber'],
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            },
            series: [44, 55],
            options_bar: {
                chart: {
                    id: 'vuechart-example',
                },
                xaxis: {
                    categories: [
                        "Januari",
                        "Februari",
                        "Maret",
                        "April",
                        "Mei",
                        "Juni",
                        "Juli",
                        "Agustus",
                        "September",
                        "Oktober",
                        "November",
                        "Desember"
                    ]
                },
            },
            series_bar: [{
                name: 'Tower',
                data: [0, 0, 0, 0, 0, 0, 0, 30, 0, 0, 0, 0]
            },
            {
                name: 'Fiber',
                data: [0, 0, 0, 0, 0, 0, 0, 10, 0, 0, 0, 0]
            }],
            msg: "Welcome to Your Vue.js App",
            pfa: 0,
            pta: 0,
            pt: 0,
            pf: 0,
            ptf: 0,
            pff: 0,
            po_tower: 0,
            po_fiber: 0,
            zoom: 10.5,
            center: [-6.1753924, 106.8271528],
            url: 'http://{s}.tile.osm.org/{z}/{x}/{y}.png',
            attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
                '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
                'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
            id: 'mapbox/streets-v11',
            newLoc: '',
            newLt: 0,
            newLng: 0,
            locations: [
                // { name: 'Jakarta', position: [-6.1753924, 106.8271528] },
                // { name: 'Bogor', position: [-6.597147, 106.806038] },
                // { name: 'Depok', position: [-6.402484, 106.794241] },
                // { name: 'Tangerang', position: [-6.178306, 106.631889] },
                // { name: 'Bekasi', position: [-6.238269, 106.975573] },
            ],
            // icon: L.icon({ iconUrl: "null", }),
        };
    },
    components: {
        Bar,
        LMap,
        LTileLayer,
        LMarker,
        LPopup,
    },
    mounted() {
        //   this.$nextTick(() => {
        // this.$refs.myMap.mapObject.ANY_LEAFLET_MAP_METHOD();
        //   });
        this.$nextTick(() => {
            this.$refs.marker.mapObject.openPopup();
        });
        this.newLoc = this.locations[0].name
        this.newLt = this.locations[0].position[0]
        this.newLng = this.locations[0].position[1]
    },
    methods: {
        onMapClick(e) {
            this.newLt = e.latlng.lat
            this.newLng = e.latlng.lng
            this.newLoc = 'Location on click: ' + (e.latlng.lat).toFixed(6) + ',' + (e.latlng.lng).toFixed(6)
        },
        getData() {
            Dashboard.getDashboard().then((response) => {
                // response.data.data
                this.pfa = response.data.data.pfa;
                this.pta = response.data.data.pta;
                this.pt = response.data.data.pt;
                this.pf = response.data.data.pf;
                this.series = [response.data.data.pt, response.data.data.pf];
                this.series_bar = [{
                    name: 'Tower',
                    data: response.data.data.chart_tower.value
                },
                {
                    name: 'Fiber',
                    data: response.data.data.chart_fiber.value
                }];
                // response.data.data.chart_tower.label merge with response.data.data.chart_fiber.label with different value
                var label = []
                response.data.data.chart_tower.label.forEach(item => {
                    label.push(item)
                });
                response.data.data.chart_fiber.label.forEach(item => {
                    if (!label.includes(item)) {
                        label.push(item)
                    }
                });
                this.options_bar = {
                    chart: {
                        id: 'vuechart-example',
                        height: 340,
                    },
                    xaxis: {
                        categories: label
                    }
                }
                this.locations = response.data.data.locations
                // re render map
                this.ptf = response.data.data.ptf;
                this.pff = response.data.data.pff;
                this.po_tower = response.data.data.po_tower;
                this.po_fiber = response.data.data.po_fiber;
            });
        },
    },
    created() {
        this.getData()
    },
};
</script>
