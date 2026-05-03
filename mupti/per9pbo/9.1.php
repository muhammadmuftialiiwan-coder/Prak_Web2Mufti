<?php

// Membuat kelas exception khusus untuk error nama
class namaErorNilai extends Exception {
    // Method untuk menampilkan pesan khusus error nama
    public function pesan(){
        return "Nama tidak boleh kosong";
    }
}

// Kelas utama untuk mengelola data nilai siswa
class PengelolaNilai {
    public $daftarsiswa = []; // Menyimpan data siswa yang valid
    public $logAktivitas = []; // Menyimpan catatan proses & error

    // Fungsi validasi untuk cek nama & nilai
    public function validasiData($inputNama, $inputNilai){

        // Validasi nama tidak boleh kosong
        if ($inputNama == "") {
            $this->logAktivitas[] = "Nama kosong (ERROR)"; // Catat error di log
            throw new namaErorNilai(); // Lempar error khusus nama
        }

        // Validasi nilai harus berupa angka
        if (!is_numeric($inputNilai)) {
            $this->logAktivitas[] = "Nilai '{$inputNilai}' tidak valid"; // Catat kesalahan nilai
            throw new Exception("Masukkan Nilai Berupa Angka"); // Lempar error umum
        }

        // Jika valid → simpan ke dalam array daftarsiswa
        $this->daftarsiswa[] = [
            'nama' => $inputNama,
            'nilai' => $inputNilai
        ];

        // Catat proses berhasil
        $this->logAktivitas[] = "Data Berhasil Ditambahkan: Nama = {$inputNama}, Nilai = {$inputNilai}";
    }
}

// Membuat objek dari class PengelolaNilai
$sistem = new PengelolaNilai();

// Data awal yang akan divalidasi
$daftarsiswa = [
    ['nama'=>'Andi', 'nilai'=>85],         // valid
    ['nama'=>'Budi', 'nilai'=>90],         // valid
    ['nama'=>'Citra', 'nilai'=>'A'],       // ERROR nilai
    ['nama'=>'Dewi', 'nilai'=>75],         // valid
    ['nama'=>'', 'nilai'=>88],             // ERROR nama
];

// Penomoran tabel
$no = 1;

// Membuat tabel HTML
echo "<table border='1' cellpadding='5'>
<tr>
    <td>No</td>
    <td>Nama</td>
    <td>Nilai</td>
</tr>";

try {

    // Loop setiap data siswa
    foreach ($daftarsiswa as $data) {

        try {
            // Validasi data nama & nilai
            $sistem->validasiData($data['nama'], $data['nilai']);

            // Jika tidak ada error → tampilkan baris normal
            echo "<tr>
                <td>{$no}</td>
                <td>{$data['nama']}</td>
                <td>{$data['nilai']}</td>
            </tr>";

        } 
        
        // Jika error khusus nama
        catch (namaErorNilai $e) { 
            echo "<tr>
                <td>{$no}</td>
                <td style='color:red;'>ERROR: Nama kosong</td>
                <td>-</td>
            </tr>";
        }

        // Jika error nilai
        catch (Exception $e) {
            echo "<tr>
                <td>{$no}</td>
                <td>{$data['nama']}</td>
                <td style='color:red;'>ERROR</td>
            </tr>";
        }

        $no++; // Increment nomor
    }

} finally {

    // Menutup tabel
    echo "</table><br>";

    // Menampilkan log aktivitas
    echo "<h3>Log Aktivitas:</h3>";
    foreach ($sistem->logAktivitas as $log) {
        echo "$log<br>";
    }
}

?>

<!-- | Try                   | Digunakan untuk                  | Kenapa butuh                                         |
| --------------------- | -------------------------------- | ---------------------------------------------------- |
| **Try dalam foreach** | Menangani error per siswa        | Supaya error 1 siswa tidak menghentikan looping      |
| **Try luar**          | Menjalankan `finally` pasti 100% | Supaya log aktivitas tetap tampil meskipun ada error | -->

