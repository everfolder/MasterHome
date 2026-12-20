<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('/bootstrap-5.0.2-dist/css/bootstrap.css')}}">
    <link rel="stylesheet" href="{{asset('/bootstrap-5.0.2-dist/js/bootstrap.bundle.js')}}">
    <title>@yield('title')</title>
</head>
@include('layout.navbar')
<body>
    @yield('content')
</body>
@include('layout.footer')
</html>
