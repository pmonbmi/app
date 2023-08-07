<template>
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Knowledge</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Knowledge</a></li>
                                <li class="breadcrumb-item active">Knowledge</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    {{msg}}
                </div>
            </div>
            <!-- end page title -->

        </div>
        <!-- container-fluid -->
    </div>
</template>
<script>
export default {
    name: "Knowledge",
    data() {
        return {
            msg: "Welcome to Knowledge pages"
        };
    },
    methods: {},
    created() {
        //     try {
        // 	ace.settings.loadState('sidebar')
        // } catch (e) {}
    },
};
</script>
