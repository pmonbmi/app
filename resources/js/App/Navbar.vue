<template>
<div class="app-menu navbar-menu">
			<!-- LOGO -->
			<div class="navbar-brand-box">
				<!-- Dark Logo-->
				<router-link to="/" class="logo logo-dark">
					<span class="logo-sm">
						<img src="assets/images/logo-sm.png" alt="" height="22">
					</span>
					<span class="logo-lg">
						<img src="assets/images/logo-pmon-dark.png" alt="" height="40" style="opacity: 90%;">
					</span>
				</router-link>
				<!-- Light Logo-->
				<router-link to="/" class="logo logo-light">
					<span class="logo-sm">
						<img src="assets/images/logo-sm.png" alt="" height="22">
					</span>
					<span class="logo-lg">
						<img src="assets/images/logo-light.png" alt="" height="40" style="opacity: 90%;">
					</span>
				</router-link>
				<button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
					<i class="ri-record-circle-line"></i>
				</button>
			</div>

			<div id="scrollbar">
				<div class="container-fluid">
					<div id="two-column-menu">
					</div>
					<ul class="navbar-nav" id="navbar-nav" v-if="role == 'admin' || role == 'project_manager'">
						<li class="menu-title"><span data-key="t-menu">Menu</span></li>
						<li class="nav-item">
							<router-link class="nav-link menu-link" to="/">
								<i class="bx bxs-dashboard"></i> <span data-key="t-dashboards">Dashboards</span>
							</router-link>
						</li>

						<li class="nav-item">
							<a class="nav-link menu-link" href="#sidebarLanding" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLanding">
								<i class="bx bx-layer"></i> <span data-key="t-landing">Projects</span>
							</a>
							<div class="collapse menu-dropdown" id="sidebarLanding">
								<ul class="nav nav-sm flex-column">
									<li class="nav-item">
										<router-link to="/projects/tower" class="nav-link" data-key="t-one-page"> Tower </router-link>
									</li>
									<li class="nav-item">
										<router-link to="/projects/fiber" class="nav-link" data-key="t-one-page"> Fiber </router-link>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<router-link to="/projectsstatus" class="nav-link menu-link" >
								<i class="bx bxs-bar-chart-alt-2"></i> <span data-key="t-tasks">Projects Status</span>
							</router-link>
						</li>
						<li class="nav-item">
							<a class="nav-link menu-link" href="#sidebarLanding" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLanding">
								<i class="bx bx-layer"></i> <span data-key="t-landing">Task</span>
							</a>
							<div class="collapse menu-dropdown" id="sidebarLanding">
								<ul class="nav nav-sm flex-column">
									<li class="nav-item">
										<router-link to="/tasks/tower" class="nav-link" data-key="t-one-page"> Tower </router-link>
									</li>
									<li class="nav-item">
										<router-link to="/tasks/fiber" class="nav-link" data-key="t-one-page"> Fiber </router-link>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<router-link to="/filemanager" class="nav-link menu-link" >
								<i class="bx bx-folder-open"></i> <span data-key="t-dashboards">File Manager</span>
							</router-link>
						</li>
						<li class="nav-item">
							<router-link to="/acceptance" class="nav-link menu-link" >
								<i class="bx bx-file"></i> <span data-key="t-dashboards">Acceptance</span>
							</router-link>
						</li>
						<li class="nav-item">
							<router-link to="/achievement" class="nav-link menu-link" >
								<i class="bx bx-archive"></i> <span data-key="t-dashboards">Achievement</span>
							</router-link>
						</li>
						<li class="nav-item">
							<a class="nav-link menu-link" href="#sidebarLanding2" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLanding">
								<i class="bx bx-user-pin"></i> <span data-key="t-landing">Sub-Con</span>
							</a>
							<div class="collapse menu-dropdown" id="sidebarLanding2">
								<ul class="nav nav-sm flex-column">
									<li class="nav-item">
										<router-link to="/subcon/personal" class="nav-link" data-key="t-one-page"> Personal </router-link>
									</li>
									<li class="nav-item">
										<router-link to="/subcon/group" class="nav-link" data-key="t-one-page"> Group (Perusahaan) </router-link>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<router-link to="/settings" class="nav-link menu-link" >
								<i class="bx bxs-cog"></i> <span data-key="t-tasks">Settings</span>
							</router-link>
						</li>
						<li class="nav-item">
							<router-link to="/knowledge" class="nav-link menu-link" >
								<i class="bx bxs-file"></i> <span data-key="t-tasks">Knowledge Based</span>
							</router-link>
						</li>
					</ul>
					<ul class="navbar-nav" id="navbar-nav" v-if="role == 'finance'">
						<li class="menu-title"><span data-key="t-menu">Menu</span></li>
						<li class="nav-item">
							<router-link class="nav-link menu-link" to="/">
								<i class="bx bxs-dashboard"></i> <span data-key="t-dashboards">Dashboards</span>
							</router-link>
						</li>

						<li class="nav-item">
							<router-link to="/projectsstatus" class="nav-link menu-link" >
								<i class="bx bxs-bar-chart-alt-2"></i> <span data-key="t-tasks">Projects Status</span>
							</router-link>
						</li>
					</ul>
					<ul class="navbar-nav" id="navbar-nav" v-if="role == 'management'">
						<li class="menu-title"><span data-key="t-menu">Menu</span></li>
						<li class="nav-item">
							<router-link class="nav-link menu-link" to="/">
								<i class="bx bxs-dashboard"></i> <span data-key="t-dashboards">Dashboards</span>
							</router-link>
						</li>

						<li class="nav-item">
							<router-link to="/projectsstatus" class="nav-link menu-link" >
								<i class="bx bxs-bar-chart-alt-2"></i> <span data-key="t-tasks">Projects Status</span>
							</router-link>
						</li>
						<li class="nav-item">
							<router-link to="/acceptance" class="nav-link menu-link" >
								<i class="bx bx-file"></i> <span data-key="t-dashboards">Acceptance</span>
							</router-link>
						</li>
						<li class="nav-item">
							<router-link to="/achievement" class="nav-link menu-link" >
								<i class="bx bx-archive"></i> <span data-key="t-dashboards">Achievement</span>
							</router-link>
						</li>
					</ul>
				</div>
				<!-- Sidebar -->
			</div>

			<div class="sidebar-background"></div>
		</div>
</template>
<script>
export default {
	name: 'Navbar',
	data() {
		return {
			role: JSON.parse(localStorage.getItem('auth'))['role'],
		}
	},
}
</script>