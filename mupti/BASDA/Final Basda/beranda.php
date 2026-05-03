
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            background: #f5f5f5;
        }
        .judul {
            background: white;
            padding: 40px;
            margin: 30px auto;
            width: 80%;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
        }
        .judul h1 {
            color: #0066cc;
            margin-bottom: 10px;
        }
        .judul p {
            font-size: 18px;
            color: #333;
        }
        .menu-box {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .card {
            background: white;
            width: 200px;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            font-size: 18px;
            text-decoration: none;
            color: #0066cc;
            border: 2px solid #0066cc;
            transition: 0.3s;
        }
        .card:hover {
            background: #0066cc;
            color: white;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="judul">
    <h1>Selamat Datang di Sistem Tiket Bus</h1>
    <p>Kelola data seperti Penumpang, Bus, Jadwal, Pemesanan, dan Pembayaran melalui menu yang tersedia.</p>

    <div class="menu-box">
        <a class="card" href="/Final Basda/bus/index.php">Bus</a>
        <a class="card" href="/Final Basda/jadwal/index.php">Jadwal</a>
        <a class="card" href="/Final Basda/penumpang/index.php">Penumpang</a>
        <a class="card" href="/Final Basda/pemesanan/index.php">Pemesanan</a>
        <a class="card" href="/Final Basda/pembayaran/index.php">Pembayaran</a>
    </div>
</div>

</body>
</html>
