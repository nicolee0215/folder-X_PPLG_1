<!--How to use looping for, for list-->

<?php

// syntax = tata cara coding yang benar 
// for (start from, rules, ste)

//cara operator assigmment = 
// variable = variabel + berapa
// variable +=berapa
//variabel++ (khusus utk 1 saja)

//warna
$cerah = ["merah","kuning","biru"];
$gelap = ["hitam","coklat","ungu"];

//tipe data map
$jadwal = [
    "no" => 1, 
    "nama" => "mr. geza" ,
    "pelajaran" => "bk" , 
    "hari" => "kamis"
];

//cara panggil tipe data map
echo $jadwal['pelajaran'];


for ($a = 1; $a < 6; $a+=1){
    echo $a;
    echo "<br>";

}

?>