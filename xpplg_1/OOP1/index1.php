<?php 
$a = "nic";
echo $a; 
echo "<br>";


class Mobil {
    // access modifier
    //variabel = atribut
    public $merek = "fortuner";

    //function = methods
    function jalan($move){
        return $move;
    }
}

// inatansiasi = instance
$a = new Mobil;

//object 
echo $a->merk;
echo "<br>";
echo $a-> jalan("jalan ke kanan");


?>