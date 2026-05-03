<?php
class InputException extends Exception {}
class HargaException extends Exception {}

class MenuRestoran {
    private $nama, $nim, $email;

    public function __construct($nama, $nim, $email) {
        $this->nama  = $nama;
        $this->nim   = $nim;
        $this->email = $email;
    }

    public function getAllData() {
        return [
            $this->nama,
            $this->nim,
            $this->email
        ];
    }

    public static function tampilkanDataTable($data) {
        echo "
        <style>
            table { border-collapse: collapse; width: 65%; }
            th { background: darkorange; padding: 8px; color: white; }
            td { padding: 6px; }
        </style>

        <table border='1' cellpadding='6' style='text-align:center'>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
            </tr>
        ";

        $no = 1;
        foreach ($data as $d) {
            $row = $d->getAllData();
            echo "<tr>
                    <td>$no</td>
                    <td>{$row[0]}</td>
                    <td>{$row[1]}</td>
                    <td>{$row[2]}</td>
                </tr>";
            $no++;
        }
        echo "</table><br>";
    }
}

function tambahMenu($nama, $nim, $email, &$log) {
    try {
        if (!$nama || !$nim || !$email)
            throw new InputException("Tidak boleh ada field kosong");

        if (!str_contains($email, "@") || !str_contains($email, ".com"))
            throw new HargaException("Format email harus mengandung @ dan .com");

        $log[] = "✔ Data ditambahkan: $nama";
        return new MenuRestoran($nama, $nim, $email);

    } catch (Exception $e) {
        $log[] = "✘ Gagal menambah ($nama): " . $e->getMessage();
        return new MenuRestoran(
            $nama ?: "-",
            $nim ?: "-",
            $email ?: "-"
        );
    }
}

$data = [];
$log = [];
$input = [
    ["Rayhan",  "230101001", "rayhan@&.com"],
    ["Aulia",   "230101002", "aulia@&.com"],
    ["Dewi",    "230101003", "dewi@"],    
    ["Bagas",   "230101004", "bagas@&.com"],
    ["Salsa",   "230101005", "salsa@&.com"],             
];

foreach ($input as $i) {
    $data[] = tambahMenu($i[0], $i[1], $i[2], $log);
}

echo "<h1>📘 Sistem Data Mahasiswa</h1><hr>";
echo "<h3>📋 Tabel Data Mahasiswa</h3>";
MenuRestoran::tampilkanDataTable($data);

echo "<h3>📝 Log Aktivitas</h3><pre>";
foreach ($log as $l) echo $l . "\n";
echo "</pre>";

echo "<h3>📌 Proses Selesai</h3>"; 