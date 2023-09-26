
<template>
	<div class="page-content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="page-title-box d-sm-flex align-items-center justify-content-between">
						<h4 class="mb-sm-0">Project Fiber</h4>
						<div class="page-title-right">
							<ol class="breadcrumb m-0">
								<li class="breadcrumb-item"><a href="javascript: void(0);">Projects</a></li>
								<li class="breadcrumb-item active">Project Fiber</li>
							</ol>
						</div>
					</div>
				</div>
			</div>
			<div class="row mb-3">
				<div class="col-lg-12">
					<div class="card mb-0">
						<div class="card-header">
							<div class="d-flex align-items-center flex-wrap gap-2">
								<div class="flex-grow-1">
									<button class="btn btn-sm btn-primary" @click="addProject"><i
											class="ri-add-fill align-bottom"></i> Add Project</button>
									<button class="btn btn-sm btn-soft-primary" @click="refreshGrid"><i
											class="ri-refresh-line align-bottom"></i> Refresh</button>
									<button class="btn btn-sm btn-light" data-bs-toggle="modal"
										data-bs-target="#advanceFilter"><i class="ri-search-line align-bottom"></i> Query
										Data</button>
									<!-- <button class="btn btn-sm btn-light" @click="rowSelect"><i
											class="ri-search-line align-bottom"></i> Query Data</button> -->
									<button class="btn btn-sm btn-light" v-if="role == 'admin'"
										@click="$router.push({ name: 'Projects/SettingColumn', params: { id: id_project } })"><i
											class="ri-settings-line align-bottom"></i>
										Settings Column</button>
									<button class="btn btn-sm btn-light btn-filter-column" data-bs-toggle="dropdown"><i
											class="ri-filter-2-line align-bottom"></i> Filter Column <i
											class=" ri-arrow-down-s-line align-bottom"></i></button>
									<div class="dropdown-menu dropdown-menu-end">
										<a class="dropdown-item" href="javascript:void(0)" @click="columnSelect"><i
												class=" ri-table-line align-bottom"></i> Select Column</a>
										<a class="dropdown-item" href="javascript:void(0)" @click="columnSearch"><i
												class=" ri-search-line align-bottom"></i> Search Column</a>
									</div>
									<button class="btn btn-sm btn-light" data-bs-toggle="dropdown"><i
											class="ri-download-line align-bottom"></i> Download <i
											class=" ri-arrow-down-s-line align-bottom"></i></button>
									<div class="dropdown-menu dropdown-menu-end">
										<a class="dropdown-item" href="javascript:void(0)" @click="exportExcel"><i
												class=" ri-file-excel-2-fill align-bottom"></i> Excel</a>
										<a class="dropdown-item" href="javascript:void(0)" @click="exportPDF"><i
												class=" ri-file-pdf-fill align-bottom"></i> PDF</a>
										<a class="dropdown-item" href="javascript:void(0)" @click="exportCsv"><i
												class=" ri-file-3-fill align-bottom"></i> CSV</a>
									</div>
									<button class="btn btn-sm btn-light" data-bs-toggle="dropdown">More <i
											class=" ri-arrow-down-s-line align-bottom"></i></button>
									<div class="dropdown-menu dropdown-menu-end">
										<a class="dropdown-item" href="javascript:void(0)"
											@click="$router.push({ name: 'Projects/LogProjects', params: { id: id_project } })"><i
												class="ri-history-line align-bottom"></i> Log History</a>
										<a class="dropdown-item" href="javascript:void(0)" data-bs-target="#import"
											data-bs-toggle="modal"><i class="ri-upload-cloud-line align-bottom"></i> Import
											Data</a>
										<a class="dropdown-item" href="javascript:void(0)" data-bs-toggle="modal"
											data-bs-target="#addTemplate"><i class="ri-palette-line align-bottom"></i>
											Create New Template</a>
										<!-- separator -->
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="javascript:void(0)" @click="changeTemplate(0)"><i
												class="ri-palette-line align-bottom"></i> Default {{
													layout_template == '' ? '(Active)' : ''
												}}</a>
										<a class="dropdown-item" href="javascript:void(0)"
											v-for="(item, index) in list_layout_template" :key="index"
											@click=" changeTemplate(item.id)">
											<i class="ri-palette-line align-bottom"></i> {{ item.name }}
										</a>
										<div class="dropdown-divider" v-if="layout_template != ''"></div>
										<a class="dropdown-item text-primary" href="javascript:void(0)"
											@click="saveTemplate" v-if="layout_template != ''"><i
												class="ri-save-3-line align-bottom"></i> Save Template</a>
										<a class="dropdown-item text-danger" href="javascript:void(0)"
											@click="deleteTemplate" v-if="layout_template != ''"><i
												class="ri-delete-bin-6-line align-bottom"></i> Delete Template</a>

									</div>
								</div>
								<div class="flex-shrink-0">
									<div class="hstack text-nowrap gap-2">
										<!-- cancel -->
										<button class="btn btn-sm btn-light d-none btn-action" @click="cancelEdit"><i
												class=" ri-reply-line"></i> Cancel</button>
										<button class="btn btn-sm btn-light d-none btn-action" @click="logData"><i
												class="ri-history-line align-bottom"></i> View Log</button>
										<button class="btn btn-sm btn-light d-none btn-action" @click="editData"><i
												class="  ri-edit-box-line align-bottom"></i> Edit Data</button>
										<button class="btn btn-sm btn-light d-none btn-action" @click="viewData"><i
												class=" ri-eye-line"></i> View Data</button>
										<button class="btn btn-sm btn-danger d-none btn-action" @click="deleteData"><i
												class="ri-delete-bin-2-line align-bottom"></i> Delete</button>
										<button class="btn btn-sm btn-success d-none btn-action" @click="saveData"><i
												class="ri-save-2-line align-bottom"></i> Save</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="table-responsive">
						<table id="grid-table"></table>
						<div id="grid-pager"></div>
					</div>
				</div>
			</div>
		</div>
		<!-- toolbar -->
		<!-- Modal -->
		<div class="modal fade" id="opsiSubconCme" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Select Subcon CME</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="table-responsive mt-4">
							<table class="table align-middle mb-0">
								<thead class="table-light table-nowrap">
									<tr>
										<th scope="col"> # </th>
										<th scope="col">Account</th>
										<th scope="col">User Name</th>
										<th scope="col">Resource Name</th>
										<th scope="col">Mapping Source</th>
										<th scope="col">Role</th>
										<th scope="col">Resource Type</th>
										<th scope="col">Resource Group</th>
										<th scope="col">Assignment</th>
									</tr>
								</thead>
								<tbody>
									<tr class="text-nowrap" v-for="(item, index) in list_subcon" :key="index">
										<th scope="row">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" value=""
													:id="'subconcme' + item.id" @click="selectSubconCme(item.id)">
												<label class="form-check-label" :for="item.id"></label>
											</div>
										</th>
										<td>{{ item.data.username }}</td>
										<td>{{ item.data.fullname }}</td>
										<td>{{ item.data.resource_name }}</td>
										<td>{{ (item.data.mapping_source ? item.data.mapping_source : '-') }}</td>
										<td>{{ item.data.role }}</td>
										<td>{{ item.data.resource_type }}</td>
										<td>{{ (item.data.resource_group ? item.data.resource_group : '-') }}</td>
										<td>{{ (item.data.assignment ? item.data.assignment : '-') }}</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="align-items-center mt-1 row g-3 text-center text-sm-start">
							<div class="col-sm">
								<div class="text-muted">{{ list_subcon.length }} Results Subcon
								</div>
							</div>

						</div>
						<div class="text-center mt-3">
							<button class="btn btn-danger" @click=" selected_subcon = ''; saveSubconCme()">Clear
								Selected</button>
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" @click="saveSubconCme()">OK</button>
						</div>
						<!-- end table responsive -->
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="opsiSubconSitac" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Select Subcon SITAC</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="table-responsive">
							<table class="table align-middle mb-0">
								<thead class="table-light table-nowrap">
									<tr>
										<th scope="col"> # </th>
										<th scope="col">Account</th>
										<th scope="col">User Name</th>
										<th scope="col">Resource Name</th>
										<th scope="col">Mapping Source</th>
										<th scope="col">Role</th>
										<th scope="col">Resource Type</th>
										<th scope="col">Resource Group</th>
										<th scope="col">Assignment</th>
									</tr>
								</thead>
								<tbody>
									<tr class="text-nowrap" v-for="(item, index) in list_subcon" :key="index">
										<th scope="row">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" value=""
													:id="'subconsitac' + item.id" @click="selectSubconSitac(item.id)">
												<label class="form-check-label" :for="item.id"></label>
											</div>
										</th>
										<td>{{ item.data.username }}</td>
										<td>{{ item.data.fullname }}</td>
										<td>{{ item.data.resource_name }}</td>
										<td>{{ (item.data.mapping_source ? item.data.mapping_source : '-') }}</td>
										<td>{{ item.data.role }}</td>
										<td>{{ item.data.resource_type }}</td>
										<td>{{ (item.data.resource_group ? item.data.resource_group : '-') }}</td>
										<td>{{ (item.data.assignment ? item.data.assignment : '-') }}</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="align-items-center mt-1 row g-3 text-center text-sm-start">
							<div class="col-sm">
								<div class="text-muted">{{ list_subcon.length }} Results Subcon
								</div>
							</div>

						</div>
						<div class="text-center mt-3">
							<button class="btn btn-danger" @click=" selected_subcon = ''; saveSubconSitac()">Clear
								Selected</button>
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" @click="saveSubconSitac()">OK</button>
						</div>
						<!-- end table responsive -->
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="opsiSubconColo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Select Subcon COLO</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="table-responsive">
							<table class="table align-middle mb-0">
								<thead class="table-light table-nowrap">
									<tr>
										<th scope="col"> # </th>
										<th scope="col">Account</th>
										<th scope="col">User Name</th>
										<th scope="col">Resource Name</th>
										<th scope="col">Mapping Source</th>
										<th scope="col">Role</th>
										<th scope="col">Resource Type</th>
										<th scope="col">Resource Group</th>
										<th scope="col">Assignment</th>
									</tr>
								</thead>
								<tbody>
									<tr class="text-nowrap" v-for="(item, index) in list_subcon" :key="index">
										<th scope="row">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" value=""
													:id="'subconcolo' + item.id" @click="selectSubconColo(item.id)">
												<label class="form-check-label" :for="item.id"></label>
											</div>
										</th>
										<td>{{ item.data.username }}</td>
										<td>{{ item.data.fullname }}</td>
										<td>{{ item.data.resource_name }}</td>
										<td>{{ (item.data.mapping_source ? item.data.mapping_source : '-') }}</td>
										<td>{{ item.data.role }}</td>
										<td>{{ item.data.resource_type }}</td>
										<td>{{ (item.data.resource_group ? item.data.resource_group : '-') }}</td>
										<td>{{ (item.data.assignment ? item.data.assignment : '-') }}</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="align-items-center mt-1 row g-3 text-center text-sm-start">
							<div class="col-sm">
								<div class="text-muted">{{ list_subcon.length }} Results Subcon
								</div>
							</div>

						</div>
						<div class="text-center mt-3">
							<button class="btn btn-danger" @click=" selected_subcon = ''; saveSubconColo()">Clear
								Selected</button>
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" @click="saveSubconColo()">OK</button>
						</div>
						<!-- end table responsive -->
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="opsiOwnerCme" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Select Owner CME</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="table-responsive">
							<table class="table align-middle mb-0">
								<thead class="table-light table-nowrap">
									<tr>
										<th scope="col"> # </th>
										<th scope="col">Account</th>
										<th scope="col">User Name</th>
										<th scope="col">Resource Name</th>
										<th scope="col">Mapping Source</th>
										<th scope="col">Role</th>
										<th scope="col">Resource Type</th>
										<th scope="col">Resource Group</th>
										<th scope="col">Assignment</th>
									</tr>
								</thead>
								<tbody>
									<tr class="text-nowrap" v-for="(item, index) in list_owner" :key="index">
										<th scope="row">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" value=""
													:id="'ownercme' + item.id" @click="selectOwnerCme(item.id)">
												<label class="form-check-label" :for="item.id"></label>
											</div>
										</th>
										<td>{{ item.data.username }}</td>
										<td>{{ item.data.fullname }}</td>
										<td>{{ item.data.resource_name }}</td>
										<td>{{ (item.data.mapping_source ? item.data.mapping_source : '-') }}</td>
										<td>{{ item.data.role }}</td>
										<td>{{ item.data.resource_type }}</td>
										<td>{{ (item.data.resource_group ? item.data.resource_group : '-') }}</td>
										<td>{{ (item.data.assignment ? item.data.assignment : '-') }}</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="align-items-center mt-1 row g-3 text-center text-sm-start">
							<div class="col-sm">
								<div class="text-muted">{{ list_subcon.length }} Results Subcon
								</div>
							</div>

						</div>
						<div class="text-center mt-3">
							<button class="btn btn-danger" @click=" selected_owner = ''; saveOwnerCme()">Clear
								Selected</button>
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" @click="saveOwnerCme()">OK</button>
						</div>
						<!-- end table responsive -->
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="opsiOwnerSitac" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Select Owner SITAC</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="table-responsive">
							<table class="table align-middle mb-0">
								<thead class="table-light table-nowrap">
									<tr>
										<th scope="col"> # </th>
										<th scope="col">Account</th>
										<th scope="col">User Name</th>
										<th scope="col">Resource Name</th>
										<th scope="col">Mapping Source</th>
										<th scope="col">Role</th>
										<th scope="col">Resource Type</th>
										<th scope="col">Resource Group</th>
										<th scope="col">Assignment</th>
									</tr>
								</thead>
								<tbody>
									<tr class="text-nowrap" v-for="(item, index) in list_owner" :key="index">
										<th scope="row">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" value=""
													:id="'ownersitac' + item.id" @click="selectOwnerSitac(item.id)">
												<label class="form-check-label" :for="item.id"></label>
											</div>
										</th>
										<td>{{ item.data.username }}</td>
										<td>{{ item.data.fullname }}</td>
										<td>{{ item.data.resource_name }}</td>
										<td>{{ (item.data.mapping_source ? item.data.mapping_source : '-') }}</td>
										<td>{{ item.data.role }}</td>
										<td>{{ item.data.resource_type }}</td>
										<td>{{ (item.data.resource_group ? item.data.resource_group : '-') }}</td>
										<td>{{ (item.data.assignment ? item.data.assignment : '-') }}</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="align-items-center mt-1 row g-3 text-center text-sm-start">
							<div class="col-sm">
								<div class="text-muted">{{ list_subcon.length }} Results Subcon
								</div>
							</div>

						</div>
						<div class="text-center mt-3">
							<button class="btn btn-danger" @click=" selected_owner = ''; saveOwnerSitac()">Clear
								Selected</button>
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" @click="saveOwnerSitac()">OK</button>
						</div>
						<!-- end table responsive -->
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="opsiOwnerColo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Select Owner COLO</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="table-responsive">
							<table class="table align-middle mb-0">
								<thead class="table-light table-nowrap">
									<tr>
										<th scope="col"> # </th>
										<th scope="col">Account</th>
										<th scope="col">User Name</th>
										<th scope="col">Resource Name</th>
										<th scope="col">Mapping Source</th>
										<th scope="col">Role</th>
										<th scope="col">Resource Type</th>
										<th scope="col">Resource Group</th>
										<th scope="col">Assignment</th>
									</tr>
								</thead>
								<tbody>
									<tr class="text-nowrap" v-for="(item, index) in list_owner" :key="index">
										<th scope="row">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" value=""
													:id="'ownercolo' + item.id" @click="selectOwnerColo(item.id)">
												<label class="form-check-label" :for="item.id"></label>
											</div>
										</th>
										<td>{{ item.data.username }}</td>
										<td>{{ item.data.fullname }}</td>
										<td>{{ item.data.resource_name }}</td>
										<td>{{ (item.data.mapping_source ? item.data.mapping_source : '-') }}</td>
										<td>{{ item.data.role }}</td>
										<td>{{ item.data.resource_type }}</td>
										<td>{{ (item.data.resource_group ? item.data.resource_group : '-') }}</td>
										<td>{{ (item.data.assignment ? item.data.assignment : '-') }}</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="align-items-center mt-1 row g-3 text-center text-sm-start">
							<div class="col-sm">
								<div class="text-muted">{{ list_subcon.length }} Results Subcon
								</div>
							</div>

						</div>
						<div class="text-center mt-3">
							<button class="btn btn-danger" @click=" selected_owner = ''; saveOwnerColo()">Clear
								Selected</button>
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" @click="saveOwnerColo()">OK</button>
						</div>
						<!-- end table responsive -->
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="addTemplate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
			aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Create New Template</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body mt-2">
						<div class="form-group row">
							<label for="colFormLabel" class="col-sm-3 col-form-label col-form-label">Nama Template</label>
							<div class="col-sm-9">
								<input type="text" class="form-control" id="colFormLabel" placeholder=" Ex: Layout 1 "
									v-model="template_name">
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button class="btn" data-bs-dismiss="modal">Tutup</button>
						<button type="button" @click="NewTemplate()" class="btn btn-primary">Save changes</button>
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="advanceFilter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
			aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Advance Filter</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="row mt-3 filter-0">
							<div class="col-sm-4">
								<!-- single select -->
								<multiselect v-model="column_value[0]" placeholder="Select column" label="label" track-by="label"
									:options="column_options" :multiple="false" :taggable="true"
									@input="onInputSingle(0, $event)"
									></multiselect>
							</div>
							<div class="col-sm-8">
								<multiselect v-model="value_data[0]" placeholder="Please select value"
									:options="column_data_0" :multiple="true" :taggable="true"></multiselect>
							</div>
						</div>
						<div class="row mt-3 d-none filter-1">
							<div class="col-sm-4">
								<!-- single select -->
								<multiselect v-model="column_value[1]" placeholder="Select column" label="label" track-by="label"
									:options="column_options" :multiple="false" :taggable="true"
									@input="onInputSingle(1, $event)"
									></multiselect>
							</div>
							<div class="col-sm-8">
								<multiselect v-model="value_data[1]" placeholder="Please select value"
									:options="column_data_1" :multiple="true" :taggable="true"></multiselect>
							</div>
						</div>
						<div class="row mt-3 d-none filter-2">
							<div class="col-sm-4">
								<!-- single select -->
								<multiselect v-model="column_value[2]" placeholder="Select column" label="label" track-by="label"
									:options="column_options" :multiple="false" :taggable="true"
									@input="onInputSingle(2, $event)"
									></multiselect>
							</div>
							<div class="col-sm-8">
								<multiselect v-model="value_data[2]" placeholder="Please select value"
									:options="column_data_2" :multiple="true" :taggable="true"></multiselect>
							</div>
						</div>
						<div class="row mt-3 d-none filter-3">
							<div class="col-sm-4">
								<!-- single select -->
								<multiselect v-model="column_value[3]" placeholder="Select column" label="label" track-by="label"
									:options="column_options" :multiple="false" :taggable="true"
									@input="onInputSingle(3, $event)"
									></multiselect>
							</div>
							<div class="col-sm-8">
								<multiselect v-model="value_data[3]" placeholder="Please select value"
									:options="column_data_3" :multiple="true" :taggable="true"></multiselect>
							</div>
						</div>
						<div class="row mt-3 d-none filter-4">
							<div class="col-sm-4">
								<!-- single select -->
								<multiselect v-model="column_value[4]" placeholder="Select column" label="label" track-by="label"
									:options="column_options" :multiple="false" :taggable="true"
									@input="onInputSingle(4, $event)"
									></multiselect>
							</div>
							<div class="col-sm-8">
								<multiselect v-model="value_data[4]" placeholder="Please select value"
									:options="column_data_4" :multiple="true" :taggable="true"></multiselect>
							</div>
						</div>
						<button v-if="curr_filt!=4" class="btn btn-sm btn-light mt-3" @click="addFilter"><i class="ri-add-line align-middle"></i> Add Filter Column</button>

						<!-- add button search -->
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-sm btn-light" @click="resetFilter"><i class="ri-delete-back-2-line align-middle"></i> Clear Filter</button>
						<button type="button" class="btn btn-sm btn-primary" @click="saveFilter"><i class=" ri-save-3-fill align-middle"></i> Apply Filter</button>
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="import" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
			aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Import Data</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body mt-2">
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
													<i class="ri-file-3-fill"></i>
												</div>
											</div>
											<div class="ms-3 flex-grow-1">
												<h5 class="fs-13 mb-0"><a href="javascript:void(0)" class="text-dark">{{
													file.name }}</a>
												</h5>
											</div>
										</div>
										<td>{{
											file.size > 1024 ? file.size > 1048576 ? (file.size / 1048576).toFixed(2) + 'MB'
											: (file.size / 1024).toFixed(2) + ' KB' : file.size + ' B'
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
						<a href="/template-Fiber.csv" class="btn btn-light btn-sm btn-float-left">Download Template</a>
						<file-upload class="btn btn-sm btn-primary" ref="upload" v-model="files"
							post-action="/api/projects/import" :multiple="true" :drop="true" :extensions="['csv']"
							:data="{ _token: csrf_token, id_project: id_project }" @input-file="inputFile"
							@input-filter="inputFilter">Upload File</file-upload>
						<button class="btn btn-sm btn-success" v-show="!$refs.upload || !$refs.upload.active"
							@click.prevent="$refs.upload.active = true" type="button">Start upload</button>
						<button class="btn btn-sm btn-danger" v-show="$refs.upload && $refs.upload.active"
							@click.prevent="$refs.upload.active = false" type="button">Stop upload</button>
					</div>
				</div>
			</div>
		</div>
	</div><!-- /.page-content -->
</template>
<script>
var selRow
import VueUploadComponent from 'vue-upload-component'
import Projects from '../../Api/Projects/Projects';
import Subcon from '../../Api/Subcon/Subcon';
import Multiselect from 'vue-multiselect'
// import style multiselect
import 'vue-multiselect/dist/vue-multiselect.min.css'
export default {
	name: "ProjectsFiber",
	data() {
		return {
			curr_filt : 0,
			id_project: '2',
			csrf_token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
			msg: "Welcome to Your Vue.js App",
			project: null,
			files: [],
			toggle: false,
			role: JSON.parse(localStorage.getItem('auth'))['role'],
			layout_template: '',
			list_layout_template: [],
			loading: false,
			template_name: '',
			system_id_selected: '',
			list_subcon: [],
			list_owner: [],
			selected_subcon: '',
			selected_owner: '',
			rowid_selected: '',
			column_value: [],
			column_options: [],
			value_data: [],
			column_data_0: [],
			column_data_1: [],
			column_data_2: [],
			column_data_3: [],
			column_data_4: [],
			column_data_5: [],
			column_data_6: [],
			column_data_7: [],
			column_data_8: [],
		};
	},
	components: {
		'file-upload': VueUploadComponent,
		Multiselect
	},
	methods: {
		inputFile: function (newFile, oldFile) {
			console.log(newFile)
			if (newFile && oldFile && !newFile.active && oldFile.active) {
				// Get response data
				if (newFile.xhr) {
					//  Get the response status code
					$('#uploadModal').modal('hide');
					this.getDataGrid();

				}
			}
		},
		removeFile(index) {
			// remove from this.files 
			this.files.splice(index, 1)
		},
		inputFilter: function (newFile, oldFile, prevent) {
			if (newFile && !oldFile) {
				// Filter non-image file
				if (!/\.(csv)$/i.test(newFile.name)) {
					this.$refs.upload.active = false
					this.$refs.upload.active = true
					alert('Your upload file is not valid. Only CSV files are allowed.')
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
		saveSubconCme() {
			$('#opsiSubconCme').modal('hide')
			$('#opsiSubconCme').on('hidden.bs.modal', () => {
				Subcon.saveSubcon(this.system_id_selected, (this.selected_subcon ? [this.selected_subcon] : []), 'Subcon', 'subcon_cme').then(res => {
					this.refreshGrid()
				})
			})
		},
		saveOwnerCme() {
			$('#opsiOwnerCme').modal('hide')
			$('#opsiOwnerCme').on('hidden.bs.modal', () => {
				Subcon.saveSubcon(this.system_id_selected, (this.selected_owner ? [this.selected_owner] : []), 'Waspang', 'owner_cme').then(res => {
					this.refreshGrid()
				})
			})
		},
		saveSubconSitac() {
			$('#opsiSubconSitac').modal('hide')
			$('#opsiSubconSitac').on('hidden.bs.modal', () => {
				Subcon.saveSubcon(this.system_id_selected, (this.selected_subcon ? [this.selected_subcon] : []), 'Subcon', 'subcon_sitac').then(res => {
					this.refreshGrid()
				})
			})
		},
		saveOwnerSitac() {
			$('#opsiOwnerSitac').modal('hide')
			$('#opsiOwnerSitac').on('hidden.bs.modal', () => {
				Subcon.saveSubcon(this.system_id_selected, (this.selected_owner ? [this.selected_owner] : []), 'Waspang', 'owner_sitac').then(res => {
					this.refreshGrid()
				})
			})
		},
		saveSubconColo() {
			$('#opsiSubconColo').modal('hide')
			$('#opsiSubconColo').on('hidden.bs.modal', () => {
				Subcon.saveSubcon(this.system_id_selected, (this.selected_subcon ? [this.selected_subcon] : []), 'Subcon', 'subcon_colo').then(res => {
					this.refreshGrid()
				})
			})
		},
		saveOwnerColo() {
			$('#opsiOwnerColo').modal('hide')
			$('#opsiOwnerColo').on('hidden.bs.modal', () => {
				Subcon.saveSubcon(this.system_id_selected, (this.selected_owner ? [this.selected_owner] : []), 'Waspang', 'owner_colo').then(res => {
					this.refreshGrid()
				})
			})
		},
		selectSubconSitac(id) {
			$('.form-check-input').prop('checked', false);
			$('#subconsitac' + id).prop('checked', true);
			this.selected_subcon = id
		},
		selectOwnerSitac(id) {
			$('.form-check-input').prop('checked', false);
			$('#ownersitac' + id).prop('checked', true);
			this.selected_owner = id
		},
		selectSubconCme(id) {
			$('.form-check-input').prop('checked', false);
			$('#subconcme' + id).prop('checked', true);
			this.selected_subcon = id
		},
		selectOwnerCme(id) {
			$('.form-check-input').prop('checked', false);
			$('#ownercme' + id).prop('checked', true);
			this.selected_owner = id
		},
		selectSubconColo(id) {
			$('.form-check-input').prop('checked', false);
			$('#subconcolo' + id).prop('checked', true);
			this.selected_subcon = id
		},
		selectOwnerColo(id) {
			$('.form-check-input').prop('checked', false);
			$('#ownercolo' + id).prop('checked', true);
			this.selected_owner = id
		},
		getSubconCme(system_id = '') {
			Subcon.get('Subcon').then(res => {
				this.list_subcon = res.data
			})
			this.system_id_selected = system_id
		},
		getOwnerCme(system_id = '') {
			Subcon.get('Waspang').then(res => {
				this.list_owner = res.data
			})
			this.system_id_selected = system_id
		},
		getSubconSitac(system_id = '') {
			Subcon.get('Subcon').then(res => {
				this.list_subcon = res.data
			})
			this.system_id_selected = system_id
		},
		getOwnerSitac(system_id = '') {
			Subcon.get('Waspang').then(res => {
				this.list_owner = res.data
			})
			this.system_id_selected = system_id
		},
		getSubconColo(system_id = '') {
			Subcon.get('Subcon').then(res => {
				this.list_subcon = res.data
			})
			this.system_id_selected = system_id
		},
		getOwnerColo(system_id = '') {
			Subcon.get('Waspang').then(res => {
				this.list_owner = res.data
			})
			this.system_id_selected = system_id
		},
		getDataGrid() {
			var _this = this
			var column = []
			_this.project.forEach(item => {
				if (item.editoptions && item.editoptions.dataInit) { item.editoptions.dataInit = eval("(" + item.editoptions.dataInit + ")"); }
				if (item.searchoptions && item.searchoptions.dataInit) { item.searchoptions.dataInit = eval("(" + item.searchoptions.dataInit + ")"); }
				if (item.formatter_custom) { item.formatter = eval("(" + item.formatter + ")"); }
				// column.push(item.label)
			});
			$(document).on("click", ".opsiSubconCme", function () { var systemid = $(this).data('systemid'); _this.getSubconCme(systemid) });
			$(document).on("click", ".opsiOwnerCme", function () { var systemid = $(this).data('systemid'); _this.getOwnerCme(systemid) });
			$(document).on("click", ".opsiSubconSitac", function () { var systemid = $(this).data('systemid'); _this.getSubconSitac(systemid) });
			$(document).on("click", ".opsiOwnerSitac", function () { var systemid = $(this).data('systemid'); _this.getOwnerSitac(systemid) });
			$(document).on("click", ".opsiSubconColo", function () { var systemid = $(this).data('systemid'); _this.getSubconColo(systemid) });
			$(document).on("click", ".opsiOwnerColo", function () { var systemid = $(this).data('systemid'); _this.getOwnerColo(systemid) });
			function subcon_cme(cellvalue, options, rowObject, action, actionOptions, rowdata) {
				if (!cellvalue) return '<span class="text-muted">Select Subcon CME</span>'
				var text = (cellvalue.subcon_cme ? cellvalue.subcon_cme : '<span class="text-muted">Select Subcon CME</span>')
				return '<a href="#" class="btn btn-sm btn-light opsiSubconCme" data-bs-toggle="modal"  data-bs-target="#opsiSubconCme" data-systemid="' + cellvalue.system_id + '" style="width: 100%; text-align: left;">' + text + ' <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>';
			}
			function owner_cme(cellvalue, options, rowObject, action, actionOptions, rowdata) {
				if (!cellvalue) return '<span class="text-muted">Select Owner CME</span>'
				var text = (cellvalue.owner_cme ? cellvalue.owner_cme : '<span class="text-muted">Select Owner CME</span>')
				return '<a href="#" class="btn btn-sm btn-light opsiOwnerCme" data-bs-toggle="modal"  data-bs-target="#opsiOwnerCme" data-systemid="' + cellvalue.system_id + '" style="width: 100%; text-align: left;">' + text + ' <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>';
			}
			function subcon_sitac(cellvalue, options, rowObject, action, actionOptions, rowdata) {
				if (!cellvalue) return '<span class="text-muted">Select Subcon SITAC</span>'
				var text = (cellvalue.subcon_sitac ? cellvalue.subcon_sitac : '<span class="text-muted">Select Subcon SITAC</span>')
				return '<a href="#" class="btn btn-sm btn-light opsiSubconSitac" data-bs-toggle="modal"  data-bs-target="#opsiSubconSitac" data-systemid="' + cellvalue.system_id + '" style="width: 100%; text-align: left;">' + text + ' <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>';
			}
			function owner_sitac(cellvalue, options, rowObject, action, actionOptions, rowdata) {
				if (!cellvalue) return '<span class="text-muted">Select Owner SITAC</span>'
				var text = (cellvalue.owner_sitac ? cellvalue.owner_sitac : '<span class="text-muted">Select Owner SITAC</span>')
				return '<a href="#" class="btn btn-sm btn-light opsiOwnerSitac" data-bs-toggle="modal"  data-bs-target="#opsiOwnerSitac" data-systemid="' + cellvalue.system_id + '" style="width: 100%; text-align: left;">' + text + ' <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>';
			}
			function subcon_colo(cellvalue, options, rowObject, action, actionOptions, rowdata) {
				if (!cellvalue) return '<span class="text-muted">Select Subcon COLO</span>'
				var text = (cellvalue.subcon_colo ? cellvalue.subcon_colo : '<span class="text-muted">Select Subcon COLO</span>')
				return '<a href="#" class="btn btn-sm btn-light opsiSubconSitac" data-bs-toggle="modal"  data-bs-target="#opsiSubconColo" data-systemid="' + cellvalue.system_id + '" style="width: 100%; text-align: left;">' + text + ' <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>';
			}
			function owner_colo(cellvalue, options, rowObject, action, actionOptions, rowdata) {
				if (!cellvalue) return '<span class="text-muted">Select Owner COLO</span>'
				var text = (cellvalue.owner_colo ? cellvalue.owner_colo : '<span class="text-muted">Select Owner COLO</span>')
				return '<a href="#" class="btn btn-sm btn-light opsiOwnerColo" data-bs-toggle="modal"  data-bs-target="#opsiOwnerColo" data-systemid="' + cellvalue.system_id + '" style="width: 100%; text-align: left;">' + text + ' <i class="bx bx-dots-horizontal" style="float: right; margin-top: 2px;"></i></a>';
			}
			jQuery(function ($) {
				var grid_selector = "#grid-table";
				var pager_selector = "#grid-pager";
				var parent_column = $(grid_selector).closest('[class*="col-"]');
				$(window).on('resize.jqGrid', function () {
					$(grid_selector).jqGrid('setGridWidth', parent_column.width());
				})
				jQuery(grid_selector).jqGrid({
					url: '/api/projects?id=2',
					datatype: "json",
					colNames: column,
					colModel: _this.project,
					colMenu: true,
					shrinkToFit: false,
					height: 450,
					rowNum: 10,
					loadonce: false,
					rowList: [10, 50, 100, 500, 1000],
					pager: pager_selector,
					viewrecords: true,
					altRows: true,
					onSelectRow: function (id, status, e) {
						if (id && id !== selRow) {
							jQuery(grid_selector).restoreRow(selRow);
							$('.btn-action').removeClass('d-none')
							selRow = id;
							_this.system_id_selected = jQuery("#grid-table").jqGrid('getCell', selRow, 'system_id');
						}
						// editRow without focus on first editable field
						// oninput/onchange will trigger automatically
						jQuery(grid_selector).jqGrid('editRow', id
							, {
								keys: true,
								url: '/api/projects/update?_id_project=' + id_project + '&system_id=' + _this.system_id_selected,
								mtype: "GET",
								aftersavefunc: function (rowid, response) {
									_this.refreshGrid()
								},
								oneditfunc: function () {
									// focus e.target.firstChild
									setTimeout(function () {
										$(e.target.firstChild).focus();
									}, 1);
								}
							}
						);
						// jQuery(grid_selector).jqGrid('editRow',id, false);

						$('.inline-edit-cell').attr('style', 'width: 100%;')
					},
					caption: "Listing Projects Fiber"
				});
				$('.colmenuspan').removeClass('ui-icon ui-icon-comment')
				$('.colmenuspan').addClass('ri-filter-3-fill')
				// inline add 
				var id_project = _this.id_project;

				jQuery(grid_selector).jqGrid('inlineNav', pager_selector, {
					addParams: {
						// save to api/projects
						addRowParams: {
							keys: true,
							url: '/api/projects/add?_id_project=' + id_project + '',
							mtype: "GET",
							aftersavefunc: function (rowid, response) {
								_this.refreshGrid()
							}
						}
					},
					edit: false,
					add: true,
					save: false,
					del: false,
					cancel: true,
					editParams: false
				});
				setTimeout(() => {
					$('.menu_icon').remove();
				}, 1000);
				// set editable false subcon
				// jQuery(grid_selector).jqGrid('setColProp', 'subcon', { editable: true });
				jQuery(grid_selector).jqGrid('setFrozenColumns');
				$(window).triggerHandler('resize.jqGrid');//trigger window resize to make the grid get the correct size
			});
		},
		cancelEdit() {
			jQuery("#grid-table").jqGrid('restoreRow', selRow);
			$('.btn-action').addClass('d-none'); selRow = null;
			$('.ui-widget-content').removeClass('ui-state-highlight')
		},
		columnSelect() {
			jQuery("#grid-table").jqGrid('columnChooser');
			$('#colchooser_grid-table').css('height', '400px');
			$('.ui-sortable').css('height', '350px');
			$('.connected-list').css('height', '350px');
			// foreach element
			$('.ui-dialog-buttonset').children().each(function (index) {
				$(this).addClass('btn btn-sm btn-primary');
			});
			$('.ui-dialog-titlebar-close').addClass('btn btn-sm btn-primary');
			// set icon
			$('.ui-dialog-titlebar-close').addClass('bx bx-x');
		},
		viewData() {
			jQuery("#grid-table").jqGrid('restoreRow', selRow);
			jQuery("#grid-table").jqGrid('viewGridRow', selRow, {
				closeOnEscape: true,
				beforeShowForm: function (e) {
					var form = $(e[0]);
					form.closest('.ui-jqdialog').find('.ui-jqdialog-title').wrap('<div class="widget-header" />')
					$('#viewcntgrid-table').attr('style', 'height: 400px; overflow: auto;')
					$('#ViewGrid_grid-table').attr('style', 'height: 350px; overflow: auto;')
					$('.navButton').attr('style', 'text-align: left;')
					$('.EditTable').addClass('mt-2')
					$('#trv_').remove();
				}
			});
			$('.btn-action').addClass('d-none'); selRow = null;

		},
		rowSelect() {
			jQuery("#grid-table").jqGrid('searchGrid', {
				multipleSearch: true,
				showQuery: true
			});
		},
		async refreshGrid() {
			$('.btn-action').addClass('d-none'); selRow = null;
			jQuery("#grid-table").jqGrid('setGridParam', { datatype: 'json' }).trigger('reloadGrid');
		},
		exportCsv() {
			var options = { separator: ",", separatorReplace: " ", quote: '"', escquote: '"', newLine: "\r\n", replaceNewLine: " ", includeCaption: true, includeLabels: true, includeGroupHeader: true, includeFooter: true, includeHeader: true, fileName: "project-Fiber-" + new Date().toISOString().slice(0, 10) + ".csv", mimetype: "text/csv;charset=utf-8", onBeforeExport: null, returnAsString: false, loadIndicator: true, treeindent: ' ' }
			$("#grid-table").jqGrid('exportToCsv', options);
		},
		exportExcel() {
			var options = { includeLabels: true, includeGroupHeader: true, includeFooter: true, includeHeader: true, fileName: "project-Fiber-" + new Date().toISOString().slice(0, 10) + ".xlsx", mimetype: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet", maxlength: 40, onBeforeExport: null, replaceStr: null, customizeData: null, loadIndicator: true, visibleTreeNodes: false, treeindent: ' ' }
			$("#grid-table").jqGrid('exportToExcel', options);
		},
		exportPDF() {
			var options = { title: null, orientation: 'landscape', pageSize: 'A0', description: null, onBeforeExport: null, download: 'download', includeLabels: true, includeGroupHeader: true, includeFooter: true, includeHeader: true, fileName: "project-Fiber-" + new Date().toISOString().slice(0, 10) + ".pdf", mimetype: "application/pdf", loadIndicator: true, visibleTreeNodes: false, treeindent: "-" }
			$("#grid-table").jqGrid('exportToPdf', options);
		},
		addProject() {
			var id_project = this.id_project;
			var layout_template = this.layout_template;
			$("#grid-table").jqGrid('editGridRow', "new", {
				url: '/api/projects/add?_id_project=' + id_project + '',
				mtype: "GET",
				recreateForm: true,
				beforeShowForm: function (e) {
					$('#FrmGrid_grid-table').attr('style', 'height: 400px; overflow: auto;')
					$('#tr_system_id').remove();
					$('.FormData').addClass('d-none')
					$('#tr_spk_ntp').removeClass('d-none')
					$('#tr_spk_number').removeClass('d-none')
					$('#tr_sonumb').removeClass('d-none')
					$('#tr_project').removeClass('d-none')
					$('#tr_status_site').removeClass('d-none')
					$('#tr_region').removeClass('d-none')
					$('#tr_residence').removeClass('d-none')
					$('#tr_site_id').removeClass('d-none')
					$('#tr_site_name').removeClass('d-none')
					$('#tr_site_id_opr').removeClass('d-none')
					$('#tr_site_name_opr').removeClass('d-none')
					$('#tr_ring_id').removeClass('d-none')
					$('#tr_span_id').removeClass('d-none')
					$('#tr_project_type').removeClass('d-none')
					$('#tr_tenant').removeClass('d-none')
					$('#tr_sow').removeClass('d-none')
					$('#tr_scope').removeClass('d-none')
					$('#tr_tp').removeClass('d-none')
					$('#tr_remarks_po').removeClass('d-none')
					$('#tr_tahun_po').removeClass('d-none')
				},
				afterSubmit: function (response, postdata) {
					// close popup
					$('.ui-icon-closethick').trigger('click');
					// refresh grid
					$('.btn-action').addClass('d-none'); selRow = null;
					jQuery("#grid-table").jqGrid('setGridParam', { datatype: 'json' }).trigger('reloadGrid');
					return [true, "", ""]
				}
			});
		},
		editData() {
			var id_project = this.id_project;
			var layout_template = this.layout_template;
			var system_id = jQuery("#grid-table").jqGrid('getCell', selRow, 'system_id');
			jQuery("#grid-table").jqGrid('editGridRow', selRow, {
				url: '/api/projects/update?_id_project=' + id_project + '&system_id=' + system_id,
				mtype: "GET",
				beforeShowForm: function (e) {
					$('#FrmGrid_grid-table').attr('style', 'height: 400px; overflow: auto;')
				},
				afterSubmit: function (response, postdata) {
					// close popup
					$('.ui-icon-closethick').trigger('click');
					// refresh grid
					$('.btn-action').addClass('d-none'); selRow = null;
					jQuery("#grid-table").jqGrid('setGridParam', { datatype: 'json' }).trigger('reloadGrid');
				}
			});
			$('.btn-action').addClass('d-none'); selRow = null;
		},
		saveData() {
			var system_id = jQuery("#grid-table").jqGrid('getCell', selRow, 'system_id');
			var id_project = this.id_project;
			// bring editable false to all column
			jQuery("#grid-table").saveRow(selRow, {
				url: '/api/projects/update?_id_project=' + id_project + '&system_id=' + system_id,
				mtype: "GET",
			})
			setTimeout(() => {
				jQuery("#grid-table").jqGrid('setGridParam', { datatype: 'json' }).trigger('reloadGrid');
			}, 100);
			$('.btn-action').addClass('d-none'); selRow = null;
		},
		columnSearch() {
			if (!this.toggle) {
				$('.btn-filter-column').removeClass('btn-light');
				$('.btn-filter-column').addClass('btn-primary');
				$("#grid-table").jqGrid('filterToolbar', {
					stringResult: true,
					searchOnEnter: true,
					defaultSearch: "cn"
				});
				$('.ui-search-input input').attr('size', '16');
				$('.ui-search-input input').attr('placeholder', ' ...');
				$('.ui-th-column').addClass('p-2');
				this.toggle = true;
			} else {
				$('.btn-filter-column').removeClass('btn-primary');
				$('.btn-filter-column').addClass('btn-light');
				$("#grid-table").jqGrid('destroyFilterToolbar');
				$('.ui-th-column').removeClass('p-2');
				this.toggle = false;
			}
		},
		deleteData() {
			jQuery("#grid-table").restoreRow(selRow);
			var system_id = jQuery("#grid-table").jqGrid('getCell', selRow, 'system_id');
			var id_project = this.id_project;
			jQuery("#grid-table").jqGrid('delGridRow', selRow, {
				url: '/api/projects/delete?_id_project=' + id_project + '&system_id=' + system_id,
				mtype: "GET",
				// csrf
			});
		},
		logData() {
			var system_id = jQuery("#grid-table").jqGrid('getCell', selRow, 'system_id');
			var id_project = this.id_project;
			this.$router.push({
				name: 'Projects/LogProjects', params: {
					id: id_project,
					system_id: system_id
				},
				query: {
					system_id: system_id
				}
			})
		},
		getTemplate() {
			Projects.getTemplate(this.id_project).then((res) => {
				res.data.forEach(item => {
					if (item.id == this.layout_template) {
						item.name += ' (Active)'
					}
				});
				this.list_layout_template = res.data;
			});
		},
		saveTemplate() {
			var colModel = $("#grid-table").jqGrid('getGridParam', 'colModel');
			Projects.saveTemplate(this.id_project, this.layout_template, colModel)
		},
		deleteTemplate() {
			Projects.deleteTemplate(this.id_project, this.layout_template)
			sessionStorage.removeItem('table-template-' + this.id_project);
			this.layout_template = ''
			location.reload();
		},
		changeTemplate(id) {
			if (id == 0) {
				sessionStorage.removeItem('table-template-' + this.id_project);
				this.layout_template = '';
			} else {
				sessionStorage.setItem('table-template-' + this.id_project, id);
				this.layout_template = id
			}
			location.reload();
		},
		NewTemplate() {
			var colModel = $("#grid-table").jqGrid('getGridParam', 'colModel');
			Projects.NewTemplate(this.id_project, this.template_name, colModel).then((res) => {
				this.getTemplate()
				// this.template_name = ''
			});
			$('#addTemplate').modal('hide')
		},
		onInputSingle(id, value) {
			this.value_data[id] = []
			Projects.filter(this.id_project, value).then((res) => {
				if(id == 0){
					this.column_data_0 = res.data 
				}
				if(id == 1){
					this.column_data_1 = res.data 
				}
				if(id == 2){
					this.column_data_2 = res.data 
				}
				if(id == 3){
					this.column_data_3 = res.data 
				}
				if(id == 4){
					this.column_data_4 = res.data 
				}
			});
		},
		resetFilter() {
			this.curr_filt = 0
			$('.filter-1').addClass('d-none')
			$('.filter-2').addClass('d-none')
			$('.filter-3').addClass('d-none')
			$('.filter-4').addClass('d-none')
			this.column_value = []
			this.value_data = []
			this.column_data_0 = []
			this.column_data_1 = []
			this.column_data_2 = []
			this.column_data_3 = []
			this.column_data_4 = []
			jQuery("#grid-table").jqGrid('setGridParam', { 
				datatype: 'json',
				postData: {
					filters: JSON.stringify({ 
						"groupOp": "AND", 
						"rules": []
					})
				}
			}).trigger('reloadGrid');
		},
		saveFilter() {
			this.column_value[0]
			var _filters = []
			if(this.column_value[0]){
				if(this.value_data[0]){
					_filters.push({ "field": this.column_value[0].name, "op": "cn", "data": this.value_data[0][0] })
				}
			}
			if(this.column_value[1]){
				if(this.value_data[1]){
					_filters.push({ "field": this.column_value[1].name, "op": "cn", "data": this.value_data[1][0] })
				}
			}
			if(this.column_value[2]){
				if(this.value_data[2]){
					_filters.push({ "field": this.column_value[2].name, "op": "cn", "data": this.value_data[2][0] })
				}
			}
			if(this.column_value[3]){
				if(this.value_data[3]){
					_filters.push({ "field": this.column_value[3].name, "op": "cn", "data": this.value_data[3][0] })
				}
			}
			if(this.column_value[4]){
				if(this.value_data[4]){
					_filters.push({ "field": this.column_value[4].name, "op": "cn", "data": this.value_data[4][0] })
				}
			}

			jQuery("#grid-table").jqGrid('setGridParam', { 
				datatype: 'json',
				postData: {
					filters: JSON.stringify({ 
						"groupOp": "AND", 
						"rules": _filters
					})
				}
			}).trigger('reloadGrid');
		},
		addFilter() {
			this.curr_filt++
			$('.filter-'+this.curr_filt).removeClass('d-none')
		},
	},
	created() {
		this.layout_template = (sessionStorage.getItem('table-template-' + this.id_project) ? sessionStorage.getItem('table-template-' + this.id_project) : '');
		setTimeout(() => {
			Projects.column(this.id_project, this.layout_template).then((res) => {
				this.project = res.data;
				this.column_options = res.data
				this.getDataGrid();
				sessionStorage.getItem('data-layout-mode') == 'dark' ? $('.table-responsive').css('filter', 'invert(0.9)') : ''
			});
		}, 1);
		this.getTemplate()
	},
};
</script>

<style></style>