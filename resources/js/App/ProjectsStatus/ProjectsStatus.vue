<template>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Project Status</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tasks</a></li>
                                <li class="breadcrumb-item active">Project Status</li>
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
                                    <p class="fw-medium text-muted mb-0">Total Projects</p>
                                    <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                            :data-target="all">{{ all | toCurrency }}</span></h2>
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
                                    <p class="fw-medium text-muted mb-0">Pending Projects</p>
                                    <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                            :data-target="pending">{{ pending | toCurrency }}</span></h2>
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
                                    <p class="fw-medium text-muted mb-0">Completed Projects</p>
                                    <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                            :data-target="completed">{{ completed | toCurrency }}</span></h2>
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
                                            placeholder="Search for project (Press Enter)"
                                            @keyup.enter="search($event)" />
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                                <div class="col-xxl-2 col-sm-2">
                                    <div class="input-light">
                                        <Select2 v-model="selectProject" :options="[
                                            { id: '1', text: 'Tower' },
                                            { id: '2', text: 'Fiber (Non Tower)' },
                                        ]"
                                            @change="getData" width="100%"
                                            :placeholder="'Please Select Project'" />
                                    </div>
                                </div>
                                <div class="col-xxl-2 col-sm-2">
                                    <div class="input-light">
                                        <Select2 v-model="selectFilter" :options="[
                                            { id: 'PENDING', text: 'PENDING' },
                                            { id: 'COMPLETED', text: 'COMPLETED' },
                                        ]" @change="filterStatus($event)" width="100%"
                                            :placeholder="'Please Select Status'" />
                                    </div>
                                </div>
                                <div class="col-xxl-2 col-sm-2">
                                    <div class="input-light">
                                        <Select2 v-model="selectProgress" :options="listProgress"
                                            @change="filterProgress($event)" width="100%"
                                            :placeholder="'Please Select Progress'" />
                                    </div>
                                </div>
                                <div class="col-xxl-2 col-sm-2">
                                    <button type="button" class="btn btn-light btn-sm w-100" @click="copyLinkBulk">
                                        <i class="ri-file-copy-line me-1 align-bottom"></i>
                                        Copy Link (Selected)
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
                                            <th scope="col" style="width: 40px;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="checkAll"
                                                        value="option" @click="checkAll">
                                                </div>
                                            </th>
                                            <th width="100">Project Created</th>
                                            <th width="100">SID</th>
                                            <th width="100">Site ID</th>
                                            <th width="100">Project / Site Name</th>
                                            <th width="100">PM</th>
                                            <th width="100">Scope</th>
                                            <th width="800">Progress</th>
                                            <th width="100">Current Progress</th>
                                            <th width="200">Status</th>
                                            <th width="200">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list form-check-all">
                                        <!-- data -->
                                        <tr v-if="data.length == 0">
                                            <td colspan="10" class="text-center">No data available</td>
                                        </tr>
                                        <tr v-for="(item, index) in data" :key="index">
                                            <th scope="row">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="chk_child"
                                                        :value="'option' + item.id" :data-sid="item.data.system_id">
                                                </div>
                                            </th>
                                            <td>{{ item.created_at.replace('T', ' ').replace('.000000Z', '') }}</td>
                                            <td v-if="role != 'finance'"><a href="javascript:void(0)" @click=" $router.push({ name: 'TasksDetail', params: { id: item.system_id } })">{{ item.system_id }}</a></td>
                                            <td v-if="role == 'finance'"><a href="javascript:void(0)" @click=" preview(item) ">{{ item.system_id }}</a></td>
                                            <td>{{ (item.data.site_id ? item.data.site_id : '-') }}</td>
                                            <td class="text-truncate" style="max-width: 450px;">{{ (item.data.site_name ? item.data.site_name : '-') }}</td>
                                            <td>{{ (item.data.pm ? item.data.pm : '-') }}</td>
                                            <td>{{ (item.data.scope ? item.data.scope : '-') }}</td>
                                            <td>
                                                <div class="row">
                                                    <div class="col-8">
                                                        <div class="progress animated-progress custom-progress mt-2">
                                                            <div class="progress-bar bg-primary" role="progressbar" :style="{
                                                                width: item.progress + '%'
                                                            }" aria-valuenow="10" aria-valuemin="10"
                                                                aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        {{ item.progress }}%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ (item.task ? item.task.milestone : '-') }}</td>
                                            <td>
                                                <span class="badge badge-soft-warning text-uppercase"
                                                    v-if="item.status == 'PENDING'">In progress</span>
                                                <span class="badge badge-soft-success text-uppercase"
                                                    v-if="item.status == 'COMPLETED'">Completed</span>
                                            </td>
                                            <td>

                                                <!-- copy link -->
                                                <a href="javascript:void(0)" @click="copyLink(item)"
                                                    class="btn btn-sm btn-light">
                                                    <i class="ri-file-copy-line me-0 align-middle"></i>
                                                    Copy Link
                                                </a>
                                                <a href="javascript:void(0)" @click="preview(item)"
                                                    class="btn btn-sm btn-primary">
                                                    <i class=" ri-eye-line me-0 align-middle"></i>
                                                    Preview Project
                                                </a>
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
import Projects from '../../Api/Projects/Projects';
import Select2 from 'v-select2-component';
export default {
    name: "ProjectStatus",
    data() {
        return {
            msg: "Welcome to Your Vue.js App",
			role: JSON.parse(localStorage.getItem('auth'))['role'],
            data: [],
            dataBackup: [],
            pending: 0,
            completed: 0,
            selectFilter: '',
            _search: '',
            limit:50,
            pending: 0,
            all: 0,
            completed: 0,
            offset: 0,
            all_page: 0,
            listProgress: [],
            selectProgress: '',
            selectProject: '',
        };
    },
    components: {
        Select2,
    },
    methods: {
        getData() {
            Projects.getProjectStatus(this.limit, this.offset, this._search, this.selectProject).then((response) => {
                this.data = response.data.data;
                this.all_page = response.data.total;
                this.dataBackup = response.data.data;
                this.all = response.data.pending
                this.pending = response.data.pending
                this.completed = response.data.completed
                // COUNT data.status = COMPLETED
                this.completed = this.data.filter(function (item) {
                    return item.status == 'SUCCESS';
                }).length;
                this.listProgress = []
                response.data.task.forEach((item, index) => {
                    this.listProgress.push({ id: item.todo, text: item.todo })
                })
            });

        },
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
            this.getData();
        },
        preview(item) {
            var url = window.location.origin + '/status/' + item.system_id
            location.href = url;
        },
        copyLink(item) {
            var url = window.location.origin + '/status/' + item.system_id
            // vue-clipboard2
            this.$copyText(url).then(function (e) {
                alert('Link copied to clipboard');
            }, function (e) {
                alert('Failed to copy link');
            });
        },
        checkAll(e) {
            var checked = e.target.checked;
            var checkboxes = document.getElementsByName('chk_child');
            checkboxes.forEach((item) => {
                item.checked = checked;
            });
        },
        copyLinkBulk() {
            var checkboxes = document.getElementsByName('chk_child');
            var checked = [];
            checkboxes.forEach((item) => {
                if (item.checked) {
                    checked.push(window.location.origin + '/status/' + item.getAttribute('data-sid'));
                }
            });
            if (checked.length > 0) {
                var url = checked.join("\n");
                // vue-clipboard2
                this.$copyText(url).then(function (e) {
                    alert('Link copied to clipboard');
                }, function (e) {
                    alert('Failed to copy link');
                });
            } else {
                alert('Please select at least one project');
            }
        },
        search(e) {
            // filter this.data by e.target.value
            this._search = e.target.value;
            this.getData();
        },
        filterStatus(e) {
            var value = e
            this.data = this.dataBackup;
            if (value == 'PENDING') {
                var filtered = this.data.filter(function (item) {
                    return item.status == 'PENDING';
                });
                this.data = filtered;
            } else if (value == 'COMPLETED') {
                var filtered = this.data.filter(function (item) {
                    return item.status == 'COMPLETED';
                });
                this.data = filtered;
            } else {
                this.getData();
            }
        },
        filterProgress(e) {
            this.data = this.dataBackup;
            var filtered = this.data.filter(function (item) {
                // return if same with e
                return item.task ? item.task.task == e : false;
            });
            console.log(this.data)
            this.data = filtered;
        }
    },
    created() {
        this.getData();
    }
};
</script>
