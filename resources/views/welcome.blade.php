<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
    <h1>Dobrodošli na moju početnu stranicu!</h1>
    <nav>
        <a href="{{ url('/') }}">Home</a> |
        <a href="{{ url('/about') }}">About</a> |
        <a href="{{ url('/shop') }}">Shop</a> |
        <a href="{{ url('/contact') }}">Contact</a>
    </nav>
    <p>Ovo je početna stranica mog prvog domaćeg projekta.</p>
</body>
</html>
