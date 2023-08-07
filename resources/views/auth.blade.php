<!doctype html>
<html lang="en" data-layout="horizontal" data-topbar="light" data-sidebar-size="lg" data-sidebar="light" data-sidebar-image="none" data-preloader="enable">
<head>
    <script>
        if (sessionStorage.getItem('data-layout-mode')) { document.documentElement.setAttribute('data-layout-mode', sessionStorage.getItem('data-layout-mode')); }
    </script>
    <meta charset="utf-8" />
	<title>Sign In - Bach Multi Infrastruktur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

	<link href="{{ mix('css/all.css') }}" rel="stylesheet" type="text/css" />
	<link href="{{ mix('css/auth.css') }}" rel="stylesheet" type="text/css" />

</head>

<body>

    <div class="auth-page-wrapper py-5 d-flex justify-content-center align-items-center min-vh-100">
        <router-view></router-view>
    </div>

    <script src="{{ mix('js/all.js') }}"></script>
    <script src="{{ mix('js/auth.js') }}"></script>
</body>

</html>