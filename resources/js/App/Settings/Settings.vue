<template>
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Settings</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item active">Settings</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link text-body active" data-bs-toggle="tab" href="#personalDetails"
                                        role="tab">
                                        <i class=" ri-account-circle-line align-middle"></i>
                                        Personal Information
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-body" data-bs-toggle="tab" href="#changePassword" role="tab">
                                        <i class=" ri-lock-password-line align-middle"></i>
                                        Change Password
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-body" data-bs-toggle="tab" href="#user-management" role="tab">
                                        <i class=" ri-user-settings-line align-middle"></i>
                                        User Management
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body p-4">
                            <div class="tab-content">
                                <div class="tab-pane active" id="personalDetails" role="tabpanel">
                                    <form action="javascript:void(0);">
                                        <div class="row">
                                            <div class="col-lg-6 row">
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label for="fullname" class="form-label">Full
                                                            Name</label>
                                                        <input type="text" class="form-control" id="fullname"
                                                            v-model="personal_data.name">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label for="email" class="form-label">Email</label>
                                                        <input type="email" class="form-control" id="email"
                                                            v-model="personal_data.email">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label for="phone" class="form-label">Phone Number</label>
                                                        <input type="number" class="form-control" id="phone"
                                                            v-model="personal_data.phone">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label for="address" class="form-label">Address</label>
                                                        <textarea class="form-control" id="address" rows="3"
                                                            v-model="personal_data.address"></textarea>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="hstack gap-2">
                                                        <button type="submit" @click="savePersonalData"
                                                            class="btn btn-primary">Save</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--end row-->
                                    </form>
                                </div>
                                <!--end tab-pane-->
                                <div class="tab-pane" id="changePassword" role="tabpanel">
                                    <form action="javascript:void(0);">
                                        <div class="row g-2">
                                            <div class="col-lg-4">
                                                <div>
                                                    <label for="oldpasswordInput" class="form-label">Old
                                                        Password*</label>
                                                    <input type="password" class="form-control" id="oldpasswordInput"
                                                        placeholder="Enter current password"
                                                        v-model="password.old_password">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-4">
                                                <div>
                                                    <label for="newpasswordInput" class="form-label">New
                                                        Password*</label>
                                                    <input type="password" class="form-control" id="newpasswordInput"
                                                        placeholder="Enter new password" v-model="password.new_password">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-4">
                                                <div>
                                                    <label for="confirmpasswordInput" class="form-label">Confirm
                                                        Password*</label>
                                                    <input type="password" class="form-control" id="confirmpasswordInput"
                                                        placeholder="Confirm password" v-model="password.confirm_password">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12 mt-3">
                                                <button type="submit" @click="changePassword" class="btn btn-primary">Change
                                                    Password</button>
                                            </div>
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </form>
                                </div>
                                <!--end tab-pane-->
                                <div class="tab-pane" id="user-management" role="tabpanel">
                                    <!-- button -->
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#addUserModal">
                                            <i class=" ri-user-add-line align-middle"></i>
                                            Add User
                                        </button>
                                    </div>
                                    <div class="table-responsive mt-2">
                                        <table class="table table-striped table-nowrap align-middle mb-0">
                                            <thead class="bg-primary text-white">
                                                <tr>
                                                    <th scope="col">No.</th>
                                                    <th scope="col">Username</th>
                                                    <th scope="col">Full Name</th>
                                                    <th scope="col">Role</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, index) in admin" :key="index">
                                                    <td class="fw-medium">{{ index+1 }}</td>
                                                    <td>{{ item.username }}</td>
                                                    <td>{{ item.name }}</td>
                                                    <td v-if="item.role == 'admin'">administrator</td>
                                                    <td v-if="item.role != 'admin'">{{ item.role }}</td>
                                                    <td>
                                                        <span class="badge bg-success"
                                                            v-if="item.status == 'active'">Active</span>
                                                        <span class="badge bg-danger" v-if="item.status != 'active'">Non
                                                            Active</span>
                                                    </td>
                                                    <td>
                                                        <!-- button hapus -->
                                                        <button type="button" class="btn btn-danger btn-sm" @click="preDeleteUser(item.id, item.name)"
                                                            data-bs-toggle="modal" data-bs-target="#deleteModal" >
                                                            <i class="fas fa-trash-alt"></i>
                                                            Delete
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <!-- showing  -->
                                        <p class="text-muted mt-2">Showing 1 to 1 of 1 entries</p>
                                    </div>
                                </div>
                                <!--end tab-pane-->
                                <!-- <div class="tab-pane" id="privacy" role="tabpanel">
                                    <div class="mb-4 pb-2">
                                        <h5 class="card-title text-decoration-underline mb-3">Security:</h5>
                                        <div class="d-flex flex-column flex-sm-row mb-4 mb-sm-0">
                                            <div class="flex-grow-1">
                                                <h6 class="fs-13 mb-1">Two-factor Authentication</h6>
                                                <p class="text-muted">Two-factor authentication is an enhanced
                                                    security meansur. Once enabled, you'll be required to give
                                                    two types of identification when you log into Google
                                                    Authentication and SMS are Supported.</p>
                                            </div>
                                            <div class="flex-shrink-0 ms-sm-3">
                                                <a href="javascript:void(0);" class="btn btn-sm btn-primary">Enable
                                                    Two-facor
                                                    Authentication</a>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column flex-sm-row mb-4 mb-sm-0 mt-2">
                                            <div class="flex-grow-1">
                                                <h6 class="fs-13 mb-1">Secondary Verification</h6>
                                                <p class="text-muted">The first factor is a password and the
                                                    second commonly includes a text with a code sent to your
                                                    smartphone, or biometrics using your fingerprint, face, or
                                                    retina.</p>
                                            </div>
                                            <div class="flex-shrink-0 ms-sm-3">
                                                <a href="javascript:void(0);" class="btn btn-sm btn-primary">Set
                                                    up secondary method</a>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column flex-sm-row mb-4 mb-sm-0 mt-2">
                                            <div class="flex-grow-1">
                                                <h6 class="fs-13 mb-1">Backup Codes</h6>
                                                <p class="text-muted mb-sm-0">A backup code is automatically
                                                    generated for you when you turn on two-factor authentication
                                                    through your iOS or Android Twitter app. You can also
                                                    generate a backup code on twitter.com.</p>
                                            </div>
                                            <div class="flex-shrink-0 ms-sm-3">
                                                <a href="javascript:void(0);" class="btn btn-sm btn-primary">Generate backup
                                                    codes</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <h5 class="card-title text-decoration-underline mb-3">Application
                                            Notifications:</h5>
                                        <ul class="list-unstyled mb-0">
                                            <li class="d-flex">
                                                <div class="flex-grow-1">
                                                    <label for="directMessage" class="form-check-label fs-14">Direct
                                                        messages</label>
                                                    <p class="text-muted">Messages from people you follow</p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="directMessage" checked />
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="d-flex mt-2">
                                                <div class="flex-grow-1">
                                                    <label class="form-check-label fs-14" for="desktopNotification">
                                                        Show desktop notifications
                                                    </label>
                                                    <p class="text-muted">Choose the option you want as your
                                                        default setting. Block a site: Next to "Not allowed to
                                                        send notifications," click Add.</p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="desktopNotification" checked />
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="d-flex mt-2">
                                                <div class="flex-grow-1">
                                                    <label class="form-check-label fs-14" for="emailNotification">
                                                        Show email notifications
                                                    </label>
                                                    <p class="text-muted"> Under Settings, choose Notifications.
                                                        Under Select an account, choose the account to enable
                                                        notifications for. </p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="emailNotification" />
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="d-flex mt-2">
                                                <div class="flex-grow-1">
                                                    <label class="form-check-label fs-14" for="chatNotification">
                                                        Show chat notifications
                                                    </label>
                                                    <p class="text-muted">To prevent duplicate mobile
                                                        notifications from the Gmail and Chat apps, in settings,
                                                        turn off Chat notifications.</p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="chatNotification" />
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="d-flex mt-2">
                                                <div class="flex-grow-1">
                                                    <label class="form-check-label fs-14" for="purchaesNotification">
                                                        Show purchase notifications
                                                    </label>
                                                    <p class="text-muted">Get real-time purchase alerts to
                                                        protect yourself from fraudulent charges.</p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="purchaesNotification" />
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h5 class="card-title text-decoration-underline mb-3">Delete This
                                            Account:</h5>
                                        <p class="text-muted">Go to the Data & Privacy section of your profile
                                            Account. Scroll to "Your data & privacy options." Delete your
                                            Profile Account. Follow the instructions to delete your account :
                                        </p>
                                        <div>
                                            <input type="password" class="form-control" id="passwordInput"
                                                placeholder="Enter your password" value="make@321654987"
                                                style="max-width: 265px;">
                                        </div>
                                        <div class="hstack gap-2 mt-3">
                                            <a href="javascript:void(0);" class="btn btn-soft-danger">Close &
                                                Delete This Account</a>
                                            <a href="javascript:void(0);" class="btn btn-light">Cancel</a>
                                        </div>
                                    </div>
                                </div> -->
                                <!--end tab-pane-->
                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <!--end row-->

        </div>
        <!-- container-fluid -->
        <!-- Modal -->
        <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addUserModalLabel">Create New User</h5>
                    </div>
                    <div class="modal-body">
                        <form class="row">
                            <div class="mb-3 col-12">
                                <label for="recipient-name" class="col-form-label">Name:</label>
                                <input type="text" class="form-control" id="recipient-name" v-model="create_post.name">
                            </div>
                            <div class="mb-3 col-6">
                                <label for="recipient-username" class="col-form-label">Username:</label>
                                <input type="text" class="form-control" id="recipient-username" v-model="create_post.username">
                            </div>
                            <div class="mb-3 col-6">
                                <label for="recipient-email" class="col-form-label">Email:</label>
                                <input type="email" class="form-control" id="recipient-email" v-model="create_post.email">
                            </div>
                            <div class="mb-3 col-6">
                                <label for="recipient-password" class="col-form-label">Password:</label>
                                <input type="password" class="form-control" id="recipient-password" v-model="create_post.password">
                            </div>
                            <div class="mb-3 col-6">
                                <label for="recipient-confirm-password" class="col-form-label">Confirm Password:</label>
                                <input type="password" class="form-control" id="recipient-confirm-password" v-model="create_post.confirm_password">
                            </div>
                            <div class="mb-3">
                                <label for="recipient-role" class="col-form-label">Role:</label>
                                <select class="form-select" id="recipient-role" v-model="create_post.role">
                                    <option value="">Select Role</option>
                                    <option value="admin">Administrator</option>
                                    <option value="project_manager">Project Manager</option>
                                    <option value="management">Management</option>
                                    <option value="finance">Finance</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" @click="addNew">Save</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Delete User</h5>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete <span class="txt_delete_user"></span></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" @click="deleteUser">Yes</button>
                    </div>
                </div>
            </div>
        </div>


    </div><!-- End Page-content -->
</template>
<script>
import User from '../../Api/Auth/User';
export default {
    name: "Settings",
    data() {
        return {
            msg: "Welcome to Your Vue.js App",
            personal_data: [],
            password: {
                old_password: "",
                new_password: "",
                confirm_password: "",
            },
            create_post: {
                username: "",
                name: "",
                email: "",
                password: "",
                confirm_password: "",
                role: ""
            },
            admin: [],
            deleteId: "",
        };
    },
    methods: {
        async getAdmin() {
            let response = await User.getAdmin();
            this.admin = response.data;
        },
        async getPersonalData() {
            var session = JSON.parse(localStorage.getItem("auth"));
            let response = await User.getPersonalData(session['id']);
            this.personal_data = response.data;
        },
        savePersonalData() {
            var session = JSON.parse(localStorage.getItem("auth"));
            User.savePersonalData(session['id'], this.personal_data);
            // info
            alert("Data saved successfully");
        },
        async changePassword() {
            // check password if not same
            if (this.password.new_password != this.password.confirm_password) {
                alert("Password not same");
                return;
            }
            var session = JSON.parse(localStorage.getItem("auth"));
            let response = await User.changePassword(session['id'], this.password);
            if (response.status == 200) {
                alert(response.data.message);
            } else {
                alert("Password not changed");
            }
        },
        async addNew() {
            if (this.create_post.password != this.create_post.confirm_password) {
                alert("Password not same");
                return;
            }
            User.addNew(this.create_post).then((response) => {
                alert("User created successfully");
                $('#addUserModal').modal('hide')
                this.getAdmin();
            }).catch((error) => {
                alert("User not created");
            });
        },
        preDeleteUser(id, name){
            this.deleteId = id;
            $('.txt_delete_user').html(name);
            $('#deleteModal').modal('show')
        },
        deleteUser(){
            User.deleteUser(this.deleteId).then((response) => {
                // alert("User deleted successfully");
                $('#deleteModal').modal('hide')
                this.getAdmin();
            }).catch((error) => {
                alert("User not deleted");
            });
        }
    },
    mounted() {
        this.getPersonalData();
        this.getAdmin()
    },
};
</script>
