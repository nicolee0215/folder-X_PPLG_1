<?php include 'sistim.php'; ?>
<html>
    <head>
        <title>Kalkulator Luas Persegi</title>
    </head>
    <body>
        <h1>sisi = <?= cek_data("sisi"); ?> </h1>
        <h1>luas = <?= luas_persegi("sisi"); ?> </h1>
        <hr>
        <form action="" method="get">
            <label>Sisi</label>
            <input type="number" name="sisi">
            <br>
            <input type="submit" value="jumlahkan">
        </form>
    </body>
</html>