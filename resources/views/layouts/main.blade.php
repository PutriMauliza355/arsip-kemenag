<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    {{-- Link CSS --}}
    <link rel="stylesheet" href="{{ asset('template/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/css/demo_1/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('template/assets/images/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('template/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">

     <!-- Plugin css for this page -->

     {{-- <link rel="stylesheet" href="../../../assets/vendors/select2/select2.min.css"> --}}
    <link rel="stylesheet" href="{{ asset('template/assets/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/vendors/select2-bootstrap-theme/select2-bootstrap.min.css') }}">
    <!-- End plugin css for this page -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

</head>
<body>

    <div class="container-scroller">
      <!-- partial:../../partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
          {{-- <a class="navbar-brand brand-logo" href="../../index.html"><img src="../../../template/assets/images/logo.svg" alt="logo" /></a> --}}
          {{-- <a class="navbar-brand brand-logo" href="../../index.html"><img src="../../../template/assets/images/logo.png" alt="logo" /></a> --}}
          <a class="navbar-brand brand-logo" href="../../index.html"><img src="../../../template/assets/images/logo_arsipin.png" alt="logo" /></a>

          {{-- <a class="navbar-brand brand-logo-mini" href="../../index.html"><img src="../../../template/assets/images/logo-mini.svg" alt="logo" /></a> --}}
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-stretch">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
          </button>
          
          <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="nav-profile-img">
                  <img src="../../../template/assets/images/faces/face1.jpg" alt="image">
                  <span class="availability-status online"></span>
                </div>
                <div class="nav-profile-text">
                  <p class="mb-1 text-black">{{ Auth::user()->username }}</p>
                </div>
              </a>
              <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                  @csrf
                  <button type="submit" class="dropdown-item">
                      <i class="mdi mdi-logout me-2 text-primary"></i> Signout
                  </button>
                </form>
              </div>
            </li>
            <li class="nav-item d-none d-lg-block full-screen-link">
              <a class="nav-link">
                <i class="mdi mdi-fullscreen" id="fullscreen-button"></i>
              </a>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:../../partials/_settings-panel.html -->
        <!-- partial -->
        <!-- partial:../../partials/_sidebar.html -->
         @include('partials.sidebar')
       
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
             @yield('content')
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:../../partials/_footer.html -->
          @include('partials.footer')
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>

    {{-- Script JS --}}

    <script src="{{ asset('template/assets/js/misc.js') }}"></script>
    <script src="{{ asset('template/assets/js/settings.js') }}"></script>
    <script src="{{ asset('template/assets/js/todolist.js') }}"></script>
    <script src="{{ asset('template/assets/js/jquery.cookie.js') }}"></script>

    <script src="{{ asset('template/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('template/assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('template/assets/js/template.js') }}"></script>

    <script src="{{ asset('template/assets/vendors/select2/select2.min.js') }}" ></script>
    <script src="{{ asset('template/assets/vendors/typeahead.js/typeahead.bundle.min.js') }}"></script>

     <!-- Custom js for this page -->
    <script src="{{ asset('template/assets/js/typeahead.js') }}"></script>
    <script src="{{ asset('template/assets/js/select2.js') }}"></script>
    <script src="{{ asset('template/assets/js/search.js') }}"></script>
    
    <!-- End custom js for this page -->

</body>
</html>
