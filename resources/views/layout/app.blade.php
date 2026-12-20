<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('/bootstrap-5.3.3-dist/css/bootstrap.min.css') }}">
    <title>@yield('title', 'МастерДом')</title>
    <style>
        body {
            background-color: #f6f8f7;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .btn-brand {
            background-color: #108a65;
            border-color: #108a65;
            color: #ffffff;
        }
        .btn-brand:hover {
            background-color: #0d7455;
            border-color: #0d7455;
            color: #ffffff;
        }
        .text-brand {
            color: #108a65 !important;
        }
        .hero-box {
            background-color: #e6f2ec;
            border-radius: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        .hero-circle {
            position: absolute;
            right: -60px;
            top: -40px;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background-color: rgba(16, 138, 101, 0.08);
            pointer-events: none;
        }
        .form-control:focus, .form-select:focus {
            border-color: #108a65;
            box-shadow: 0 0 0 0.2rem rgba(16, 138, 101, 0.15);
        }
    </style>
</head>
<body>
    @include('layout.navbar')

    <main class="flex-grow-1 py-4">
        @yield('content')
    </main>

    @include('layout.footer')

    <script src="{{ asset('/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
