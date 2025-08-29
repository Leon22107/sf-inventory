<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inventory-0.5</title>
  <!-- DataTables CSS -->
  {{-- <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css"> --}}
  <!-- Fontawesome -->
  {{-- <script src="https://kit.fontawesome.com/65afa8a50f.js" crossorigin="anonymous"></script> --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  {{-- @include('layout.component.navbar') --}}
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  @include('layout.component.sidebar')

  <div class="content-wrapper">

    <!-- Main content -->
    <main class="main-content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </main>
    <!-- /.content -->

  </div>
  <!-- /.content-wrapper -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 4 -->

<!-- DataTables JS -->
{{-- <script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script> --}}
{{-- <script src="{{ asset('resources/js/app.css') }}"></script> --}}

</body>
</html>
