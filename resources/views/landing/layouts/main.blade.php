<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UC-SPARK</title>

    <!-- All CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>

    <!-- Navbar Start -->
    @include('landing.layouts.navbar')
    <!-- Navbar End -->

    <!-- Content -->
    @yield('content-landing')
    <!-- Content End -->

    <!-- Footer Start -->
    @include('landing.layouts.footer')
    <!-- Footer End -->

    <!-- All Js -->
    
    @stack('scripts')

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#prasaranaTable').DataTable();

            // Filter berdasarkan Jenis
            $('#filterJenis').on('change', function() {
                var jenis = $(this).val();
                table.column(2).search(jenis).draw();
            });

            // Filter berdasarkan Status
            $('#filterStatus').on('change', function() {
                var status = $(this).val();
                table.column(3).search(status).draw();
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            var table = $('#saranaTable').DataTable();

            // Filter berdasarkan Kategori
            $('#filterKategori').on('change', function() {
                var kategori = $(this).val();
                table.column(2).search(kategori).draw();
            });

            // Filter berdasarkan Status
            $('#filterStatus').on('change', function() {
                var status = $(this).val();
                table.column(3).search(status).draw();
            });
        });
    </script>

</body>

</html>
