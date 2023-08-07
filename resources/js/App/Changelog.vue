<template>
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Changelog</h4>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <!-- Accordions Bordered -->
                            <div class="accordion custom-accordionwithicon custom-accordion-border accordion-border-box accordion-secondary"
                                id="accordionBordered">
                                
                                <div class="accordion-item mt-2">
                                    <h2 class="accordion-header" id="accordionborderedExample2">
                                        <button class="accordion-button fw-semibold collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#accor_borderedExamplecollapse2"
                                            aria-expanded="false" aria-controls="accor_borderedExamplecollapse2">
                                            1.0.0-alpha - (03 May 2023)
                                        </button>
                                    </h2>
                                    <div id="accor_borderedExamplecollapse2" class="accordion-collapse collapse"
                                        aria-labelledby="accordionborderedExample2" data-bs-parent="#accordionBordered">
                                        <div class="accordion-body">
                                            <ol>
                                                <li>Initialize Project BMI</li>
                                                <li>Login Page</li>
                                                <li>Projects Tower & Fiber (Initialize)</li>
                                                <ul>
                                                    <li>Create New Project</li>
                                                    <li>Refresh Project</li>
                                                    <li>Query Data</li>
                                                    <li>Settings Column</li>
                                                    <li>Management Row</li>
                                                    <ul>
                                                        <li>Edit Data</li>
                                                        <li>View Data</li>
                                                        <li>Delete Data</li>
                                                        <li>Update Data</li>
                                                    </ul>
                                                    <li>Filter Column</li>
                                                    <ul>
                                                        <li>Select Column</li>
                                                        <li>Search Column</li>
                                                    </ul>
                                                    <li>Download</li>
                                                    <ul>
                                                        <li>Download Excel</li>
                                                        <li>Download PDF</li>
                                                        <li>Download CSV</li>
                                                    </ul>
                                                    <li>Navigator Grid</li>
                                                    <li>Select Show Grid</li>
                                                </ul>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="accordionborderedExample1">
                                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#accor_borderedExamplecollapse1" aria-expanded="true"
                                            aria-controls="accor_borderedExamplecollapse1">
                                            1.0.1-alpha - (12 May 2023)
                                        </button>
                                    </h2>
                                    <div id="accor_borderedExamplecollapse1" class="accordion-collapse collapse show"
                                        aria-labelledby="accordionborderedExample1" data-bs-parent="#accordionBordered">
                                        <div class="accordion-body">
                                            <ol>
                                                <li>Projects</li>
                                                <ul>
                                                    <li>Settings Column : Opsi Datepicker, Select Subcon, Select Owner</li>
                                                    <li>Customize Template/Layout Table</li>
                                                    <li>Log History</li>
                                                    <li>Management Sub-Con Assignment (Link Project with Sub-Con Account)</li>
                                                </ul>
                                                <li>Sub-Con</li>
                                                <ul>
                                                    <li>Log History</li>
                                                    <li>Customize Template/Layout Table</li>
                                                    <li>Auto Generated Username</li>
                                                    <li>Auto Generated Password</li>
                                                </ul>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- container-fluid -->
</div></template>
<script>
export default {
    name: "Changelog",
};
</script>
