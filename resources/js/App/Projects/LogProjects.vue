<template>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Log Projects {{ name }}</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Projects</a></li>
                                <li class="breadcrumb-item active">Log Projects</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="tasksList">
                        <div class="card-header border-0">
                            <div class="row">
                                <!-- select2 -->
                                <div class="col-auto">
                                    <VueDatePicker v-model="date" range>
                                    <template #activator="{ date }">
                                        <button class="btn btn-primary btn-sm" ref="activator">
                                            <i class=" bx bx-calendar"></i> {{ date }}
                                        </button>
                                    </template>
                                    </VueDatePicker>
                                </div>
                                <div class="col-auto">
                                    <Select2 :options="listProject" @change="selectProject=$event"
                                    v-model="selectProject" 
                                width="100%" :placeholder="'Please Select Project'"/>
                                </div>
                                <div class="col-4">
                                    <button class="btn btn-primary btn-sm" @click="getLogs()" :disabled="selectProject == ''"><i class="ri-search-line align-middle me-1"></i> Check</button>

                                </div>
                                
                                <!-- end select project -->
                                <!-- button check  -->
                            </div>
                        </div>
                        <div class="card-body d-none">
                            <div class="table-responsive table-card">
                                <table class="table align-middle table-nowrap mb-0" id="tasksTable">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>No.</th>
                                            <th>System ID</th>
                                            <th>Updated at</th>
                                            <th>User</th>
                                            <th>Before</th>
                                            <th>After</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list form-check-all">
                                        <tr v-for="(item, index) in data" :key="index">
                                            <td>{{ index + 1 }}.</td>
                                            <td>{{ item.system_id }}</td>
                                            <td>{{ 
                                                new Date(item.created_at).toLocaleDateString('en-GB', {
                                                    day: 'numeric', month: 'short', year: 'numeric', hour: 'numeric', minute: 'numeric', second: 'numeric'
                                                })
                                            }}</td>
                                            <td>{{ item.id_user }}</td>
                                            <!-- {"site_id_final":"Site ID Final","site_id":"Site ID","site_name_final":"Site Name Final"} -->
                                            <td>
                                                <span v-for="(before, key) in JSON.parse(item.before)" :key="key">
                                                    <span class="text-primary">{{ key }}</span> : {{ before }}<br>
                                                </span>
                                            </td>
                                            <td>
                                                <span v-for="(after, key) in JSON.parse(item.after)" :key="key">
                                                    <span class="text-primary">{{ key }}</span> : {{ after }}<br>
                                                </span>
                                            </td>
                                        </tr>
                                        <!-- if no data -->
                                        <tr v-if="data.length == 0">
                                            <td colspan="6" class="text-center text-muted">No Data</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!--end table-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div></template>
<script>
import Select2 from 'v-select2-component';
import Projects from '../../Api/Projects/Projects';
import { VueDatePicker } from '@mathieustan/vue-datepicker';
import '@mathieustan/vue-datepicker/dist/vue-datepicker.min.css';
export default {
    name: "Home",
    data() {
        return {
            msg: "Welcome to Your Vue.js App",
            data: [],
            listProject: [],
            selectProject: '',
            date: {
                start: new Date(),
                end: new Date()
            }
        };
    },
    components: {
        Select2,
        VueDatePicker
	},
    methods: {
        getLogs(){
            Projects.getLogs(this.$route.params.id, this.selectProject, this.date).then((res) => {
                this.data = res.data
                $('.card-body').removeClass('d-none')
            })
        },
        getProjectLogs(){
            Projects.getProjectLogs(this.$route.params.id).then((res) => {
                this.listProject = res.data
            }).then(() => {
                if (this.$route.query.system_id) {
                    this.selectProject = this.$route.query.system_id
                    this.getLogs()
                }
            })
        }
        
    },
    created() {
        // get param
        if (this.$route.params.id == '1') {
            this.name = '(Projects Tower)'
        } else {
            this.name = '(Projects Fiber)'
        }
        this.getProjectLogs()
    },
};
</script>
