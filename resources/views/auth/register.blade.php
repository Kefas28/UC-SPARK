<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>DASHMIN - Bootstrap Admin Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets_admin/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets_admin/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets_admin/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets_admin/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Sign Up Start -->
        <div class="container-fluid">
            <div class="row h-100 align-items-center justify-content-center" style="min-height: 100vh;">
                <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                    <div class="bg-light rounded p-4 p-sm-5 my-4 mx-3">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h3 class="text-primary">UC-SPARK</h3>
                            <h3>Register</h3>
                        </div>
                        <form action="{{ route('register.store') }}" method="POST">
                            @csrf
                            <div class="form-floating mb-3">
                                <select name="role" id="role" class="form-select" required
                                    onchange="showRoleFields()">
                                    <option value="">Select Role</option>
                                    <option value="mahasiswa">Mahasiswa</option>
                                    <option value="dosen">Dosen</option>
                                    <option value="baak">BAAK</option>
                                    <option value="staf">STAF</option>
                                </select>
                                <label for="role">Register as</label>
                            </div>
                            <div class="form-floating mb-3" id="nidn-field" style="display:none;">
                                <input type="text" name="nidn" class="form-control" placeholder="NIDN">
                                <label for="nidn">NIDN</label>
                            </div>
                            <div class="form-floating mb-3" id="nip-field" style="display:none;">
                                <input type="text" name="nip" class="form-control" placeholder="NIP">
                                <label for="nip">NIP</label>
                            </div>
                            <div class="form-floating mb-3" id="nim-field" style="display:none;">
                                <input type="text" name="nim" class="form-control" placeholder="NIM">
                                <label for="nim">NIM</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Nama" required>
                                <label for="name">Nama</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password"
                                    required>
                                <label for="password">Password</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" name="rePassword" class="form-control"
                                    placeholder="Konfirmasi Password" required>
                                <label for="rePassword">Konfirmasi Password</label>
                            </div>
                            <button type="submit" class="btn btn-primary py-3 w-100 mb-4">Register</button>
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif
                            <p class="text-center mb-0">Already have an account? <a href="/login">Login</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sign Up End -->
    </div>

    <!-- SweetAlert2 -->
    @include('sweetalert::alert', ['cdn' => 'https://cdn.jsdelivr.net/npm/sweetalert2@9'])

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets_admin/lib/chart/chart.min.js') }}"></script>
    <script src="{{ asset('assets_admin/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets_admin/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets_admin/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets_admin/lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets_admin/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('assets_admin/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets_admin/js/main.js') }}"></script>

    <script>
        function showRoleFields() {
            var role = document.getElementById('role').value;
            document.getElementById('nidn-field').style.display = (role == 'dosen') ? 'block' : 'none';
            document.getElementById('nip-field').style.display = (role == 'staf') ? 'block' : 'none';
            document.getElementById('nip-field').style.display = (role == 'baak') ? 'block' : 'none';
            document.getElementById('nim-field').style.display = (role == 'mahasiswa') ? 'block' : 'none';
        }
    </script>
</body>

</html>
