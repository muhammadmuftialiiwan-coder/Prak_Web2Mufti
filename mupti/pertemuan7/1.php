<?php
// Mupti Ganteng
// Contoh penggunaan abstrack
require_once '1.html';
abstract class Kursus{
    protected $namaKursus, $durasi;

    // Konstruktor
    public function __construct($nk, $d){
        $this->namaKursus = $nk;
        $this->durasi = $d;
        echo "Kursus $this->namaKursus dengan durasi $this->durasi bulan telah dibuat.<br>";
}
    abstract public function biaya();
    abstract public function info();

    public function __destruct(){
        echo "kursus $this->namaKursus telah selesai dengan $this->durasi jam .<br>";
    }
}

class online extends Kursus{
    private $harga;

    public function __construct($nk, $d, $h){
        parent::__construct($nk, $d);
        $this->harga = $h;
    }
    public function biaya(){
        return $this->harga * $this->durasi;  
    }
    public function info(){
        // return " <h3> Info Kursus $this->namaKursus</h3> <br>
        // Nama Kursus: $this->namaKursus <br>
        // Durasi: $this->durasi jam <br> 
        // Harga per bulan: Rp.".number_format($this->biaya(), 2, ',','.'). "<br>";
  return "<div class='card'>
            <center>
            <table border=1 cellpadding=5 cellspacing=0>
                <tr>
                    <td colspan=2><h3> info kursus </h3> </td>
                </tr>
                <tr>
                    <td>Nama Kursus</td>
                    <td>{$this->namaKursus}</td>
                </tr>
                <tr>
                    <td>Durasi</td>
                    <td>{$this->durasi}</td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td>Rp.".number_format ($this->biaya(), 2, ',', '.'). "</td>
                </tr>
            </table>
            </center>
        </div>";

    }
    public function __destruct(){
        parent::__destruct();
        echo "Terima kasih telah mengikuti kursus online $this->namaKursus.<br>";
    
}
}
$kursus1 = new online("PHP Dasar", 3, 500000);
echo $kursus1->info();
unset($kursus1); 

$kursus2 = new online("JavaScript Lanjutan", 4, 750000);
echo $kursus2->info();

// table of contents





?>
<!-- Apa yang dimaksud konstruktor dalam PBO?
Konstruktor adalah method khusus dalam sebuah class yang dijalankan otomatis saat objek dibuat (instansiasi). Di PHP nama resminya __construct().

Apa yang dimaksud destruktor dalam PBO?
Destruktor adalah method khusus yang dijalankan saat objek dihancurkan (object destruction) atau saat script selesai. Di PHP nama resminya __destruct().

Jelaskan mengapa konstruktor disebut sebagai fungsi otomatis?
Karena dipanggil otomatis oleh runtime saat new ClassName() dieksekusi — programmer tidak perlu memanggilnya secara eksplisit untuk inisialisasi awal objek.

Jelaskan apa yang membedakan antara method biasa dan konstruktor!

Nama: konstruktor punya nama khusus __construct(); method biasa bebas diberi nama.

Pemanggilan: konstruktor dipanggil otomatis saat pembuatan objek; method biasa dipanggil secara eksplisit.

Tujuan: konstruktor untuk inisialisasi (set default, buka koneksi, dll), method biasa untuk perilaku/operasi lainnya.

Jelaskan bagaimana cara kerja destruktor dalam PHP!
__destruct() dipanggil ketika tidak ada referensi lagi ke objek (garbage collected) atau saat script berakhir. Dipakai untuk menutup sumber daya (koneksi DB, file), membersihkan buffer, atau log sebelum objek hilang.

Apakah sebuah class dapat memiliki lebih dari 1 method konstruktor?
Secara langsung tidak — hanya boleh satu __construct() per class. Namun bisa mensimulasikan overload dengan: parameter default, memeriksa func_get_args(), atau membuat static factory methods (named constructors) seperti public static function createFromID($id).

Jelaskan apa yang menjadi pembeda utama antara konstruktor dan destruktor!
Waktu eksekusi dan tujuan: konstruktor dijalankan saat objek dibuat (inisialisasi). Destruktor dijalankan saat objek dihancurkan atau script berakhir (pembersihan).

Apa yang akan terjadi jika __construct tidak didefinisikan dalam sebuah class?
Jika class tidak mendefinisikan __construct(), maka tidak ada inisialisasi otomatis khusus — objek tetap dapat dibuat, tetapi tidak ada kode inisialisasi yang dijalankan. Jika class anak tidak mendefinisikan konstruktor tapi parent memiliki konstruktor, konstruktor parent akan tetap dipanggil saat membuat objek anak (inheritance of parent constructor berlaku bila anak tidak override).

Apa yang akan terjadi jika destruktor didefinisikan dalam kelas induk dan juga turunannya?
Keduanya akan dieksekusi saat objek dihancurkan. Urutan: destruktor kelas turunan dipanggil lebih dahulu, kemudian destruktor parent dipanggil (mirip urutan konstruktor terbalik).

Bagaimana konstruktor dapat membantu dalam mengurangi pengulangan code?
Konstruktor memungkinkan inisialisasi satu kali (mis. set property default, buka koneksi, validasi awal), sehingga tidak perlu menulis ulang kode inisialisasi di banyak tempat. Dengan cara ini kode menjadi lebih DRY (Don't Repeat Yourself).

Apa keuntungan menggunakan destruktor?

Menjamin pembersihan sumber daya (menutup koneksi DB/file).

Menyediakan titik sentral untuk cleanup/log saat objek selesai dipakai.

Mencegah kebocoran resource jika programmer lupa menutupnya manual.

Apa fungsi $this dalam penulisan konstruktor?
$this merujuk pada instance objek saat ini. Dalam konstruktor, $this->property digunakan untuk menetapkan/akses property atau memanggil method instance pada objek yang sedang dibuat.

Tuliskan sebuah code sederhana mengenai penggunaan konstruktor dan destruktor secara bersamaan! print Outputnya -->