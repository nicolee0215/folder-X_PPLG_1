<?php include 'sistim.php'; ?>
<html>
    <head>
        <title>Kalkulator Luas segitiga</title>
    </head>
    <body>
        <h1>alas = <?= cek_data("alas"); ?> </h1>
        <h1>tinggi = <?= cek_data("tinggi"); ?> </h1>
        <h1>luas = <?= luas_segitiga(""); ?> </h1>
        <hr>
        <form action="" method="get">
            <label>alas</label>
            <input type="number" name="alas">
            <label>tinggi</label>
            <input type="number" name="tinggi">
            <br>
            <input type="submit" value="jumlahkan">
        </form>
    </body>
</html>