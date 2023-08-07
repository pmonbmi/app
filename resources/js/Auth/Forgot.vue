<template>
    <div class="auth-page-content overflow-hidden pt-lg-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card overflow-hidden">
                            <div class="row g-0">

                                <div class="col-lg-6">
                                    <div class="p-lg-5 p-4 h-100" style="background: url('/assets/images/auth-one-bg.jpg'); background-size: 100%; ">
                                        <!-- <div class="bg-overlay" style="opacity: 10%;"></div> -->
                                        <div class="position-relative h-100 d-flex flex-column">
                                            <div class="mb-4">
                                                <a href="/" class="d-block">
                                                    <img src="/assets/images/logo-dark.png" alt="" height="40">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- end col -->

                                <div class="col-lg-6">
                                    <div class="p-lg-5 p-4 mt-5">
                                        <div>
                                            <h5 class="text-primary">Welcome Backs !</h5>
                                            <p class="text-muted">Sign in to continue to BMI Monitoring</p>
                                        </div>

                                        <div class="mt-5">
                                            <form 
                                                class="form-horizontal" 
                                                action="index.html"
                                                method="POST"
                                                @submit.prevent="login"
                                            >

                                                <div class="mb-3">
                                                    <label for="username" class="form-label">Username</label>
                                                    <input type="text" class="form-control" id="username" placeholder="Enter username" v-model="form.username">
                                                </div>

                                                <div class="mb-3">
                                                    <div class="float-end">
                                                        <a href="auth-pass-reset-cover.html" class="text-muted">Forgot password?</a>
                                                    </div>
                                                    <label class="form-label" for="password-input">Password</label>
                                                    <div class="position-relative auth-pass-inputgroup mb-3">
                                                        <input type="password" class="form-control pe-5 password-input" placeholder="Enter password" id="password-input" v-model="form.password">
                                                        <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                                    </div>
                                                </div>

                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="auth-remember-check">
                                                    <label class="form-check-label" for="auth-remember-check">Remember me</label>
                                                </div>

                                                <div class="mt-4">
                                                    <button class="btn btn-success w-100">Sign In</button>
                                                </div>
                                            </form>
                                            <div class="mt-4">
                                                <button class="btn btn-white w-100" style="height: 30px;">
                                                    <!-- <div class="bg-overlay"></div> -->
                                                    <!-- Download Subcon Payment (APK) -->
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!-- end col -->
                            </div>
                            <!-- end row -->
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->

                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
</template>
<script>
import Auth from "../Api/Auth/Auth"
export default {
    name: 'Login',
    data() {
        return {
            form: {
                username: "",
                password: ""
            },
            errors: ''
        };
    },
    methods: {
        login() {
            this.errors = ''
            Auth.login(this.form).then(() => {
                // console.log("login success");
                localStorage.setItem("auth", "true");
                location.href = "/";
            }).catch(error => {
                this.errors = "[" + error.response.status + "] " + error.response.data.message
            });
        }
    },
    mounted() {
        Array.from(document.querySelectorAll("form .auth-pass-inputgroup")).forEach(function (e) {
            Array.from(e.querySelectorAll(".password-addon")).forEach(function (r) {
                r.addEventListener("click", function (r) {
                    var o = e.querySelector(".password-input");
                    "password" === o.type ? (o.type = "text") : (o.type = "password");
                });
            });
        });

    }
}
</script>