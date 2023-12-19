<template>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Tasks Non Tower (Fiber)</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tasks</a></li>
                                <li class="breadcrumb-item active">Tasks Non Tower (Fiber)</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-xxl-4 col-sm-4">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="fw-medium text-muted mb-0">Total Tasks</p>
                                    <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                            :data-target="data.all">{{ data.all | toCurrency }}</span></h2>
                                </div>
                                <div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-soft-info text-info rounded-circle fs-4">
                                            <i class="ri-ticket-2-line"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div> <!-- end card-->
                </div>
                <!--end col-->
                <div class="col-xxl-4 col-sm-4">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="fw-medium text-muted mb-0">Pending Tasks</p>
                                    <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                            :data-target="data.pending">{{data.pending|toCurrency}}</span></h2>
                                </div>
                                <div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-soft-warning text-warning rounded-circle fs-4">
                                            <i class="mdi mdi-timer-sand"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div>
                </div>
                <!--end col-->
                <div class="col-xxl-4 col-sm-4">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="fw-medium text-muted mb-0">Completed Tasks</p>
                                    <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                            :data-target="data.completed">{{ data.completed | toCurrency}}</span></h2>
                                </div>
                                <div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-soft-success text-success rounded-circle fs-4">
                                            <i class="ri-checkbox-circle-line"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="tasksList">
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                                <div class="row g-3">
                                    <div class="col-xxl-2 col-sm-2">
                                        <div class="search-box">
                                            <input type="text" class="form-control search form-control-sm"
                                                placeholder="Search for project"
                                                @keyup.enter="search($event)" />
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <!--end col-->


                                    <div class="col-xxl-2 col-sm-2">
                                        <div class="input-light">
                                            <select class="form-control form-control-sm">
                                                <option value="" selected>Select Status</option>
                                                <option value="PENDING">In Progress</option>
                                                <option value="COMPLETED">Completed</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-xxl-1 col-sm-1">
                                        <button type="button" class="btn btn-primary btn-sm w-100" onclick="SearchData();">
                                            <i class="ri-equalizer-fill me-1 align-bottom"></i>
                                            Filters
                                        </button>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                        </div>
                        <!--end card-body-->
                        <div class="card-body">
                            <div class="table-responsive table-card mb-4">
                                <table class="table align-middle table-nowrap mb-0" id="tasksTable">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th width="1">No.</th>
                                            <th width="100">Project Created</th>
                                            <th width="100">SID</th>
                                            <th width="100">Site ID</th>
                                            <th width="100">Site Name</th>
                                            <th width="800">Progress</th>
                                            <th width="100">Current Progress</th>
                                            <th width="200">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list form-check-all">
                                        <tr v-for="(item, index) in data.data" :key="index">
                                            <td>{{ index + 1 + offset }}.</td>
                                            <td>{{ item.created_at.replace('T', ' ').replace('.000000Z', '') }}</td>
                                            <td><a href="javascript:void(0)" @click=" $router.push({ name: 'TasksDetail', params: { id: item.system_id } })">{{ item.system_id }}</a></td>
                                            <td class="text-truncate" >{{ item.data.site_id }}</td>
                                            <td class="text-truncate" style="max-width: 450px;">{{ (item.data.site_name ? item.data.site_name : '-') }}</td>
                                            <td>
                                                <div class="row">
                                                    <div class="col-8">
                                                        <div class="progress animated-progress custom-progress mt-2">
                                                            <div class="progress-bar bg-primary" role="progressbar"
                                                                :style="{
                                                                    width: item.progress + '%'
                                                                }" aria-valuenow="10" aria-valuemin="10"
                                                                aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        {{item.progress}}% Complete
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ (item.task ? item.task.milestone : '-') }}</td>
                                            <td>
                                                <span class="badge badge-soft-warning text-uppercase" v-if="item.status == 'PENDING'">In progress</span>
                                                <span class="badge badge-soft-success text-uppercase" v-if="item.status == 'COMPLETED'">Completed</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!--end table-->
                            </div>
                            <div class="d-flex justify-content-end mt-2">
                                <div class="pagination-wrap hstack gap-2">
                                    <a class="page-item pagination-prev" href="javascript:void(0)" @click="pagination('prev')" :class="
                                        (offset/limit) == 0 ? 'disabled' : ''
                                    ">
                                        Previous
                                    </a>
                                    <ul class="pagination mb-0">
                                        <!-- v-for -->
                                        <li class="page-item" v-for="(item, index) in all_page" :class="index == (offset/limit) ? 'active' : ''" :key="index">
                                            <!-- show only max 10 page first -->
                                            <div v-if="offset/limit < 5">
                                                <a class="page-link" href="javascript:void(0)" @click="pagination(index + 1)" v-if="index < 8" :class="
                                                    index == (offset/limit) ? 'active' : ''
                                                ">
                                                    {{ index + 1 }}
                                                </a>
                                            </div>
                                            
                                            <div v-else>
                                                <a class="page-link" href="javascript:void(0)" @click="pagination(index + 1)" v-if="index < (offset/limit) + 5 && index > (offset/limit) - 5" :class="
                                                    index == (offset/limit) ? 'active' : ''
                                                ">
                                                    {{ index + 1 }}
                                                </a>
                                            </div>
                                        </li>
                                        <!-- end v-for -->
                                    </ul>
                                    <a class="page-item pagination-next" href="javascript:void(0)" :class="
                                        (offset/limit) == (all_page - 1) ? 'disabled' : ''
                                    " @click="pagination('next')">
                                        Next
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!--end card-body-->
                    </div>
                    <!--end card-->
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!-- container-fluid -->
    </div>
</template>
<script>
import Task from '../../Api/Task/Task';
export default {
    name: "Tasks",
    data() {
        return {
            msg: "Welcome to Your Vue.js App",
            data: '',
            pending: 0,
            completed: 0,
            limit: 100,
            offset: 0,
            _search: '',
            all_page: 0,
        };
    },
    components: {
    },
    methods: {
        pagination(e) {
            if (e == 'prev') {
                if (this.offset - this.limit < 0) {
                    return false;
                }
                this.offset -= this.limit;
            } else if (e == 'next') {
                if ((this.offset / this.limit) >= (this.all_page - 1)) {
                    return false;
                }
                this.offset += this.limit;
            } else {
                this.offset = (e - 1) * this.limit;
            }
            this.getData(2);
        },
        search(e) {
            // filter this.data by e.target.value
            this._search = e.target.value;
            this.getData(2);
        },
        getData(id) {
            Task.get(id, this.limit, this.offset, this._search).then((response) => {
                this.data = response.data;
                this.all_page = response.data.total;
            });
            
        }
    },
    created() {
        this.getData(2);
    }
};
</script>
