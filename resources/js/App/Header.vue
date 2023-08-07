<template>
	<header id="page-topbar">
		<div class="layout-width">
			<div class="navbar-header">
				<div class="d-flex">
					<!-- LOGO -->
					<div class="navbar-brand-box horizontal-logo">
						<router-link to="/" class="logo logo-dark">
							<span class="logo-sm">
								<img src="/assets/images/logo-sm.png" alt="" height="22">
							</span>
							<span class="logo-lg">
								<img src="/assets/images/logo-pmon-dark.png" alt="" height="40" style="opacity: 90%;">
							</span>
						</router-link>

						<router-link to="/" class="logo logo-light">
							<span class="logo-sm">
								<img src="/assets/images/logo-sm.png" alt="" height="22">
							</span>
							<span class="logo-lg">
								<img src="/assets/images/logo-light.png" alt="" height="40" style="opacity: 90%;">
							</span>
						</router-link>
					</div>

					<button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"
						id="topnav-hamburger-icon">
						<span class="hamburger-icon">
							<span></span>
							<span></span>
							<span></span>
						</span>
					</button>
				</div>

				<div class="d-flex align-items-center">

					<div class="dropdown d-md-none topbar-head-dropdown header-item">
						<button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
							id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
							aria-expanded="false">
							<i class="bx bx-search fs-22"></i>
						</button>
						<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
							aria-labelledby="page-header-search-dropdown">
							<form class="p-3">
								<div class="form-group m-0">
									<div class="input-group">
										<input type="text" class="form-control" placeholder="Search ..."
											aria-label="Recipient's username">
										<button class="btn btn-primary" type="submit"><i
												class="mdi mdi-magnify"></i></button>
									</div>
								</div>
							</form>
						</div>
					</div>

					<div class="ms-1 header-item d-none d-sm-flex">
						<button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
							data-toggle="fullscreen">
							<i class='bx bx-fullscreen fs-22'></i>
						</button>
					</div>

					<div class="ms-1 header-item d-none d-sm-flex">
						<button type="button"
							class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode" @click="setTheme">
							<i class='bx bx-moon fs-22'></i>
						</button>
					</div>


					<div class="dropdown ms-sm-3 header-item topbar-user">
						<button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
							aria-haspopup="true" aria-expanded="false">
							<span class="d-flex align-items-center">
								<img class="rounded-circle header-profile-user" :src="user.avatar" alt="Header Avatar">
								<span class="text-start ms-xl-2">
									<span
										class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ user.name }}</span>
									<span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">{{ user.role }}</span>
								</span>
							</span>
						</button>
						<div class="dropdown-menu dropdown-menu-end">
							<!-- item-->
							<h6 class="dropdown-header">Welcome {{ user.name }}!</h6>
							<a class="dropdown-item" href="javascript:void(0)" @click="logout"><i
									class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
									class="align-middle" data-key="t-logout">Logout</span></a>
						</div>
					</div>
				</div>
			</div>

		</div>
	</header>
	
</template>
<script>
// import Auth.js
import Auth from '../Api/Auth/Auth'
export default {
	name: 'TemplateHeader',
	data() {
		return {
			user: {
				name: JSON.parse(localStorage.getItem('auth'))['name'],
				role: JSON.parse(localStorage.getItem('auth'))['role'],
				avatar: '/assets/images/users/avatar-1.jpg'
			}
		}
	},
	methods: {
		logout() {
			Auth.logout().then(res => {
				window.location.href = '/auth';
			})
			
		},
		setTheme() {
			// data-layout-mode
			sessionStorage.getItem('data-layout-mode') == 'light' ? sessionStorage.setItem('data-layout-mode', 'dark') : sessionStorage.setItem('data-layout-mode', 'light')
			sessionStorage.getItem('data-layout-mode') == 'dark' ? $('.table-responsive').css('filter', 'invert(0.9)') : $('.table-responsive').css('filter', 'invert(0)')

		}
	}
}
</script>