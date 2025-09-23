
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Multi-vendor E-commerce Platform">
    <title>dot valley</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('frontend') }}/images/favicon.png" type="image/x-icon">
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('') }}frontend/css/vendor/all.min.css">
    <link rel="stylesheet" href="{{ asset('') }}frontend/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('') }}frontend/css/vendor/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{ asset('') }}frontend/css/custom.css">
    <link rel="stylesheet" href="{{ asset('') }}frontend/css/global.css">
    <link rel="stylesheet" href="{{ asset('') }}frontend/css/responsive.css">
</head>
<body>
    <!-- Topbar Start -->
    @include('frontend.body.topbar')
    <!-- Topbar End -->
    <!-- Middle Topbar Start -->
    @include('frontend.body.middletopbar')
    <!-- Mobile Drawer Overlay & Drawer Mobile Menu-->
    @include('frontend.body.mobilenavbar')
    <!-- Middle Topbar End -->
    @yield('content')
    <!-- Scroll to Top Button -->
    @include('frontend.body.footer')
    
    <button id="scrollToTopBtn" class="scroll-to-top-btn" aria-label="Scroll to top">
      <i class="fa fa-chevron-up"></i>
    </button>
    <!-- JS Libraries -->
    <script src="{{ asset('') }}frontend/js/vendor/jquery-3.7.1.min.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/gh/sadia-haque207/TechvalleyWebsite@main/assets/frontend/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/sadia-haque207/TechvalleyWebsite@main/assets/frontend/js/cart.js"></script> -->
    <script src="{{ asset('') }}frontend/js/app.js"></script> 
    <script src="{{ asset('') }}frontend/js/cart.js"></script> 
    <script src="{{ asset('') }}frontend/js/vendor/all.min.js"></script>
    <script src="{{ asset('') }}frontend/js/vendor/bootstrap.min.js"></script>
    <script src="{{ asset('') }}frontend/js/vendor/swiper-bundle.min.js"></script>
</body>
</html>
