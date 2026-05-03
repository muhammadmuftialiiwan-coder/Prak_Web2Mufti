<?php

// buat interface
interface hewan {
    public function suara();
    public function makan($makanan);
}
        class anjing implements hewan { //mengimplementasikan interface hewan
        public function suara() {
            return "Guk Guk";
        }
        public function makan($makanan) {
            return "Anjing makan ".$makanan;
        }
    }

    class kucing {
        public function suara() {
            return "Meong Meong";
        }
    }
    $ajg = new anjing();
    $kucing = new kucing();
    echo "anjing bersuara " . $ajg->suara() . 
    " dia suka makan " . $ajg->makan("Tulang") . "<br>";

    echo "kucing bersuara " . $kucing->suara() .
    " Dia Suka Makan " . "<br>";
?>