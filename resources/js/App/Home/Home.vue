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
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto">
                                    <VueDatePicker v-model="date" class="mb-3" @input="getData()" format="YYYY" min-date="1980"
                                        type="year" max-date="2024">
                                        <template #activator="{ date }">
                                            <button class="btn btn-primary" ref="activator" style="background-color: #577bc4;">
                                                <i class=" bx bx-calendar"></i> {{ date }}
                                            </button>
                                        </template>
                                    </VueDatePicker>
                                </div>
                                <div class="col-2">
                                    <multiselect v-model="pm_select" :options="pm" placeholder="Please Select PM"
                                    @input="onInputSingle($event)"
                                    ></multiselect>
                                </div>
                                <div class="col-2">
                                    <multiselect v-model="status_select" :options="status_close" placeholder="Please Select Status"
                                    @input="onInputSingle2($event)"
                                    ></multiselect>
                                </div>
                            </div>
                            <ul class="nav nav-tabs nav-border-top nav-border-top-primary mb-3 mt-3" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#all" role="tab"
                                        aria-selected="false" tabindex="-1" @click="getData('', '2023')">
                                        All
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" v-for="(item, index) in tp">
                                    <a class="nav-link" data-bs-toggle="tab" href="#all" role="tab" aria-selected="true"
                                        @click="getData(item, '2023')">
                                        {{ item }}
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content text-muted">
                                <div class="tab-pane active show" id="all" role="tabpanel">
                                    <h4 class="card-title mb-0 flex-grow-1">Tower</h4>
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="card card-animate">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['SITAC'] |
                                                                toCurrency }}</h2>
                                                            <p class="fw-medium text-muted mb-0">SITAC (Category)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="card card-animate">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['CME'] |
                                                                toCurrency }}</h2>
                                                            <p class="fw-medium text-muted mb-0">CME (Category)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="card card-animate">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['COLO'] |
                                                                toCurrency }}</h2>
                                                            <p class="fw-medium text-muted mb-0">COLO (Category)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="card card-animate">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['TURNKEY']
                                                                |
                                                                toCurrency }}</h2>
                                                            <p class="fw-medium text-muted mb-0">TURN KEY (Category)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{
                                                                    info_tp['SCOPE1'] |
                                                                    toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">SAR (Scope)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{
                                                                    info_tp['SCOPE2'] |
                                                                    toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">SITAC (Scope)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{
                                                                    info_tp['SCOPE3'] |
                                                                    toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">COLO (Scope)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{
                                                                    info_tp['SCOPE4'] |
                                                                    toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Add Colo (Scope)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">
                                                                    {{ info_tp['status_site_active'] | toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Site Status (Active)
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">
                                                                    {{ info_tp['status_po_available'] | toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Status PO (Available)
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">
                                                                    {{ info_tp['status_po_not_available'] | toCurrency }}
                                                                </h2>
                                                                <p class="fw-medium text-muted mb-0">Status PO (Not
                                                                    Available)
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['PM1']
                                                                    |
                                                                    toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Yudith (PM)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['PM2']
                                                                    |
                                                                    toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Retno (PM)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['PM3']
                                                                    |
                                                                    toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Rahardiansyah (PM)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['PM4']
                                                                    |
                                                                    toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Azwar (PM)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <h4 class="card-title mb-0 flex-grow-1">Non Tower (Fiber)</h4>
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="card card-animate">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['FO'] |
                                                                toCurrency }}</h2>
                                                            <p class="fw-medium text-muted mb-0">Pengadaan Material FO
                                                                (Scope)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="card card-animate">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['FO1'] |
                                                                toCurrency }}</h2>
                                                            <p class="fw-medium text-muted mb-0">Jasa & Instalasi (Scope)
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="card card-animate">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['FO2'] |
                                                                toCurrency }}</h2>
                                                            <p class="fw-medium text-muted mb-0">Intersite (Scope)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <div class="card card-animate">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['FO3'] |
                                                                toCurrency }}</h2>
                                                            <p class="fw-medium text-muted mb-0">XL (Scope)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">
                                                                    {{ info_tp['status_site_active_fo'] | toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Site Status (Active)
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">
                                                                    {{ info_tp['status_po_available_fo'] | toCurrency }}
                                                                </h2>
                                                                <p class="fw-medium text-muted mb-0">Status PO (Available)
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">
                                                                    {{ info_tp['status_po_not_available_fo'] | toCurrency }}
                                                                </h2>
                                                                <p class="fw-medium text-muted mb-0">Status PO (Not
                                                                    Available)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['FPM1']
                                                                    | toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Adien (PM)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['FPM2']
                                                                    | toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Dedi S (PM)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="card card-animate">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h2 class="mt-4 ff-secondary fw-semibold">{{ info_tp['FPM3']
                                                                    | toCurrency }}</h2>
                                                                <p class="fw-medium text-muted mb-0">Fajar K (PM)</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="tbg" role="tabpanel">
                                    <h6>Use a color palette</h6>
                                    <p class="mb-0">
                                        Opposites attract, and that’s a fact. It’s in our nature to be interested in the
                                        unusual, and that’s why using contrasting colors in <a href="javascript:void(0);"
                                            class="text-decoration-underline"><b>Graphic Design</b></a> is a must. It’s
                                        eye-catching, it makes a statement, it’s impressive graphic design. Increase or
                                        decrease the letter spacing depending on the situation and try, try again until it
                                        looks right, and each letter has the perfect spot of its own.
                                    </p>
                                </div>
                            </div>
                        </div><!-- end card-body -->
                    </div>
                </div>
                <div class="col-9">
                    <div class="card crm-widget">
                        <div class="card-header">
                            Gap Analysis (Tower)
                        </div>
                        <div class="card-body">
                            <apexchart type="bar" width="670" :options="options_tower" :series="series_tower"></apexchart>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">GAP Analysis SITAC CME</h4>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <div class="table-responsive table-card" style="max-height: 340px;">
                                <table class="table table-borderless table-centered align-middle table-nowrap mb-0">
                                    <thead class="text-muted table-light">
                                        <tr>
                                            <th scope="col">Milestone</th>
                                            <th scope="col">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody v-for="(item, index) in table_view" :key="index">
                                        <tr>
                                            <!-- key -->
                                            <td>{{ index }}</td>
                                            <!-- value -->
                                            <td class="text-end">{{ item }}</td>
                                        </tr>
                                    </tbody><!-- end tbody -->
                                    <tfoot>
                                    </tfoot>
                                </table><!-- end table -->
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-6">
                                    Grand Total
                                </div>
                                <div class="col-6 text-end">
                                    <span class="text-end">{{
                                        total_table_view | toCurrency
                                    }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card crm-widget">
                        <div class="card-header">
                            Project Growth / Increased (Tower & Fiber)
                        </div>
                        <div class="card-body">
                            <apexchart type="bar" :options="options_bar" :series="series_bar"></apexchart>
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
                                        v-bind:key="index" :icon="location.name.includes('Tower') ? icon_blue : icon_red">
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
import { VueDatePicker } from '@mathieustan/vue-datepicker';
import { LMap, LTileLayer, LMarker, LPopup } from 'vue2-leaflet';
import L from 'leaflet'
import Multiselect from 'vue-multiselect'
import 'vue-multiselect/dist/vue-multiselect.min.css'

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
            // date with YYYY
            date: '2023',
            options_tower: {
                chart: {
                    type: 'pie',
                },
                labels: ['', ''],
                responsive: [{
                    breakpoint: 480,
                    options: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            },
            series_tower: [44, 55],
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
                    ]
                },
            },
            series_bar: [{
                name: 'Tower',
                data: []
            },
            {
                name: 'Fiber',
                data: []
            }],
            msg: "Welcome to Your Vue.js App",
            pfa: 0,
            pta: 0,
            pt: 0,
            pf: 0,
            ptf: 0,
            pff: 0,
            po_tower: 0,
            pm_select: null,
            info_tp: [],
            pm: [],
            status_select: null,
            status_close: [
                'Open',
                'Close',
            ],
            icon_red: L.icon({
                iconSize: [35, 35],
                iconAnchor: [35, 35],
                popupAnchor: [2, -40],
                // marker from fontawesome
                iconUrl: "/assets/images/marker-red.png",
            }),
            icon_blue: L.icon({
                iconSize: [35, 35],
                iconAnchor: [35, 35],
                popupAnchor: [2, -40],
                // marker from fontawesome
                iconUrl: "/assets/images/marker-blue.png",
            }),
            tp: [],
            po_fiber: 0,
            zoom: 5.4,
            center: [-1.1753924, 114.8271528],
            url: 'http://{s}.tile.osm.org/{z}/{x}/{y}.png',
            attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
                '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
                'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
            id: 'mapbox/streets-v11',
            newLoc: '',
            newLt: 0,
            newLng: 0,
            total_table_view: 0,
            table_view: 0,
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
		Multiselect,
        VueDatePicker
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
		onInputSingle(value) {
            this.getData(null, this.date)
        },
		onInputSingle2(value) {
            this.getData(null, this.date)
        },
        onMapClick(e) {
            this.newLt = e.latlng.lat
            this.newLng = e.latlng.lng
            this.newLoc = 'Location on click: ' + (e.latlng.lat).toFixed(6) + ',' + (e.latlng.lng).toFixed(6)
        },
        getData(tp = null, date = null) {
            if (!date) {
                date = this.date
            }
            Dashboard.getDashboard(tp, date, this.pm_select, this.status_select).then((response) => {
                // response.data.data
                tp = null
                this.pm = response.data.data.pm
                if (tp) {
                    this.info_tp = response.data.data.info_tp;
                } else {
                    this.info_tp = response.data.data.info_tp;
                    this.tp = response.data.data.tp;
                    this.pfa = response.data.data.pfa;
                    this.pta = response.data.data.pta;
                    this.pt = response.data.data.pt;
                    this.pf = response.data.data.pf;
                    this.table_view = response.data.data.gap_analysis
                    // looping key and value for submitting to options_tower and series_tower
                    var key = []
                    var bar = []
                    var value = []
                    this.total_table_view = 0
                    for (const [key_, value_] of Object.entries(response.data.data.gap_analysis)) {
                        key.push(key_)
                        value.push(value_)
                        bar.push({
                            name: key_,
                            data: [value_]
                        })
                        this.total_table_view += value_
                    }
                    this.options_tower = {
                        chart: {
                            id: 'vuechart-example',
                            height: 340,
                            width: '100%',
                        },
                    }
                    this.series_tower = bar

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
                    // check if geo is valid
                    const regexLat = /^(-?[1-8]?\d(?:\.\d{1,18})?|90(?:\.0{1,18})?)$/;
                    const regexLon = /^(-?(?:1[0-7]|[1-9])?\d(?:\.\d{1,18})?|180(?:\.0{1,18})?)$/;

                    function check_lat_lon(lat, lon) {
                        let validLat = regexLat.test(lat);
                        let validLon = regexLon.test(lon);
                        return validLat && validLon;
                    }
                    response.data.data.locations.forEach(loc => {
                        if (check_lat_lon(loc.position[0], loc.position[1])) {
                            this.locations.push(loc)
                        }
                    });
                    console.log(this.locations)
                    // this.locations = response.data.data.locations
                    // re render map
                    this.ptf = response.data.data.ptf;
                    this.pff = response.data.data.pff;
                    this.po_tower = response.data.data.po_tower;
                    this.po_fiber = response.data.data.po_fiber;
                }
            });
        },
    },
    created() {
        this.getData('', '2023')
    },
};
</script>
