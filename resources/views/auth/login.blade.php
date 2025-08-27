

    {{-- <h2>Login Admin Arsip</h2>

    @if ($errors->any())
        <div style="color: red;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Login</button>
    </form> --}}

 {{-- @extends('layouts.main') --}}

{{-- @section('content') --}}

   <!DOCTYPE html>
      <html lang="en">
        <head>
          <!-- Required meta tags -->
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
          <title>Purple Admin</title>
          <!-- plugins:css -->
          <link rel="stylesheet" href="../../../template/assets/vendors/mdi/css/materialdesignicons.min.css">
          <link rel="stylesheet" href="../../../template/assets/vendors/css/vendor.bundle.base.css">
          <!-- endinject -->
          <!-- Plugin css for this page -->
          <!-- End plugin css for this page -->
          <!-- inject:css -->
          <!-- endinject -->
          <!-- Layout styles -->
          <link rel="stylesheet" href="../../../template/assets/css/demo_1/style.css">
          <!-- End layout styles -->
          <link rel="shortcut icon" href="../../../template/assets/images/favicon.png" />
        </head>
        <body>
          <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
          <div class="content-wrapper d-flex align-items-center auth">
            <div class="row flex-grow w-100 justify-content-center">
              <div class="col-lg-8">
                <div class="card shadow-lg d-flex flex-row overflow-hidden" style="border-radius: 20px;">
                  
                  <!-- Bagian Kiri: Form Login -->
                  <div class="col-md-6 p-5 d-flex flex-column justify-content-center">
                    <div class="brand-logo mb-4">
                      <img src="../../../template/assets/images/logo_arsipin.png" alt=logo>
                      {{-- <img src="../../../template/assets/images/logo.svg" alt="logo"> --}}
                    </div>
                    <h4>Halo! Selamat Datang</h4>
                    <div class="d-flex align-items-start mb-3">
                      <span class="">Login Menggunakan Username dan Password</span>
                      </div>
                      @if ($errors->any())
                        <div style="color: red;">
                            {{ $errors->first() }}
                        </div>
                      @endif
                    <form class="pt-3" method="POST" action="{{ route('login') }}">
                      @csrf
                      <div class="form-group">
                        <input type="text" name="username" class="form-control form-control-lg" placeholder="Username">
                      </div>
                      <div class="form-group">
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Password">
                      </div>
                      <div class="mt-3 text-center">
                        <button type="submit" class="btn btn-simpan btn-lg font-weight-medium w-100 d-flex justify-content-center align-items-center">
                          Login 
                          {{-- <i class="mdi mdi-arrow-right ms-2"></i> --}}
                          </button>
                      </div>
                    </form>
                  </div>

                  <!-- Bagian Kanan: Ilustrasi -->
                  <div class="col-md-6 d-flex align-items-center justify-content-center bg-light">
                    <img src="../../../template/assets/images/Group.png" alt="illustration" class="img-fluid" style="max-height: 400px;">
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- container-scroller -->
      <!-- plugins:js -->
      <script src="../../../template/assets/vendors/js/vendor.bundle.base.js"></script>
      <!-- endinject -->
      <!-- Plugin js for this page -->
      <!-- End plugin js for this page -->
      <!-- inject:js -->
      <script src="../../../template/assets/js/off-canvas.js"></script>
      <script src="../../../template/assets/js/hoverable-collapse.js"></script>
      <script src="../../../template/assets/js/misc.js"></script>
      <script src="../../../template/assets/js/settings.js"></script>
      <script src="../../../template/assets/js/todolist.js"></script>
      <script src="../../../template/assets/js/jquery.cookie.js"></script>
      <!-- endinject -->
    </body>
</html>