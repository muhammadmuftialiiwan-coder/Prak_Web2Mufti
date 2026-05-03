<?php 
class Mobil{
    public $merk;

    function __construct($merk){
          $this->merk=$merk;
          echo "Mobil $this->$merk sudah di buat. <br>";
    }
    function __destruct(){
            echo "Mobil $this->$merk Sudah Di hapus. <br>";
                       
    }
  

}

$mobil1=new Mobil("Toyota");
$mobil2=new Mobil("Honda");
echo "program berjalan. <br>";