<!DOCTYPE html>
<html>
<head>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .navbar {
        width: 100%;
        background: #0066cc;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
    }

    .navbar .logo {
        font-size: 22px;
        font-weight: bold;
    }

    .navbar .nav-links {
        list-style: none;
        display: flex;
        gap: 25px;
        margin: 0;
        padding: 0;
    }

    .navbar .nav-links li a {
        color: white;
        text-decoration: none;
        font-size: 16px;
        transition: 0.3s;
    }

    .navbar .nav-links li a:hover {
        text-decoration: underline;
    }
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">Tiket Bus</div>

    <ul class="nav-links">
        <li><a href="../beranda.php">Beranda</a></li>
        <li><a href="../penumpang/index.php">Penumpang</a></li>
        <li><a href="../bus/index.php">Bus</a></li>
        <li><a href="../jadwal/index.php">Jadwal</a></li>
        <li><a href="../pemesanan/index.php">Pemesanan</a></li>
        <li><a href="../pembayaran/index.php">Pembayaran</a></li>
    </ul>
</nav>

</body>
</html>
