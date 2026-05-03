<?php
include "komposisi_teater.php";

$penyelenggara = new Penyelenggara();

// 10 DATA TEATER
$penyelenggara->add_teater("The Phantom Stage", "Drama", "Studio A", 12);
$penyelenggara->add_teater("Galaxy Warrior", "Sci-Fi", "Studio B", 8);
$penyelenggara->add_teater("Love In Chaos", "Romance", "Studio C", 10);
$penyelenggara->add_teater("Shadow Hunter", "Action", "Studio D", 14);
$penyelenggara->add_teater("Silent Whisper", "Horor", "Studio E", 9);
$penyelenggara->add_teater("Dance of Flames", "Musikal", "Studio F", 18);
$penyelenggara->add_teater("Mind Puzzle", "Thriller", "Studio G", 7);
$penyelenggara->add_teater("The Comedy Night", "Komedi", "Studio H", 5);
$penyelenggara->add_teater("Legend of Arafura", "Fantasi", "Studio I", 11);
$penyelenggara->add_teater("Broken Mirror", "Psikologi", "Studio J", 6);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Teater</title>

    <style>
        body {
            background: #f0f6ff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
        }

        .judul {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul h2 {
            background: #ffd56b;
            display: inline-block;
            padding: 12px 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.15);
        }

        table {
            width: 85%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        }

        th {
            background: #ffb400;
            color: white;
            padding: 12px;
            font-size: 16px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #fff7e6;
        }

        tr:hover {
            background: #ffe2a8;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="judul">
    <h2>DATA TEATER (KOMPOSISI)</h2>
</div>

<table>
    <tr>
        <th>No</th>
        <th>Nama Teater</th>
        <th>Genre</th>
        <th>Studio</th>
        <th>Jumlah Pemain</th>
    </tr>

    <?php
    $no = 1;
    foreach ($penyelenggara->get_teater() as $t) {
        echo "
        <tr>
            <td>$no</td>
            <td>{$t->nama}</td>
            <td>{$t->genre}</td>
            <td>{$t->studio}</td>
            <td>{$t->jumlah_pemain}</td>
        </tr>";
        $no++;
    }
    ?>
</table>

</body>
</html>
