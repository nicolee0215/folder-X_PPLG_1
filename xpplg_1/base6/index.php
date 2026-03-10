<?php include 'db.php' ?>
<html>
    <head>
        <title>ambil data dari db</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Daftar Guru kesayangan</h1>
        <a href="tambah.php">Tambah Guru</a>
        <table border=1>
            <tr>
                <th>no</th>
                <th>nama guru</th>
                <th>mata pelajaran</th>
                <th>hari</th>
            </tr>
        <?php
        // query = permintaan, kita minta data ke db 
        $data = mysqli_query(
            $db,
            "SELECT * FROM jadwal"
        );

        //cara mengambil data sesuai kolom
        foreach ($data as $item){
            ?>
        <tr>
            <td><?= $item['no'] ?></td>
            <td><?= $item['nama_guru'] ?></td>
            <td><?= $item['mata_pelajaran'] ?></td>
            <td><?= $item['hari'] ?></td>
        </tr>
            <?php
        }
        ?>
        </table>

        <hr>
        <h1>Daftar temen kesayangan</h1>
        <a href="tambah_temen.php">tambah teman</a>
        <!--buat sama seperti diatas-->
        <!-- yang diambil cuman nama-->
    </body>
</html>