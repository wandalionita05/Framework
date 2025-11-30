<!DOCTYPE html>
<html>
<head>
    <title>Home Page</title>
</head>
<body>

    <h1>Halaman Home</h1>

    <ul>
        <li><a href="{{ route('profile') }}">Ke Halaman Profile</a></li>

        <li>
            <a href="{{ route('produk.detail', 'Laptop') }}">
                Produk: Laptop
            </a>
        </li>

        <li><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
        <li><a href="{{ route('admin.laporan') }}">Admin Laporan</a></li>
    </ul>

</body>
</html>
