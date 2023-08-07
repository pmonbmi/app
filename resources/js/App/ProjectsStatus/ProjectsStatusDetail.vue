<template>
    <div class="page-content mt-4">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-12">
                    <div class="card mt-n4 mx-n4">
                        <div class="">
                            <div class="card-body pb-0 px-4">
                                <div class="row mb-3">
                                    <div class="col-md">
                                        <div class="row align-items-center g-3">
                                            <div class="col-md-auto">
                                                <div class="avatar-md">
                                                    <div class="avatar-title bg-white rounded-circle">
                                                        <img src="/assets/images/brands/slack.png" alt="" class="avatar-xs">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md">
                                                <div>
                                                    <h4 class="fw-bold">{{ data.system_id }}</h4>
                                                    <div class="hstack gap-3 flex-wrap">
                                                        <div>Created Date : <span class="fw-medium">{{
                                                            data.created_at.replace('T', ' ').replace('.000000Z', '')
                                                        }}</span></div>
                                                        <div class="vr"></div>
                                                        <div>Last Update : <span class="fw-medium">{{
                                                            data.updated_at.replace('T', ' ').replace('.000000Z', '')
                                                        }}</span></div>
                                                        <div class="vr"></div>
                                                        <div>
                                                            Status :
                                                            <span class="badge bg-warning fs-11"
                                                                v-if="data.status == 'PENDING'">In Progress</span>
                                                            <span class="badge bg-success fs-11"
                                                                v-if="data.status == 'COMPLETED'">Completed</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link text-body active fw-semibold" data-bs-toggle="tab"
                                            href="#project-overview" role="tab">
                                            Overview
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link text-body fw-semibold" data-bs-toggle="tab"
                                            href="#project-documents" role="tab">
                                            Task To-Do
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link text-body fw-semibold" data-bs-toggle="tab" href="#project-team"
                                            role="tab">
                                            Assignment
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link text-body fw-semibold" data-bs-toggle="tab"
                                            href="#project-report" role="tab">
                                            Report
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <!-- end card body -->
                        </div>
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="tab-content text-muted">
                        <div class="tab-pane fade show active" id="project-overview" role="tabpanel">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="card bg-light overflow-hidden shadow-none">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-0"><b class="text-primary">{{ data.progress
                                                                }}%</b> Project
                                                                    in progress...</h6>
                                                            </div>
                                                            <div class="flex-shrink-0">
                                                                <h6 class="mb-0">{{
                                                                    task_left
                                                                }} Task left</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="progress bg-soft-primary rounded-0 custom-progress animated-progress">
                                                        <div class="progress-bar bg-primary" role="progressbar" :style="{
                                                                    width: data.progress + '%'
                                                                }" aria-valuenow="60" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-muted">
                                                        <span v-for="(item, index) in data.data">
                                                            <!-- looping key and value -->
                                                            <div class="row">
                                                                <!-- half data -->
                                                                <div class="col-lg-12 col-sm-12">
                                                                    <div>
                                                                        <p class="mb-0 text-uppercase fw-medium">{{ index }}
                                                                            :</p>
                                                                        <h5 class="fs-14 mb-2">{{ item }}</h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <!-- -6.2293796,106.6647036,11z -->
                                                    <div class="openstreetmap">
                                                        <l-map style="height: 550px" :zoom="zoom" :center="center">
                                                            <l-tile-layer :url="url" :attribution="attribution"></l-tile-layer>
                                                            <l-marker v-for="(location, index) in locations" :lat-lng="location.position"
                                                                v-bind:key="index">
                                                                <l-popup :content="location.name"></l-popup>
                                                            </l-marker>
                                                        </l-map>
                                                    </div>
                                                </div>
                                                <div class="pt-3 border-top border-top-dashed mt-4">
                                                    <div class="row">

                                                        <div class="col-lg-3 col-sm-6">
                                                            <div>
                                                                <p class="mb-2 text-uppercase fw-medium">Created
                                                                    Date :</p>
                                                                <h5 class="fs-14 mb-0">{{ data.created_at.replace('T',
                                                                    '').replace('.000000Z', '') }}</h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-sm-6">
                                                            <div>
                                                                <p class="mb-2 text-uppercase fw-medium">Last Update
                                                                    :</p>
                                                                <h5 class="fs-14 mb-0">{{ data.created_at.replace('T',
                                                                    '').replace('.000000Z', '') }}</h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-sm-6">
                                                            <div>
                                                                <p class="mb-2 text-uppercase fw-medium">Status :
                                                                </p>
                                                                <div class="badge bg-warning fs-11"
                                                                    v-if="data.status == 'PENDING'">In Progress
                                                                </div>
                                                                <div class="badge bg-success fs-11"
                                                                    v-if="data.status == 'COMPLETED'">Completed
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card body -->
                                    </div>
                                    <!-- end card -->
                                </div>

                                <!-- ene col -->
                            </div>
                            <!-- end row -->
                        </div>
                        <!-- end tab pane -->
                        <div class="tab-pane fade" id="project-documents" role="tabpanel">
                            <div class="card" v-if="data.id_project == 1">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-4">
                                        <h5 class="card-title flex-grow-1">Task (SITAC)</h5>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="table-responsive table-card">
                                                <table class="table table-borderless align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th scope="col">No.</th>
                                                            <th scope="col">Milestone</th>
                                                            <th scope="col">To-do</th>
                                                            <th scope="col">Plan Date</th>
                                                            <th scope="col">Actual Date</th>
                                                            <th scope="col">Days</th>
                                                            <th scope="col">Attachment</th>
                                                            <th scope="col">Upload Date</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Approval</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(item, index) in data.task" :key="index"
                                                            v-if="item.category == 'sitac'">
                                                            <td>{{ index + 1 }}.</td>
                                                            <td>{{ item.milestone }}</td>
                                                            <td>{{ item.task }}</td>
                                                            <td>
                                                                <input type="date" class="form-control"
                                                                    :value="item.plan_date"
                                                                    @change="updatePlan($event.target.value, item.id)" disabled>
                                                            </td>
                                                            <td>{{ (item.actual_date ? item.actual_date : '-') }}</td>
                                                            <td>
                                                                {{
                                                                    // days count from plan_date - actual_date
                                                                    (item.plan_date && item.actual_date ?
                                                                        Math.floor((new Date(item.actual_date) - new
                                                                            Date(item.plan_date)) / (1000 * 60 * 60 * 24)) :
                                                                        '-'
                                                                    )
                                                                }}
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center"
                                                                    v-if="item.attachment">
                                                                    <div class="avatar-sm">
                                                                        <div
                                                                            class="avatar-title bg-light text-secondary rounded fs-24">
                                                                            <i class="ri-folder-zip-line"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3 flex-grow-1">
                                                                        <h5 class="fs-13 mb-0"><a href="javascript:void(0)"
                                                                                class="text-dark">{{ (item.attachment.length
                                                                                    > 20 ? item.attachment.substring(0, 20) +
                                                                                '...' : item.attachment) }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                                <div v-if="!item.attachment" class="text-muted">
                                                                    <i>(No Attachment Found)</i>
                                                                </div>
                                                            </td>
                                                            <td>{{ (item.upload_date ? item.upload_date : '-') }}</td>
                                                            <td>
                                                                <span class="text-dark" v-if="item.status == 'WAITING'"><i
                                                                        class="bx bx-info-circle"></i> Waiting</span>
                                                                <span class="text-warning"
                                                                    v-if="item.status == 'INPROGRESS'"><i
                                                                        class="bx bx-info-circle"></i> In Progress</span>
                                                                <span class="text-success"
                                                                    v-if="item.status == 'COMPLETED'"><i
                                                                        class="bx bx-check-circle"></i> Completed</span>
                                                                <span class="text-danger"
                                                                    v-if="item.status == 'DECLINED'"><i
                                                                        class="bx bx-x-circle"></i> Declined</span>
                                                            </td>
                                                            <td>
                                                                <button v-if="item.attachment" class="btn btn-sm btn-light"
                                                                    @click="preDecline(item.id, item)"
                                                                    data-bs-target="#previewModal" data-bs-toggle="modal"><i
                                                                        class="ri-eye-fill align-middle"></i>
                                                                    Preview</button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-4 mt-5" v-if="is_colo == 0">
                                        <h5 class="card-title flex-grow-1">Task (CME)</h5>
                                    </div>
                                    <div class="d-flex align-items-center mb-4 mt-5" v-if="is_colo == 1">
                                        <h5 class="card-title flex-grow-1">Task (COLOCATION)</h5>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="table-responsive table-card">
                                                <table class="table table-borderless align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th scope="col">No.</th>
                                                            <th scope="col">Milestone</th>
                                                            <th scope="col">To-do</th>
                                                            <th scope="col">Plan Date</th>
                                                            <th scope="col">Actual Date</th>
                                                            <th scope="col">Days</th>
                                                            <th scope="col">Attachment</th>
                                                            <th scope="col">Upload Date</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Approval</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody v-if="is_colo == 1">
                                                        <tr v-for="(item, index) in data.task" :key="index"
                                                            v-if="item.category == 'colocation'">
                                                            <td>{{ index + 1 }}.</td>
                                                            <td>{{ item.milestone }}</td>
                                                            <td>{{ item.task }}</td>
                                                            <td>
                                                                <input type="date" class="form-control"
                                                                    :value="item.plan_date"
                                                                    @change="updatePlan($event.target.value, item.id)" disabled>
                                                            </td>
                                                            <td>{{ (item.actual_date ? item.actual_date : '-') }}</td>
                                                            <td>
                                                                {{
                                                                    // days count from plan_date - actual_date
                                                                    (item.plan_date && item.actual_date ?
                                                                        Math.floor((new Date(item.actual_date) - new
                                                                            Date(item.plan_date)) / (1000 * 60 * 60 * 24)) :
                                                                        '-'
                                                                    )
                                                                }}
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center"
                                                                    v-if="item.attachment">
                                                                    <div class="avatar-sm">
                                                                        <div
                                                                            class="avatar-title bg-light text-secondary rounded fs-24">
                                                                            <i class="ri-folder-zip-line"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3 flex-grow-1">
                                                                        <h5 class="fs-13 mb-0"><a href="javascript:void(0)"
                                                                                class="text-dark">{{ (item.attachment.length
                                                                                    > 20 ? item.attachment.substring(0, 20) +
                                                                                '...' : item.attachment) }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                                <div v-if="!item.attachment" class="text-muted">
                                                                    <i>(No Attachment Found)</i>
                                                                </div>
                                                            </td>
                                                            <td>{{ (item.upload_date ? item.upload_date : '-') }}</td>
                                                            <td>
                                                                <span class="text-dark" v-if="item.status == 'WAITING'"><i
                                                                        class="bx bx-info-circle"></i> Waiting</span>
                                                                <span class="text-warning"
                                                                    v-if="item.status == 'INPROGRESS'"><i
                                                                        class="bx bx-info-circle"></i> In Progress</span>
                                                                <span class="text-success"
                                                                    v-if="item.status == 'COMPLETED'"><i
                                                                        class="bx bx-check-circle"></i> Completed</span>
                                                                <span class="text-danger"
                                                                    v-if="item.status == 'DECLINED'"><i
                                                                        class="bx bx-x-circle"></i> Declined</span>
                                                            </td>
                                                            <td>
                                                                <button v-if="item.attachment" class="btn btn-sm btn-light"
                                                                    @click="preDecline(item.id, item)"
                                                                    data-bs-target="#previewModal" data-bs-toggle="modal"><i
                                                                        class="ri-eye-fill align-middle"></i>
                                                                    Preview</button>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tbody v-if="is_colo == 0">
                                                        <tr v-for="(item, index) in data.task" :key="index"
                                                            v-if="item.category == 'cme'">
                                                            <td>{{ index + 1 }}.</td>
                                                            <td>{{ item.milestone }}</td>
                                                            <td>{{ item.task }}</td>
                                                            <td>
                                                                <input type="date" class="form-control"
                                                                    :value="item.plan_date"
                                                                    @change="updatePlan($event.target.value, item.id)" disabled>
                                                            </td>
                                                            <td>{{ (item.actual_date ? item.actual_date : '-') }}</td>
                                                            <td>
                                                                {{
                                                                    // days count from plan_date - actual_date
                                                                    (item.plan_date && item.actual_date ?
                                                                        Math.floor((new Date(item.actual_date) - new
                                                                            Date(item.plan_date)) / (1000 * 60 * 60 * 24)) :
                                                                        '-'
                                                                    )
                                                                }}
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center"
                                                                    v-if="item.attachment">
                                                                    <div class="avatar-sm">
                                                                        <div
                                                                            class="avatar-title bg-light text-secondary rounded fs-24">
                                                                            <i class="ri-folder-zip-line"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3 flex-grow-1">
                                                                        <h5 class="fs-13 mb-0"><a href="javascript:void(0)"
                                                                                class="text-dark">{{ (item.attachment.length
                                                                                    > 20 ? item.attachment.substring(0, 20) +
                                                                                '...' : item.attachment) }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                                <div v-if="!item.attachment" class="text-muted">
                                                                    <i>(No Attachment Found)</i>
                                                                </div>
                                                            </td>
                                                            <td>{{ (item.upload_date ? item.upload_date : '-') }}</td>
                                                            <td>
                                                                <span class="text-dark" v-if="item.status == 'WAITING'"><i
                                                                        class="bx bx-info-circle"></i> Waiting</span>
                                                                <span class="text-warning"
                                                                    v-if="item.status == 'INPROGRESS'"><i
                                                                        class="bx bx-info-circle"></i> In Progress</span>
                                                                <span class="text-success"
                                                                    v-if="item.status == 'COMPLETED'"><i
                                                                        class="bx bx-check-circle"></i> Completed</span>
                                                                <span class="text-danger"
                                                                    v-if="item.status == 'DECLINED'"><i
                                                                        class="bx bx-x-circle"></i> Declined</span>
                                                            </td>
                                                            <td>
                                                                <button v-if="item.attachment" class="btn btn-sm btn-light"
                                                                    @click="preDecline(item.id, item)"
                                                                    data-bs-target="#previewModal" data-bs-toggle="modal"><i
                                                                        class="ri-eye-fill align-middle"></i>
                                                                    Preview</button>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>                                            
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card" v-if="data.id_project == 2">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-4">
                                        <h5 class="card-title flex-grow-1">Task To-Do</h5>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="table-responsive table-card">
                                                <table class="table table-borderless align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th scope="col">No.</th>
                                                            <th scope="col">Milestone</th>
                                                            <th scope="col">To-do</th>
                                                            <th scope="col">Plan Date</th>
                                                            <th scope="col">Actual Date</th>
                                                            <th scope="col">Days</th>
                                                            <th scope="col">Attachment</th>
                                                            <th scope="col">Upload Date</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Approval</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(item, index) in data.task" :key="index">
                                                            <td>{{ index + 1 }}.</td>
                                                            <td>{{ item.milestone }}</td>
                                                            <td>{{ item.task }}</td>
                                                            <td>
                                                                <input type="date" class="form-control"
                                                                    :value="item.plan_date"
                                                                    @change="updatePlan($event.target.value, item.id)" disabled>
                                                            </td>
                                                            <td>{{ (item.actual_date ? item.actual_date : '-') }}</td>
                                                            <td>
                                                                {{
                                                                    // days count from plan_date - actual_date
                                                                    (item.plan_date && item.actual_date ?
                                                                        Math.floor((new Date(item.actual_date) - new
                                                                            Date(item.plan_date)) / (1000 * 60 * 60 * 24)) :
                                                                        '-'
                                                                    )
                                                                }}
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center"
                                                                    v-if="item.attachment">
                                                                    <div class="avatar-sm">
                                                                        <div
                                                                            class="avatar-title bg-light text-secondary rounded fs-24">
                                                                            <i class="ri-folder-zip-line"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3 flex-grow-1">
                                                                        <h5 class="fs-13 mb-0"><a href="javascript:void(0)"
                                                                                class="text-dark">{{ (item.attachment.length
                                                                                    > 20 ? item.attachment.substring(0, 20) +
                                                                                '...' : item.attachment) }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                                <div v-if="!item.attachment" class="text-muted">
                                                                    <i>(No Attachment Found)</i>
                                                                </div>
                                                            </td>
                                                            <td>{{ (item.upload_date ? item.upload_date : '-') }}</td>
                                                            <td>
                                                                <span class="text-dark" v-if="item.status == 'WAITING'"><i
                                                                        class="bx bx-info-circle"></i> Waiting</span>
                                                                <span class="text-warning"
                                                                    v-if="item.status == 'INPROGRESS'"><i
                                                                        class="bx bx-info-circle"></i> In Progress</span>
                                                                <span class="text-success"
                                                                    v-if="item.status == 'COMPLETED'"><i
                                                                        class="bx bx-check-circle"></i> Completed</span>
                                                                <span class="text-danger"
                                                                    v-if="item.status == 'DECLINED'"><i
                                                                        class="bx bx-x-circle"></i> Declined</span>
                                                            </td>
                                                            <td>
                                                                <button v-if="item.attachment" class="btn btn-sm btn-light"
                                                                    @click="preDecline(item.id, item)"
                                                                    data-bs-target="#previewModal" data-bs-toggle="modal"><i
                                                                        class="ri-eye-fill align-middle"></i>
                                                                    Preview</button>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>                        </div>
                        <!-- end tab pane -->
                        <div class="tab-pane fade" id="project-activities" role="tabpanel">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Activities</h5>
                                    <div class="acitivity-timeline py-3">
                                        <div class="acitivity-item d-flex">
                                            <div class="flex-shrink-0">
                                                <img src="assets/images/users/avatar-1.jpg" alt=""
                                                    class="avatar-xs rounded-circle acitivity-avatar" />
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">Oliver Phillips <span
                                                        class="badge bg-soft-primary text-primary align-middle">New</span>
                                                </h6>
                                                <p class="text-muted mb-2">We talked about a project on linkedin.</p>
                                                <small class="mb-0 text-muted">Today</small>
                                            </div>
                                        </div>
                                        <div class="acitivity-item py-3 d-flex">
                                            <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                                                <div class="avatar-title bg-soft-success text-success rounded-circle">
                                                    N
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">Nancy Martino <span
                                                        class="badge bg-soft-secondary text-secondary align-middle">In
                                                        Progress</span></h6>
                                                <p class="text-muted mb-2"><i
                                                        class="ri-file-text-line align-middle ms-2"></i> Create new project
                                                    Buildng product</p>
                                                <div class="avatar-group mb-2">
                                                    <a href="javascript: void(0);" class="avatar-group-item"
                                                        data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                        data-bs-original-title="Christi">
                                                        <img src="assets/images/users/avatar-4.jpg" alt=""
                                                            class="rounded-circle avatar-xs" />
                                                    </a>
                                                    <a href="javascript: void(0);" class="avatar-group-item"
                                                        data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                        data-bs-original-title="Frank Hook">
                                                        <img src="assets/images/users/avatar-3.jpg" alt=""
                                                            class="rounded-circle avatar-xs" />
                                                    </a>
                                                    <a href="javascript: void(0);" class="avatar-group-item"
                                                        data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                        data-bs-original-title=" Ruby">
                                                        <div class="avatar-xs">
                                                            <div class="avatar-title rounded-circle bg-light text-primary">
                                                                R
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <a href="javascript: void(0);" class="avatar-group-item"
                                                        data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                        data-bs-original-title="more">
                                                        <div class="avatar-xs">
                                                            <div class="avatar-title rounded-circle">
                                                                2+
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <small class="mb-0 text-muted">Yesterday</small>
                                            </div>
                                        </div>
                                        <div class="acitivity-item py-3 d-flex">
                                            <div class="flex-shrink-0">
                                                <img src="assets/images/users/avatar-2.jpg" alt=""
                                                    class="avatar-xs rounded-circle acitivity-avatar" />
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">Natasha Carey <span
                                                        class="badge bg-soft-success text-success align-middle">Completed</span>
                                                </h6>
                                                <p class="text-muted mb-2">Adding a new event with attachments</p>
                                                <div class="row">
                                                    <div class="col-xxl-4">
                                                        <div class="row border border-dashed gx-2 p-2 mb-2">
                                                            <div class="col-4">
                                                                <img src="assets/images/small/img-2.jpg" alt=""
                                                                    class="img-fluid rounded" />
                                                            </div>
                                                            <!--end col-->
                                                            <div class="col-4">
                                                                <img src="assets/images/small/img-3.jpg" alt=""
                                                                    class="img-fluid rounded" />
                                                            </div>
                                                            <!--end col-->
                                                            <div class="col-4">
                                                                <img src="assets/images/small/img-4.jpg" alt=""
                                                                    class="img-fluid rounded" />
                                                            </div>
                                                            <!--end col-->
                                                        </div>
                                                        <!--end row-->
                                                    </div>
                                                </div>
                                                <small class="mb-0 text-muted">25 Nov</small>
                                            </div>
                                        </div>
                                        <div class="acitivity-item py-3 d-flex">
                                            <div class="flex-shrink-0">
                                                <img src="assets/images/users/avatar-6.jpg" alt=""
                                                    class="avatar-xs rounded-circle acitivity-avatar" />
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">Bethany Johnson</h6>
                                                <p class="text-muted mb-2">added a new member to velzon dashboard</p>
                                                <small class="mb-0 text-muted">19 Nov</small>
                                            </div>
                                        </div>
                                        <div class="acitivity-item py-3 d-flex">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-xs acitivity-avatar">
                                                    <div class="avatar-title rounded-circle bg-soft-danger text-danger">
                                                        <i class="ri-shopping-bag-line"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">Your order is placed <span
                                                        class="badge bg-soft-danger text-danger align-middle ms-1">Out of
                                                        Delivery</span></h6>
                                                <p class="text-muted mb-2">These customers can rest assured their order has
                                                    been placed.</p>
                                                <small class="mb-0 text-muted">16 Nov</small>
                                            </div>
                                        </div>
                                        <div class="acitivity-item py-3 d-flex">
                                            <div class="flex-shrink-0">
                                                <img src="assets/images/users/avatar-7.jpg" alt=""
                                                    class="avatar-xs rounded-circle acitivity-avatar" />
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">Lewis Pratt</h6>
                                                <p class="text-muted mb-2">They all have something to say beyond the words
                                                    on the page. They can come across as casual or neutral, exotic or
                                                    graphic. </p>
                                                <small class="mb-0 text-muted">22 Oct</small>
                                            </div>
                                        </div>
                                        <div class="acitivity-item py-3 d-flex">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-xs acitivity-avatar">
                                                    <div class="avatar-title rounded-circle bg-soft-info text-info">
                                                        <i class="ri-line-chart-line"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">Monthly sales report</h6>
                                                <p class="text-muted mb-2"><span class="text-danger">2 days left</span>
                                                    notification to submit the monthly sales report. <a
                                                        href="javascript:void(0);"
                                                        class="link-warning text-decoration-underline">Reports Builder</a>
                                                </p>
                                                <small class="mb-0 text-muted">15 Oct</small>
                                            </div>
                                        </div>
                                        <div class="acitivity-item d-flex">
                                            <div class="flex-shrink-0">
                                                <img src="assets/images/users/avatar-8.jpg" alt=""
                                                    class="avatar-xs rounded-circle acitivity-avatar" />
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">New ticket received <span
                                                        class="badge bg-soft-success text-success align-middle">Completed</span>
                                                </h6>
                                                <p class="text-muted mb-2">User <span class="text-secondary">Erica245</span>
                                                    submitted a ticket.</p>
                                                <small class="mb-0 text-muted">26 Aug</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end card-body-->
                            </div>
                            <!--end card-->
                        </div>
                        <!-- end tab pane -->
                        <div class="tab-pane fade" id="project-team" role="tabpanel">
                            <div class="team-list list-view-filter" v-if="data.owner">
                                <div class="card team-box">
                                    <div class="card-body px-4">
                                        <div class="row align-items-center team-row">
                                            <div class="col-lg-4">
                                                <div class="team-profile-img">
                                                    <div class="avatar-lg img-thumbnail rounded-circle">
                                                        <i
                                                            class="ri-user-line avatar-title font-size-24 text-white rounded-circle bg-danger"></i>
                                                    </div>
                                                    <div class="team-content">
                                                        <a href="#" class="d-block">
                                                            <h5 class="fs-15 mb-1">{{ data.owner.fullname }} ({{
                                                                data.owner.username }})</h5>
                                                        </a>
                                                        <p class="text-muted mb-0">Owner (Waspang)</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="row text-muted text-center">
                                                    <div class="col-6 border-end border-end-dashed">
                                                        <h5 class="fs-15 mb-1">
                                                            2023, Mon, 12:30 PM
                                                        </h5>
                                                        <p class="text-muted mb-0">Last Active</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <h5 class="fs-15 mb-1">1</h5>
                                                        <p class="text-muted mb-0">Projects</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <!-- <button type="button" class="btn btn-light btn-block btn-sm"><i
                                                        class="bx bx-edit"></i> Ganti Owner</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="team-list list-view-filter" v-if="data.owner_sitac">
                                <div class="card team-box">
                                    <div class="card-body px-4">
                                        <div class="row align-items-center team-row">
                                            <div class="col-lg-4">
                                                <div class="team-profile-img">
                                                    <div class="avatar-lg img-thumbnail rounded-circle">
                                                        <i
                                                            class="ri-user-line avatar-title font-size-24 text-white rounded-circle bg-danger"></i>
                                                    </div>
                                                    <div class="team-content">
                                                        <a href="#" class="d-block">
                                                            <h5 class="fs-15 mb-1">{{ data.owner_sitac.fullname }} ({{
                                                                data.owner_sitac.username }})</h5>
                                                        </a>
                                                        <p class="text-muted mb-0">(SITAC) - Owner (Waspang)</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="row text-muted text-center">
                                                    <div class="col-6 border-end border-end-dashed">
                                                        <h5 class="fs-15 mb-1">
                                                            2023, Mon, 12:30 PM
                                                        </h5>
                                                        <p class="text-muted mb-0">Last Active</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <h5 class="fs-15 mb-1">1</h5>
                                                        <p class="text-muted mb-0">Projects</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <!-- <button type="button" class="btn btn-light btn-block btn-sm"><i
                                                        class="bx bx-edit"></i> Ganti Owner</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="team-list list-view-filter" v-if="data.owner_cme">
                                <div class="card team-box">
                                    <div class="card-body px-4">
                                        <div class="row align-items-center team-row">
                                            <div class="col-lg-4">
                                                <div class="team-profile-img">
                                                    <div class="avatar-lg img-thumbnail rounded-circle">
                                                        <i
                                                            class="ri-user-line avatar-title font-size-24 text-white rounded-circle bg-danger"></i>
                                                    </div>
                                                    <div class="team-content">
                                                        <a href="#" class="d-block">
                                                            <h5 class="fs-15 mb-1">{{ data.owner_cme.fullname }} ({{
                                                                data.owner_cme.username }})</h5>
                                                        </a>
                                                        <p class="text-muted mb-0">(CME) - Owner (Waspang)</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="row text-muted text-center">
                                                    <div class="col-6 border-end border-end-dashed">
                                                        <h5 class="fs-15 mb-1">
                                                            2023, Mon, 12:30 PM
                                                        </h5>
                                                        <p class="text-muted mb-0">Last Active</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <h5 class="fs-15 mb-1">1</h5>
                                                        <p class="text-muted mb-0">Projects</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <!-- <button type="button" class="btn btn-light btn-block btn-sm"><i
                                                        class="bx bx-edit"></i> Ganti Owner</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="team-list list-view-filter" v-if="data.subcon">
                                <div class="card team-box">
                                    <div class="card-body px-4">
                                        <div class="row align-items-center team-row">
                                            <div class="col-lg-4 col">
                                                <div class="team-profile-img">
                                                    <div class="avatar-lg img-thumbnail rounded-circle">
                                                        <i
                                                            class="ri-user-line avatar-title font-size-24 text-white rounded-circle bg-info"></i>
                                                    </div>
                                                    <div class="team-content">
                                                        <a href="#" class="d-block">
                                                            <h5 class="fs-15 mb-1">{{ data.subcon.fullname }} ({{
                                                                data.subcon.username }})</h5>
                                                        </a>
                                                        <p class="text-muted mb-0">Subcon</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="row text-muted text-center">
                                                    <div class="col-6 border-end border-end-dashed">
                                                        <h5 class="fs-15 mb-1">
                                                            2023, Mon, 12:30 PM
                                                        </h5>
                                                        <p class="text-muted mb-0">Last Active</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <h5 class="fs-15 mb-1">1</h5>
                                                        <p class="text-muted mb-0">Projects</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <!-- <button type="button" class="btn btn-light btn-block btn-sm"><i
                                                        class="bx bx-edit"></i> Ganti Owner</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end card-->
                            </div>
                            <div class="team-list list-view-filter" v-if="data.subcon_sitac">
                                <div class="card team-box">
                                    <div class="card-body px-4">
                                        <div class="row align-items-center team-row">
                                            <div class="col-lg-4 col">
                                                <div class="team-profile-img">
                                                    <div class="avatar-lg img-thumbnail rounded-circle">
                                                        <i
                                                            class="ri-user-line avatar-title font-size-24 text-white rounded-circle bg-info"></i>
                                                    </div>
                                                    <div class="team-content">
                                                        <a href="#" class="d-block">
                                                            <h5 class="fs-15 mb-1">{{ data.subcon_sitac.fullname }} ({{
                                                                data.subcon_sitac.username }})</h5>
                                                        </a>
                                                        <p class="text-muted mb-0">(SITAC) - Subcon</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="row text-muted text-center">
                                                    <div class="col-6 border-end border-end-dashed">
                                                        <h5 class="fs-15 mb-1">
                                                            2023, Mon, 12:30 PM
                                                        </h5>
                                                        <p class="text-muted mb-0">Last Active</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <h5 class="fs-15 mb-1">1</h5>
                                                        <p class="text-muted mb-0">Projects</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <!-- <button type="button" class="btn btn-light btn-block btn-sm"><i
                                                        class="bx bx-edit"></i> Ganti Owner</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end card-->
                            </div>
                            <div class="team-list list-view-filter" v-if="data.subcon_cme">
                                <div class="card team-box">
                                    <div class="card-body px-4">
                                        <div class="row align-items-center team-row">
                                            <div class="col-lg-4 col">
                                                <div class="team-profile-img">
                                                    <div class="avatar-lg img-thumbnail rounded-circle">
                                                        <i
                                                            class="ri-user-line avatar-title font-size-24 text-white rounded-circle bg-info"></i>
                                                    </div>
                                                    <div class="team-content">
                                                        <a href="#" class="d-block">
                                                            <h5 class="fs-15 mb-1">{{ data.subcon_cme.fullname }} ({{
                                                                data.subcon_cme.username }})</h5>
                                                        </a>
                                                        <p class="text-muted mb-0">(CME) - Subcon</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="row text-muted text-center">
                                                    <div class="col-6 border-end border-end-dashed">
                                                        <h5 class="fs-15 mb-1">
                                                            2023, Mon, 12:30 PM
                                                        </h5>
                                                        <p class="text-muted mb-0">Last Active</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <h5 class="fs-15 mb-1">1</h5>
                                                        <p class="text-muted mb-0">Projects</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <!-- <button type="button" class="btn btn-light btn-block btn-sm"><i
                                                        class="bx bx-edit"></i> Ganti Owner</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end card-->
                            </div>
                            <div class="tab-pane fade" id="project-report" role="tabpanel">
                            </div>
                            <!-- end team list -->
                        </div>
                        <!-- end tab pane -->
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>

        <!-- Modal -->
        <div class="modal fade" id="decline" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Are you sure?</h5>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-12 col-form-label col-form-label">Reason why you decline
                                this</label>
                            <div class="col-sm-12">
                                <textarea class="form-control" id="" cols="10" rows="7"
                                    v-model="declined_reason"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" @click="decline()"
                            :disabled="declined_reason == ''">Submit</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="decline_reason" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Information</h5>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col">Reason Decline</th>
                                        <th scope="col">Decline at</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in decline_list">
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ item.description }}</td>
                                        <td>{{ 
                                        item.created_at.replace('T', ' ').replace('.000000Z', '')
                                        }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Upload New Assignment</h5>
                    </div>
                    <div class="modal-body">
                        <!-- table  -->
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">File Name</th>
                                        <th scope="col">Size</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(file, index) in files" v-if="$refs.upload && !$refs.upload.uploaded">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-image-2-fill" v-if="file.name.includes('.jpg') || file.name.includes('.png') || file.name.includes('.jpeg')"></i>
                                                    <i class="ri-file-word-line" v-if="file.name.includes('.doc') || file.name.includes('.docx') || file.name.includes('.pdf') || file.name.includes('.xls') || file.name.includes('.xlsx') || file.name.includes('.ppt') || file.name.includes('.pptx')"></i>
                                                </div>
                                            </div>
                                            <div class="ms-3 flex-grow-1">
                                                <h5 class="fs-13 mb-0"><a href="javascript:void(0)" class="text-dark">{{ file.name }}</a>
                                                </h5>
                                            </div>
                                        </div>
                                        <td>{{ 
                                            file.size > 1024 ? file.size > 1048576 ? (file.size / 1048576).toFixed(2) + ' MB' : (file.size / 1024).toFixed(2) + ' KB' : file.size + ' B'
                                        }}</td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm"
                                                @click="removeFile(index)"><i class="ri-delete-bin-7-line"></i></button>
                                        </td>
                                    </tr>
                                    <tr v-if="$refs.upload && $refs.upload.uploaded">
                                        <td colspan="3" class="text-center">No file selected</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                        <file-upload class="btn btn-sm btn-primary" ref="upload" v-model="files"
                            post-action="/api/task/upload-task-attachment" :multiple="true" :drop="true"
                            :extensions="['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']"
                            :data="{ _token: csrf_token, task_id: ids, system_id: data.system_id, id_project: data.id_project }"
                            @input-file="inputFile" @input-filter="inputFilter">Upload File</file-upload>
                        <button class="btn btn-sm btn-primary" v-show="!$refs.upload || !$refs.upload.active"
                            @click.prevent="$refs.upload.active = true" type="button">Start upload</button>
                        <button class="btn btn-sm btn-primary" v-show="$refs.upload && $refs.upload.active"
                            @click.prevent="$refs.upload.active = false" type="button">Stop upload</button>

                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Preview Assignment Task</h5>
                        <!-- close -->
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- table  -->
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">File Name</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in selected_task.attachment" :key="index">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-image-2-fill" v-if="item.includes('.jpg') || item.includes('.png') || item.includes('.jpeg')"></i>
                                                    <i class="ri-file-word-line" v-if="item.includes('.doc') || item.includes('.docx') || item.includes('.pdf') || item.includes('.xls') || item.includes('.xlsx') || item.includes('.ppt') || item.includes('.pptx')"></i>
                                                </div>
                                            </div>
                                            <div class="ms-3 flex-grow-1">
                                                <h5 class="fs-13 mb-0"><a href="javascript:void(0)" class="text-dark">{{ item }}</a>
                                                </h5>
                                            </div>
                                        </div>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-primary" @click="viewFile()"><i class="ri-eye-line"></i></a>
                                            <a :href="'/project/' + (selected_task.data.id_project == 1 ? 'tower' : 'fiber') + '/' + selected_task.data.system_id + '/' + selected_task.data.milestone + '/' + item" target="_blank" class="btn btn-sm btn-primary"><i class="ri-download-line"></i></a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- container-fluid -->
    </div>
</template>
<script>
import Task from '../../Api/Task/Task';
import VueUploadComponent from 'vue-upload-component'
import 'viewerjs/dist/viewer.css'
import VueViewer from 'v-viewer'
import Vue from 'vue'
Vue.use(VueViewer)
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
    name: "TasksDetail",
    data() {
        return {
            msg: "Welcome to Your Vue.js App",
            data: [],
            files: [],
            decline_list: [],
            csrf_token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            declined_reason: '',
            is_colo: 0,
            ids: '',
            selected_task: '',
            markers: [
                {
                    position: [-6.2293796, 106.6647036],
                    popup: "Charing Cross",
                }
            ],
            task_left: 0,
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
                { name: 'Jakarta', position: [-6.1753924, 106.8271528] }
            ],
        };
    },
    components: {
        'file-upload': VueUploadComponent,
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
        viewFile() {
            if (this.selected_task.data.id_project == 1) {
                var type = 'tower';
            }else{
                var type = 'fiber';
            }
            var image = []
            this.selected_task.attachment.forEach(element => {
                // if (element.type == 'image') {
                image.push(`/project/${type}/${this.selected_task.data.system_id}/${this.selected_task.data.milestone}/${element}`)
                // }
            });
            console.log(image)
            this.$viewerApi({
                images: image
            });
        },
        removeFile(index) {
            this.files.splice(index, 1)
        },
        inputFile: function (newFile, oldFile) {
            if (newFile && oldFile && !newFile.active && oldFile.active) {
                // Get response data
                console.log('response', newFile.response)
                if (newFile.xhr) {
                    //  Get the response status code
                    console.log('status', newFile.xhr.status)
                    $('#uploadModal').modal('hide');
                    this.getData(this.$route.params.id);

                }
            }
        },
        inputFilter: function (newFile, oldFile, prevent) {
            if (newFile && !oldFile) {
                // Filter non-image file
                if (!/\.(jpg|jpeg|png|gif|pdf|doc|docx|xls|xlsx|ppt|pptx)$/i.test(newFile.name)) {
                    this.$refs.upload.active = false
                    this.$refs.upload.active = true
                    alert('Your upload file is not valid. Only JPG, PNG, GIF, PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX files are allowed.')
                    return prevent()
                }
            }

            // Create a blob field
            newFile.blob = ''
            let URL = window.URL || window.webkitURL
            if (URL && URL.createObjectURL) {
                newFile.blob = URL.createObjectURL(newFile.file)
            }
        },
        getData(id) {
            Task.detail(id).then((response) => {
                this.data = response.data;
                // count this.data where data.task.status != COMPLETED
                this.task_left = 0;
                this.data.task.forEach(item => {
                    if (item.status != 'COMPLETED') {
                        this.task_left++;
                    }
                });
                var dataa = this.data.task
                this.is_colo = dataa.reverse()[0].active
                // reverse back
                this.data.task = dataa.reverse()
                if (this.data.id_project == 1) {
                    var type = 'Tower';
                }else{
                    var type = 'Fiber';
                }
                this.center = [this.data.data.lat, this.data.data.long]
                this.locations = [
                    { name: type+' - '+this.data.system_id+' - '+(this.data.data.site_name ? this.data.data.site_name : this.data.data.site_name_final), position: [this.data.data.lat, this.data.data.long] }
                ]
                console.log(this.markers)
            });
        },
        accept(id) {
            Task.accept(id).then((response) => {
                this.getData(this.$route.params.id);
            });
        },
        preview(data) {
            this.decline_list = data.decline;
            $('#decline_reason').modal('show')
        },
        preDecline(id, data = '') {
            this.files = [];
            if (data) {
                this.selected_task = {
                    data: data,
                    // remove last array
                    attachment: data.attachment.split(',').slice(0, -1)
                }
                console.log(this.selected_task)
            }
            this.ids = id
        },
        decline() {
            Task.decline(this.ids, this.declined_reason).then((response) => {
                this.getData(this.$route.params.id);
                $('#decline').modal('hide');
            });
        },
        updatePlan(value, id) {
            Task.updatePlan(value, id).then((response) => {
                this.getData(this.$route.params.id);
            });
        },
    },
    created() {
        this.getData(this.$route.params.id);
    },
};
</script>
