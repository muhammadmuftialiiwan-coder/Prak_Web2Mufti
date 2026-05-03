<?php




    // membuat polimorfisme 
    class Anjing {
        public function suara() {
            return "Guk Guk";
        }
    }

    class Kucing {
        public function suara() {
            return "Meong Meong";
        }
    }

    // method
    function buatSuara($hewan) {
        echo $hewan->suara()."<br>"; //memanggil method suara dari objek hewan
    }

    $anjing = new Anjing();
    $kucing = new Kucing();
   buatSuara($anjing); //memanggil method buatSuara dengan parameter objek anjing
   buatSuara($kucing); //memanggil method buatSuara dengan parameter objek kucing