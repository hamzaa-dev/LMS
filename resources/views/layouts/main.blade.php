<!DOCTYPE html>

<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jampack - Admin CRM Dashboard Template</title>
    <meta name="description"
        content="A modern CRM Dashboard Template with reusable and flexible components for your SaaS web applications by hencework. Based on Bootstrap." />

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/dist/img/logo.png') }}">
    <link rel="icon" href="{{ asset('assets/dist/img/logo.png') }}" type="image/x-icon">

    <!-- Daterangepicker CSS -->
    <link href="{{ asset('assets/vendors/daterangepicker/daterangepicker.css') }}" rel="stylesheet" type="text/css" />

    <!-- Data Table CSS -->
    <link href="{{ asset('assets/vendors/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/vendors/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}"
        rel="stylesheet" type="text/css" />

    <!-- CSS -->
    <link href="{{ asset('assets/dist/css/style.css') }}" rel="stylesheet" type="text/css">
</head>

<body>
    <!-- Wrapper -->
    <div class="hk-wrapper" data-layout="vertical" data-layout-style="default" data-menu="light" data-footer="simple">

        @include('layouts.header')

        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="hk-pg-wrapper">

            @yield('students.dashboard')
            @yield('teachers.dashboard')
            @yield('admin.dashboard')

            @include('layouts.footer')
        </div>
        <!-- /Main Content -->

    </div>
    <!-- /Wrapper -->


    <!-- jQuery -->
    <script src="https://unpkg.com/feather-icons"></script>

    <script src="{{ asset('assets/vendors/jquery/dist/jquery.min.js') }}"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- FeatherIcons JS -->
    <script src="{{ asset('assets/dist/js/feather.min.js') }}"></script>

    <!-- Fancy Dropdown JS -->
    <script src="{{ asset('assets/dist/js/dropdown-bootstrap-extended.js') }}"></script>

    <!-- Simplebar JS -->
    <script src="{{ asset('assets/vendors/simplebar/dist/simplebar.min.js') }}"></script>

    <!-- Data Table JS -->
    <script src="{{ asset('assets/vendors/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/datatables.net-select/js/dataTables.select.min.js') }}"></script>

    <!-- Daterangepicker JS -->
    <script src="{{ asset('assets/vendors/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/dist/js/daterangepicker-data.js') }}"></script>

    <!-- Amcharts Maps JS -->
    {{-- <script src="{{ asset('assets/vendors/@amcharts/amcharts4/core.js') }}"></script>
    <script src="{{ asset('assets/vendors/@amcharts/amcharts4/maps.js') }}"></script>
    <script src="{{ asset('assets/vendors/@amcharts/amcharts4-geodata/worldLow.js') }}"></script>
    <script src="{{ asset('assets/vendors/@amcharts/amcharts4-geodata/worldHigh.js') }}"></script>
    <script src="{{ asset('assets/vendors/@amcharts/amcharts4/themes/animated.js') }}"></script> --}}

    <!-- Apex JS -->
    <script src="{{ asset('assets/vendors/apexcharts/dist/apexcharts.min.js') }}"></script>

    <!-- Init JS -->
    <script src="{{ asset('assets/dist/js/init.js') }}"></script>
    <script src="{{ asset('assets/dist/js/chips-init.js') }}"></script>
    <script src="{{ asset('assets/dist/js/dashboard-data.js') }}"></script>

    <script>
        feather.replace();
    </script>
</body>

</html>