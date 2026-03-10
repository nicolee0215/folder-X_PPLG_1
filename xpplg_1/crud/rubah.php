<?php include 'fungsi1.php'; 

// mengambil idnya
$id = cek_data("id_buah");

// cari identitas 
$query = "SELECT * FROM keranjang  WHERE id_buah ='$id'";

// menyambungkan sql dengan PHP 
$data = mysqli_query(db(),$query);

// mengambil nama
$nama = mysqli_fetch_assoc($data);
?>
<html>
<head>
    <title>rubah</title>
</head>
<body>
    <h1>update data</h1>
    <form action="" method="get">
        <label>buah terbaru</label>
        <input type="hidden" name="id_buah_upt" value="<?= cek_data("id_buah"); ?>">
        <input type="text" name="buah_upt" placeholder="<?= $nama['nama']; ?>">
        <input type="submit" name="dor" value="rubah">

    </form>
</body>
</html>