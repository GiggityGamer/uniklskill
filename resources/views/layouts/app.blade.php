<!-- resources/views/layouts/app.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Dynamic title -->
    <title>{{ $title ?? 'UniKLSkill Portal' }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('fav.ico') }}" type="image/x-icon">
    <!-- Optional: PNG favicon -->
    <!-- <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}"> -->

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/headerstyle.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    @include('layouts.header')

    <!-- Main content -->
    <div class="container mt-5">
        @yield('content')
    </div>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</body>
</html>
