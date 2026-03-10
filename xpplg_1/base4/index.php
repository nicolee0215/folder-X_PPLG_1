<?php
include 'connect.php';

$data = mysqli_query(
    $db,
    "SELECT * FROM jadwal"
);
// list 
$jadwal = ["agama", "bindo", "bk", "pp", "sejarah"]; 

// list multidimensional
$buah = [
    ["kiwi", "lemon", "musqat"],    
    ["leci", "apel", "pir"]
];

echo $buah[0][0];
echo "<br>";
echo $buah[0][1];
echo "<br>";
echo $buah[0][2];
echo "<br>";
for ($a = 0; $a <= 2; $a++){
    echo $a;
    echo "<br>";
}
?>

<html>
    <head>
        <title>Mengambil data dari database</title>
    </head>
    <body>
        
    </body>
</html>