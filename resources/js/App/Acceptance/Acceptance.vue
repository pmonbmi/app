<template>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Acceptance</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Acceptance</a></li>
                                <li class="breadcrumb-item active">Acceptance</li>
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
                                    <Select2 :options="listTP" @change="selectedTP = $event" v-model="selectedTP" width="100%"
                                        :placeholder="'Please Select TP'" />
                                </div>
                                <div class="col-auto">
                                    <Select2 :options="listProjectType" @change="selectedProjectType = $event" v-model="selectedProjectType" width="100%"
                                        :placeholder="'Please Select Project Type'" />
                                </div>
                                <div class="col-4">
                                    <button class="btn btn-primary btn-sm" @click="getData()"
                                        :disabled="selectedTP == ''"><i class="ri-search-line align-middle me-1"></i>
                                        Check</button>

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
                                    <!-- <thead>
                                        <tr>
                                            <th>Term</th>
                                            <th>Plan July</th>
                                            <th>Inv July</th>
                                            <th>Outstanding</th>
                                            <th>W37</th>
                                            <th>Inv W37</th>
                                        </tr>
                                    </thead> -->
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
            listProjectType: [],
            selectedTP: '',
            selectedProjectType: '',
            id_project: '',
            date: new Date().toISOString().substr(0, 7),
        };
    },
    components: {
        Select2,
        VueDatePicker
    },
    methods: {
        getData() {
            Projects.getAcceptance(this.selectedTP, this.id_project, this.date).then((res) => {
                this.data = res.data
                let week = ''
                res.data.week.forEach(item => {
                    // diff color backgroud
                    if(item % 2 == 0){
                        week += `
                            <th class="text-center bg-light">W${item}</th>
                            <th class="text-center bg-light">Inv W${item}</th>
                        `
                    }else{
                        week += `
                            <th class="text-center">W${item}</th>
                            <th class="text-center">Inv W${item}</th>
                        `
                    }
                });
                $('.listHeaderTable').html(`
                <tr>
                    <th>Term</th>
                    <th>Plan August</th>
                    <th>Inv August</th>
                    <th>Outstanding</th>
                    ${res.data.month}
                    ${week}
                </tr>
                `)
                $('.listDataTable').html('')
                res.data.data.forEach(item2 => {
                    console.log(item2.outstanding)
                    if (item2.outstanding == 0) {
                        var condition = 'bg-soft-success'
                    } else if (item2.outstanding != 0) {
                        var condition = 'bg-soft-danger'
                    }
                    // item2.plan to rupiah
                    item2.plan = item2.plan.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' })
                    item2.invoice = item2.invoice.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' })
                    item2.outstanding = item2.outstanding.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' })
                    let sub_week = ''
                    item2.weeks.forEach(item3 => {
                        item3.plan = item3.plan.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' })
                        item3.invoice = item3.invoice.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' })
                        console.log(item3)
                        sub_week += `
                            <td>${item3.plan}</td>
                            <td>${item3.invoice}</td>
                        `
                    });
                    $('.listDataTable').append(`
                        <tr>
                            <td>${item2.name}</td>
                            <td>${item2.plan}</td>
                            <td>${item2.invoice}</td>
                            <td class="${condition}">${item2.outstanding}</td>
                            ${sub_week}
                        </tr>
                    `)
                });
                $('.card-body').removeClass('d-none')
            })
        },
        getTP() {
            Projects.getTP().then((res) => {
                this.listTP = res.data
            })
        },
        getProjectType() {
            Projects.getProjectType().then((res) => {
                this.listProjectType = res.data
            })
        }

    },
    created() {
        this.getTP()
        this.getProjectType()
    },
};
</script>
