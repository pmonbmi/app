<template>
    <div class="page-content">
                <div class="container-fluid">

                    <div class="chat-wrapper d-lg-flex gap-1 mx-n4 mt-n4 p-1">
                        <div class="file-manager-sidebar">
                            <div class="p-3 d-flex flex-column h-100">
                                <div class="mb-3">
                                    <h5 class="mb-0 fw-bold">File Manager</h5>
                                </div>
                                <div class="search-box">
                                    <input type="text" class="form-control bg-light border-light" @change="search($event)" placeholder="Search by System ID/Site Name">
                                    <i class="ri-search-2-line search-icon"></i>
                                </div>
                                <div class="mt-3 mx-n4 px-4 file-menu-sidebar-scroll" data-simplebar style="max-height: 100%; overflow: auto;">
                                    <ul class="list-unstyled file-manager-menu">
                                        <li>
                                            <a data-bs-toggle="collapse" href="#collapseExample1" role="button">
                                                <i class="ri-folder-2-line align-bottom me-2"></i> <span class="file-list-link">Project Tower</span>
                                            </a>
                                            <div class="collapse" id="collapseExample1">
                                                <ul class="sub-menu list-unstyled">
                                                    <li v-for="(item, index) in tower" :key="index">
                                                        <a data-bs-toggle="collapse" :href="'#Tower'+index" role="button">
                                                            <i class="ri-folder-2-line align-bottom me-2"></i> <span class="file-list-link">{{item.name}}</span>
                                                        </a>
                                                        <div class="collapse" :id="'Tower'+index">
                                                            <ul class="sub-menu list-unstyled">
                                                                <li v-for="(item2, index2) in item.sub" :key="index2">
                                                                    <a href="#!" @click="getTask(1,item.system_id,item2)">{{item2}}</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li>
                                            <a data-bs-toggle="collapse" href="#collapseExample2" role="button">
                                                <i class="ri-folder-2-line align-bottom me-2"></i> <span class="file-list-link">Project Fiber</span>
                                            </a>
                                            <div class="collapse" id="collapseExample2">
                                                <ul class="sub-menu list-unstyled">
                                                    <li v-for="(item, index) in fiber" :key="index">
                                                        <a data-bs-toggle="collapse" :href="'#Fiber'+index" role="button">
                                                            <i class="ri-folder-2-line align-bottom me-2"></i> <span class="file-list-link">{{item.name}}</span>
                                                        </a>
                                                        <div class="collapse" :id="'Fiber'+index">
                                                            <ul class="sub-menu list-unstyled">
                                                                <li v-for="(item2, index2) in item.sub" :key="index2">
                                                                    <a href="#!" @click="getTask(2,item.name,item2)">{{item2}}</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="mt-auto">
                                    <h6 class="fs-11 text-muted text-uppercase mb-3">Storage Status</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="ri-database-2-line fs-17"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3 overflow-hidden">
                                            <div class="progress mb-2 progress-sm">
                                                <div class="progress-bar bg-success" role="progressbar" :style="{ width: info.diskuse }" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="text-muted fs-12 d-block text-truncate"><b>{{ (info.used / 1000000000).toFixed(2)
                                             }}</b> GB used of <b>{{ (info.disktotal / 1000000000).toFixed(2) }}</b>GB</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="file-manager-content w-100 p-3 py-0">
                            <div class="mx-n3 pt-4 px-4" v-if="selected.id == ''">
                                <!-- ri info -->
                                Harap Pilih Project dan Task terlebih dahulu
                            </div>
                            <div class="mx-n3 pt-4 px-4 file-manager-content-scroll" data-simplebar v-if="selected.id != ''">
                                <div>
                                    <div class="d-flex align-items-center mb-3">
                                        <h5 class="flex-grow-1 fs-16 mb-0" id="filetype-title">TOW-2139321-12312312</h5>
                                        <!-- <div class="flex-shrink-0">
                                            <button class="btn btn-primary btn-refresh"><i class="ri-refresh-line align-bottom me-1"></i> Refresh</button>
                                        </div> -->
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table align-middle table-nowrap mb-0">
                                            <thead class="table-active">
                                                <tr>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">File Item</th>
                                                    <th scope="col">File Size</th>
                                                    <th scope="col">Recent Date</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, index) in attachment" :key="index">
                                                    <td>{{item.name}}</td>
                                                    <td>{{item.type}}</td>
                                                    <td>{{
                                                        (item.size / 1024).toFixed(2) + ' KB'
                                                    }}</td>
                                                    <td>{{item.date}}</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-light" @click="viewFile(attachment)"><i class="ri-eye-line align-middle me-1"></i> View</button>
                                                        <button class="btn btn-sm btn-light" @click="downloadFile(item)"><i class="ri-download-2-line align-middle me-1"></i> Download</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- container-fluid -->
            </div>
</template>
<script>
import Storage from '../../Api/Storage/Storage';
import 'viewerjs/dist/viewer.css'
import VueViewer from 'v-viewer'
import Vue from 'vue'
Vue.use(VueViewer)
export default {
    name: "FileManager",
    data() {
        return {
            _tower: [],
            _fiber: [],
            tower: [],
            fiber: [],
            attachment: [],
            selected: {
                id: 0,
                system_id: '',
                task: '',
            },
            info: {}
        }
    },
    methods: {
        downloadFile(item){
            if (this.selected.id == 1) {
                var type = 'tower';
            }else{
                var type = 'fiber';
            }
            var url = `/project/${type}/${this.selected.system_id}/${this.selected.task}/${item.name}`;
            window.open(url, '_blank');
        },
        viewFile(item) {
            if (this.selected.id == 1) {
                var type = 'tower';
            }else{
                var type = 'fiber';
            }
            var image = []
            item.forEach(element => {
                image.push(`/project/${type}/${this.selected.system_id}/${this.selected.task}/${element.name}`)
            });
            console.log(image)
            this.$viewerApi({
                images: image
            });
        },
        getProjects(id) {
            Storage.getProjects(id).then((response) => {
                if (id == 1) {
                    this.tower = response.data.data;
                    this._tower = response.data.data;
                }else if (id == 2) {
                    this.fiber = response.data.data;
                    this._fiber = response.data.data;
                }
            });
        },
        getTask(id, system_id, task) {
            this.selected = {
                id: id,
                system_id: system_id,
                task: task,
            }
            $('#filetype-title').html(system_id + ' - ' + task);
            Storage.getTask(id,system_id, task).then((response) => {
                this.attachment = response.data.data;
            });
        },
        getInfo() {
            Storage.getInfo().then((response) => {
                this.info = response.data.data;
                console.log(this.info)
            });
        },
        search(e) {
            var value = e.target.value;
            this.tower = this._tower.filter(function (item) {
                // if contains return true will be included in the return array
                return item.name.includes(value);
            });
            this.fiber = this._fiber.filter(function (item) {
                return item.name.includes(value);
            });
        }
    },
    mounted() {
        this.getInfo();
        this.getProjects(1);
        this.getProjects(2);
        // this.getTask(2,'FIB-20230602-021825', 'Survey');
    },
};
</script>
