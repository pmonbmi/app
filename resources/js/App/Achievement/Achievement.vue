<template>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Achievement</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Achievement</a></li>
                                <li class="breadcrumb-item active">Achievement</li>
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
                                    <VueDatePicker v-model="date" type="month">
                                    <template #activator="{ date }">
                                        <button class="btn btn-primary btn-sm" ref="activator">
                                            <i class=" bx bx-calendar"></i> {{ date }}
                                        </button>
                                    </template>
                                    </VueDatePicker>
                                </div>
                                <div class="col-auto">
                                    <Select2 :options="[
                                        {id: '1', text: 'Project Tower'},
                                        {id: '2', text: 'Project Fiber'}
                                    ]" @change="id_project=$event"
                                    v-model="id_project" 
                                width="100%" :placeholder="'Please Select Project Type'"/>
                                </div>
                                <div class="col-auto">
                                    <Select2 :options="listTP" @change="selectedTP=$event"
                                    v-model="selectedTP" 
                                width="100%" :placeholder="'Please Select TP'"/>
                                </div>
                                <div class="col-4">
                                    <button class="btn btn-primary btn-sm" @click="getData()" :disabled="selectedTP == ''"><i class="ri-search-line align-middle me-1"></i> Check</button>

                                </div>
                                
                                <!-- end select project -->
                                <!-- button check  -->
                            </div>
                        </div>
                        <div class="card-body d-none">
                            <div class="table-responsive table-card">
                                <table class="table align-middle table-bordered table-nowrap mb-0" id="tasksTable">
                                    <thead class="listHeaderTable">
                                    </thead>
                                    <tbody class="listDataTable form-check-all">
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
            listTP: [],
            selectedTP: '',
            id_project: '',
            // 2023-07 format date
            date: new Date().toISOString().substr(0, 7),
        };
    },
    components: {
        Select2,
        VueDatePicker
	},
    methods: {
        getData(){
            Projects.getAchievement(this.selectedTP, this.id_project, this.date).then((res) => {
                this.data = res.data.data
                let week = ''
                let sub_week = ''
                res.data.week.forEach(item => {
                    // diff color backgroud
                    if(item % 2 == 0){
                        week += `<th colspan="4" class="text-center bg-light">W${item}</th>`
                        sub_week += `
                            <th class="text-center bg-light">Plan</th>
                            <th class="text-center bg-light">Actual</th>
                            <th class="text-center bg-light">Gap</th>
                            <th class="text-center bg-light">%</th>
                        `
                    }else{
                        week += `<th colspan="4" class="text-center bg-white">W${item}</th>`
                        sub_week += `
                            <th class="text-center">Plan</th>
                            <th class="text-center">Actual</th>
                            <th class="text-center">Gap</th>
                            <th class="text-center">%</th>
                        `
                    }
                });
                $('.listHeaderTable').html(`
                <tr>
                    <th rowspan="2" class="text-center" style="vertical-align: middle;">Milestone</th>
                    <th colspan="4" class="text-center">${res.data.month}</th>
                    ${week}
                </tr>
                <tr>
                    <th class="text-center">Plan</th>
                    <th class="text-center">Actual</th>
                    <th class="text-center">Gap</th>
                    <th class="text-center">%</th>
                    ${sub_week}
                </tr>
                `)

                $('.listDataTable').html('')
                this.data.forEach(item => {
                    let sub_week = ''
                    item.weeks.forEach(sub_item => {
                        // diff color backgroud
                        let color = ''
                        if (sub_item.progress == 100) {
                            color = 'bg-soft-success'
                        }else{
                            color = 'bg-soft-warning'
                        }
                        if(sub_item.week % 2 == 0){
                            sub_week += `
                            <td class="text-center bg-light">${sub_item.plan}</td>
                            <td class="text-center bg-light">${sub_item.actual}</td>
                            <td class="text-center bg-light">${sub_item.gap}</td>
                            <td class="text-center ${color}">${sub_item.progress}%</td>
                            `
                        }else{
                            sub_week += `
                            <td class="text-center">${sub_item.plan}</td>
                            <td class="text-center">${sub_item.actual}</td>
                            <td class="text-center">${sub_item.gap}</td>
                            <td class="text-center ${color}">${sub_item.progress}%</td>
                            `
                        }
                    });
                    let _color = ''
                    if (item.progress == 100) {
                        _color = 'bg-soft-success'
                    }else{
                        _color = 'bg-soft-warning'
                    }
                    $('.listDataTable').append(`
                    <tr>
                        <td>${item.milestone}</td>
                        <td class="text-center">${item.plan}</td>
                        <td class="text-center">${item.actual}</td>
                        <td class="text-center">${item.gap}</td>
                        <td class="text-center ${_color}">${item.progress}%</td>
                        ${sub_week}
                    </tr>
                    `)
                });
                $('.card-body').removeClass('d-none')
            })
        },
        getAchievement(){
            Projects.getTP().then((res) => {
                this.listTP = res.data
            })
        }
        
    },
    created() {
        this.getAchievement()
    },
};
</script>
