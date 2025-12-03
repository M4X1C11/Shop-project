<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('naslov')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
          crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Custom Christmas CSS -->
    <style>
        body {
            background: linear-gradient(to bottom, #ffe6e6, #fff2e6);
            color: #4b2e2e;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        a {
            text-decoration: none;
            transition: color 0.3s;
        }

        a:hover {
            color: #c82333;
        }

        .navbar {
            background-color: #a83232; /* toplija boja */
            color: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .navbar .nav-link {
            color: #fff;
            margin-left: 0.5rem;
            margin-right: 0.5rem;
            transition: color 0.3s, transform 0.2s;
        }

        .navbar .nav-link:hover {
            color: #ffd700;
            transform: translateY(-2px);
        }

        .navbar .nav-link.active {
            color: #ffd700;
            font-weight: bold;
            border-bottom: 2px solid #ffd700;
        }

        .navbar-brand {
            color: #ffd700;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: #fff;
        }

        .container {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        .card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.3s;
            background-color: #fff8f0;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        .card img {
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .btn-primary {
            background-color: #c82333;
            border: none;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-primary:hover {
            background-color: #a83232;
            transform: translateY(-1px);
        }

        footer {
            background-color: #a83232;
            color: #fff;
            padding: 2rem 0;
            text-align: center;
            margin-top: 3rem;
        }
    </style>
</head>

<body>
    @include('navigation')

    <div class="container">
        @yield('sadrzajStranice')
        @yield('forma')
    </div>

    @include('footer')

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" 
            crossorigin="anonymous"></script>
</body>
</html>
