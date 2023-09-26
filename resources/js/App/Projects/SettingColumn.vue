<template>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Settings Column {{ name }}</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Projects</a></li>
                                <li class="breadcrumb-item active">Settings Column</li>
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
                            <div class="d-flex align-items-center">
                                <button class="btn btn-primary btn-sm" @click="isEditable = false, form = { label: '', name: '', width: '', frozen: 'false', editable: 'true', autosize: 'true', edittype: '', }" data-bs-toggle="modal" data-bs-target="#createNew"><i
                                        class="ri-add-line align-bottom me-1"></i> New
                                    Column</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-card mb-4">
                                <table class="table align-middle table-nowrap mb-0" id="tasksTable">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>No.</th>
                                            <th>Name</th>
                                            <th>Label</th>
                                            <th>Editable</th>
                                            <th>Frozen</th>
                                            <th>Preview Field</th>
                                            <th>Width</th>
                                            <th>Order Column</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list form-check-all">
                                        <tr v-for="(item, index) in data" :key="index">
                                            <!-- { "label": "Pajak", "name": "Tax", "width": 150, "editable": true, "autosize": true, "edittype": "text", "editoptions": { "size": "20", "maxlengh": "30" } }, -->
                                            <td>{{ index + 1 }}.</td>
                                            <td>{{ item.name }}</td>
                                            <td v-html=" item.label ? item.label : 'not set' "></td>
                                            <!-- editable if true checked -->
                                            <td v-if="item.editable"><i class="ri-checkbox-circle-fill text-success"></i>
                                            </td>
                                            <td v-if="!item.editable"><i class="ri-close-circle-fill text-danger"></i></td>
                                            <td v-if="item.frozen"><i class="ri-checkbox-circle-fill text-success"></i>
                                            </td>
                                            <td v-if="!item.frozen"><i class="ri-close-circle-fill text-danger"></i></td>
                                            <!-- <td class="text-capitalize">{{ (item.edittype ? item.edittype : 'text') }}</td> -->
                                            <td v-if="item.edittype == 'text' || !item.edittype"> <input
                                                    class="form-control" type="text"
                                                    :placeholder="(item.label ? item.label : 'not set')"> </td>
                                            <td v-if="item.edittype == 'select'"> <select class="form-select">
                                                    <option v-for="(option, index) in item.editoptions.value.split(';')"
                                                        :key="index">
                                                        {{ option.split(':')[0] }}
                                                    </option>
                                                </select> </td>
                                            <td v-if="item.edittype == 'textarea'"> <textarea class="form-control"
                                                    :placeholder="(item.label ? item.label : 'not set')"></textarea> </td>
                                            <td v-if="item.edittype == 'checkbox'"> <input class="form-check-input"
                                                    type="checkbox"> </td>

                                            <td>{{ (item.width ? item.width : '(default)') }}</td>
                                            <td>
                                                <!-- arrow up & down -->
                                                <div class="d-flex">
                                                    <button class="btn btn-light btn-sm me-2" @click="moveUp(item.name)" :disabled="item.disabled == false"><i
                                                            class="ri-arrow-up-s-line align-middle"></i></button>
                                                    <button class="btn btn-light btn-sm" @click="moveDown(item.name)" :disabled="item.disabled == false"><i
                                                            class="ri-arrow-down-s-line align-middle"></i></button>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <button class="btn btn-primary btn-sm me-2" @click="preEdit(item)" :disabled="item.disabled == false"><i class="ri-pencil-line align-middle me-1"></i> Edit</button>
                                                    <button class="btn btn-danger btn-sm" @click="preDelete(item.name)" :disabled="item.disabled == false"><i class="ri-delete-bin-6-line align-middle me-1"></i> Delete</button>
                                                </div>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>
                                <!-- count -->
                                <!--end table-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="deleteColumn" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Are you sure?</h5>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure that you want to delete this column?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">No</button>
                        <button type="button" class="btn btn-danger" @click="deleteColumn">Yes</button>
                    </div>
                </div>
            </div>
        </div>



        <div class="modal fade" id="createNew" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="varyingcontentModalLabel" v-if="!isEditable">Create New Column</h5>
                        <h5 class="modal-title" id="varyingcontentModalLabel" v-if="isEditable">Edit Column</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="#" class="form-steps" autocomplete="off">
                            <div class="step-arrow-nav mb-4">
                                <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="steparrow-gen-info-tab" data-bs-toggle="pill"
                                            data-bs-target="#steparrow-gen-info" type="button" role="tab"
                                            aria-controls="steparrow-gen-info" aria-selected="false" data-position="0"
                                            tabindex="-1">Builder Form</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill"
                                            data-bs-target="#steparrow-description-info" type="button" role="tab"
                                            aria-controls="steparrow-description-info" aria-selected="true"
                                            data-position="1">Advanced Form</button>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="steparrow-gen-info" role="tabpanel"
                                    aria-labelledby="steparrow-gen-info-tab">
                                    <div>
                                        <div class="mb-3">
                                            <label class="form-label" for="name-field">Name</label>
                                            <input type="text" class="form-control" id="name-field"
                                                placeholder="Enter Name Field (Unique)" v-model="form.name">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="label-field">Label</label>
                                            <input type="text" class="form-control" id="label-field"
                                                placeholder="Enter Label Name" v-model="form.label">
                                        </div>
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="mb-3">
                                                    <label class="form-label" for="select-field">Editable</label>
                                                    <select class="form-select" id="select-field" v-model="form.editable">
                                                        <option value="true" selected>Yes</option>
                                                        <option value="false">No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-2">
                                                <div class="mb-3">
                                                    <label class="form-label" for="select-field">Readonly</label>
                                                    <select class="form-select" id="select-field" v-model="readonly">
                                                        <option value="true" selected>Yes</option>
                                                        <option value="false">No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-2">
                                                <div class="mb-3">
                                                    <label class="form-label" for="select-field">Frozen</label>
                                                    <select class="form-select" id="select-field" v-model="form.frozen">
                                                        <option value="true">Yes</option>
                                                        <option value="false" selected>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-2">
                                                <div class="mb-3">
                                                    <label class="form-label" for="autosize-field">Autosize Width</label>
                                                    <select class="form-select" id="autosize-field" v-model="form.autosize">
                                                        <option value="true" selected>Yes</option>
                                                        <option value="false">No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="width-field">Width Column</label>
                                                    <input class="form-control" type="number" id="width-field"
                                                        v-model="form.width" placeholder="Enter Width (Ex. 120)"
                                                        :disabled="form.autosize == 'true'">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="select-field">Select Field</label>
                                            <select class="form-select" id="select-field" v-model="form.edittype">
                                                <option value="" selected disabled>Select Type Field</option>
                                                <option value="text">Text</option>
                                                <option value="select">Select</option>
                                                <option value="textarea">Textarea</option>
                                                <option value="checkbox">Checkbox</option>
                                                <option value="datepicker">Datepicker</option>
                                                <option value="subcon" v-if="$route.params.id = 2">Select Subcon</option>
                                                <option value="owner" v-if="$route.params.id = 2">Select Owner</option>
                                                <option value="subcon_sitac" v-if="$route.params.id = 1">Select Subcon SITAC</option>
                                                <option value="owner_sitac" v-if="$route.params.id = 1">Select Owner SITAC</option>
                                                <option value="subcon_cme" v-if="$route.params.id = 1">Select Subcon CME</option>
                                                <option value="owner_cme" v-if="$route.params.id = 1">Select Owner CME</option>
                                            </select>
                                        </div>
                                        <div class="mb-3" v-if="form.edittype == 'select'">
                                            <label class="form-label" for="select-option">Select Option</label>
                                            <div class="alert alert-primary alert-border-left alert-dismissible fade show"
                                                role="alert">
                                                Example: value1:label1; value2:label2; value3:label3
                                            </div>
                                            <textarea class="form-control" id="select-option" rows="3"
                                                v-model="select_option">
                                        </textarea>
                                        </div>
                                    </div>
                                    <div class="p-3 bg-light" v-if="form.edittype">
                                        <label> Preview </label>
                                        <div v-if="form.edittype == 'text'">
                                            <input type="text" class="form-control" :placeholder="form.label">
                                        </div>
                                        <div v-if="form.edittype == 'datepicker'">
                                            <input type="date" class="form-control" :placeholder="form.label">
                                        </div>
                                        <div v-if="form.edittype == 'subcon'">
                                            <a href="#" class="btn btn-sm btn-light" style="width: 100%; text-align: left;">Select Subcon <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>
                                        </div>
                                        <div v-if="form.edittype == 'owner'">
                                            <a href="#" class="btn btn-sm btn-light" style="width: 100%; text-align: left;">Select Owner <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>
                                        </div>
                                        <div v-if="form.edittype == 'subcon_sitac'">
                                            <a href="#" class="btn btn-sm btn-light" style="width: 100%; text-align: left;">Select Subcon SITAC <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>
                                        </div>
                                        <div v-if="form.edittype == 'owner_sitac'">
                                            <a href="#" class="btn btn-sm btn-light" style="width: 100%; text-align: left;">Select Owner SITAC <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>
                                        </div>
                                        <div v-if="form.edittype == 'subcon_cme'">
                                            <a href="#" class="btn btn-sm btn-light" style="width: 100%; text-align: left;">Select Subcon CME <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>
                                        </div>
                                        <div v-if="form.edittype == 'owner_cme'">
                                            <a href="#" class="btn btn-sm btn-light" style="width: 100%; text-align: left;">Select Owner CME <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>
                                        </div>
                                        <div v-if="form.edittype == 'select'">
                                            <select class="form-select">
                                                <option v-for="(option, index) in select_option.split(';')"
                                                    :key="index">
                                                    {{ option.split(':')[0] }}
                                                </option>
                                            </select>
                                        </div>
                                        <div v-if="form.edittype == 'textarea'">
                                            <textarea class="form-control" :placeholder="form.label"></textarea>
                                        </div>
                                        <td v-if="form.edittype == 'checkbox'"> 
                                            <input class="form-check-input" type="checkbox"> 
                                        </td>
                                    </div>
                                    <div class="d-flex align-items-start gap-3 mt-4">
                                        <button type="button" class="btn btn-success btn-label right ms-auto"
                                            :disabled="form.name == '' || form.label == ''" @click="saveColumn"><i
                                                class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Save
                                            Column</button>
                                    </div>
                                </div>
                                <!-- end tab pane -->

                                <div class="tab-pane fade" id="steparrow-description-info" role="tabpanel"
                                    aria-labelledby="steparrow-description-info-tab">
                                    <!-- code editor -->
                                    <CodeEditor :display_language="false" :width="'100%'" v-model="code"></CodeEditor>
                                    <div class="d-flex align-items-start gap-3 mt-4">
                                        <button type="button" class="btn btn-success btn-label right ms-auto"
                                            @click="saveColumn(true)"><i
                                                class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Save
                                            Column</button>
                                    </div>
                                </div>
                                <!-- end tab pane -->
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div></template>
<script>
import CodeEditor from 'simple-code-editor';
import Projects from '../../Api/Projects/Projects';
export default {
    name: "Home",
    data() {
        return {
            id_param: '',
            msg: "Welcome to Your Vue.js App",
            data: [],
            form: {
                name: '',
                label: '',
                width: '',
                editable: 'true',
                frozen: 'false',
                autosize: 'true',
                edittype: '',
                editoptions: '',
            },
            name: '',
            readonly: false,
            isEditable: false,
            selectedColumn: '',
            code: `{
    "name": "label",
    "label": "Label Name ",
    "frozen": false,
    "autosize": true,
    "editable": false,
    "editoptions": {
        "readonly": "readonly"
    }
}`,
            select_option: 'value1:label1; value2:label2; value3:label3',
        };
    },
    components: {
		CodeEditor
	},
    methods: {
        updateColumn(){
            this.isEditable = false
            Projects.updateColumn(this.id_param, this.selectedColumn, this.form).then((response) => {
                $('#createNew').modal('hide');
                this.getColumn(this.id_param)
            })

        },
        saveColumn(code = false) {
            if (this.form.edittype == 'select') {
                this.form.editoptions = { "value": this.select_option }
            }
            if (this.form.edittype == 'subcon') {
                this.form.edittype = 'text'
                this.form.editable = false
                this.form.formatter = "subcon"
            }
            if (this.form.edittype == 'owner') {
                this.form.edittype = 'text'
                this.form.editable = false
                this.form.formatter = "owner"
            }
            if (this.form.edittype == 'subcon_cme') {
                this.form.edittype = 'text'
                this.form.editable = false
                this.form.formatter = "subcon_cme"
            }
            if (this.form.edittype == 'owner_cme') {
                this.form.edittype = 'text'
                this.form.editable = false
                this.form.formatter = "owner_cme"
            }
            if (this.form.edittype == 'subcon_sitac') {
                this.form.edittype = 'text'
                this.form.editable = false
                this.form.formatter = "subcon_sitac"
            }
            if (this.form.edittype == 'owner_sitac') {
                this.form.edittype = 'text'
                this.form.editable = false
                this.form.formatter = "owner_sitac"
            }
            if (this.form.edittype == 'datepicker') {
                this.form.edittype = 'text'
                this.form.editoptions = { "size": "20", "maxlengh": "30", "dataInit": "function dataInit(element) {\n          $(element).datepicker({\n            id: 'orderDate_datePicker',\n            dateFormat: 'yy-mm-dd',\n            showOn: 'focus'\n          });\n        }" }
            }
            if (this.readonly) {
                // append readonly to editoptions
                this.form.editoptions = { "readonly": "readonly" }
            }
            if (code == true) {
                this.form = JSON.parse(this.code)
            }
            for (var key in this.form) {
                // check if "true" convert to boolean
                if (this.form[key] == 'true') {
                    this.form[key] = true
                }
                // check if "false" convert to boolean
                if (this.form[key] == 'false') {
                    this.form[key] = false
                }
                if (this.form[key] == '') {
                    delete this.form[key]
                }
            }
            console.log(this.form)
            if (this.isEditable == true) {
                return this.updateColumn()
            }
            Projects.addColumn(this.id_param, this.form).then((response) => {
                $('#createNew').modal('hide');
                this.getColumn(this.id_param)
            }).catch((error) => {
                alert(error.response.data.message)
            })
        },
        preEdit(data) {
            if (data.edittype == undefined) {
                data.edittype = 'text'
            }
            this.form = data
            this.code = JSON.stringify(data, null, 4)
            console.log(this.form)
            this.selectedColumn = data.name
            this.isEditable = true
            $('#createNew').modal('show');
        },
        preDelete(id) {
            this.selectedColumn = id
            $('#deleteColumn').modal('show');
        },
        deleteColumn() {
            Projects.deleteColumn(this.id_param, this.selectedColumn).then((response) => {
                $('#deleteColumn').modal('hide');
                this.getColumn(this.id_param)
            });
        },
        moveUp(id) {
            Projects.moveUp(this.id_param, id).then((response) => {
                this.getColumn(this.id_param)
            });
        },
        moveDown(id) {
            Projects.moveDown(this.id_param, id).then((response) => {
                this.getColumn(this.id_param)
            });
        },
        getColumn(id) {
            Projects.column(id).then((response) => {
                this.data = response.data;
            });
        }
    },
    created() {
        // get param
        this.id_param = this.$route.params.id
        if (this.id_param == '1') {
            this.name = '(Projects Tower)'
        } else if (this.id_param == '2') {
            this.name = '(Projects Fiber)'
        } else if (this.id_param == '3') {
            this.name = '(Sub-Con Management)'
        }
        this.getColumn(this.id_param)
    },
};
</script>
