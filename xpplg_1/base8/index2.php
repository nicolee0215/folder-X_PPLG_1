<?php include 'sistim.php'; ?>
<html>
    <head>
        <title>Kalkulator Luas lingkaran</title>
    </head>
    <body>
        <h1>jari-jari = <?= cek_data("jari"); ?> </h1>
        <h1>luas = <?= luas_lingkaran("jari"); ?> </h1>
        <hr>
        <form action="" method="get">
            <label>jari-jari</label>
            <input type="number" name="jari">
            <br>
            <input type="submit" value="jumlahkan">
        </form>
    </body>
</html>