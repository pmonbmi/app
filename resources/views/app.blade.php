<!doctype html>
<html lang="en" data-layout="horizontal" data-topbar="light" data-sidebar-size="lg" data-sidebar="light" data-sidebar-image="none" data-preloader="enable">

<head>
	<meta charset="utf-8" />
	<title>BMI - Bach Multi Infrastruktur</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> 
	<!-- App favicon -->
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

	<link href="{{ asset('assets/plugins/jquery-ui/jquery-ui.css') }}" rel="stylesheet" type="text/css" />
	<script src="{{ asset('assets/plugins/jquery-ui/jquery.js') }}"></script>
	<script src="{{ asset('assets/plugins/jquery-ui/jquery-ui.js') }}"></script>
	<!-- Vue css  -->
	<link href="{{ mix('css/all.css') }}" rel="stylesheet" type="text/css" />
	<link href="{{ mix('css/plugins.css') }}" rel="stylesheet" type="text/css" />
	<link href="{{ mix('css/app.css') }}" rel="stylesheet" type="text/css" />
</head>

<body>
	
	<div id="preloader">
		<div id="status">
			<div class="spinner-border text-primary avatar-sm" role="status">
				<span class="visually-hidden">Loading...</span>
			</div>
		</div>
	</div>
	<div id="layout-wrapper">
		<template-header></template-header>
		<template-navbar></template-navbar>
		<div class="vertical-overlay"></div>
		<div class="main-content">
			<router-view></router-view>
			<template-footer></template-footer>
		</div>
	</div>
	<!-- Vue js  -->
	
	<script src="{{ mix('js/all.js') }}" defer></script>
	<script src="{{ mix('js/plugins.js') }}" defer></script>
	<script src="{{ mix('js/app.js') }}"></script>
</body>

</html>