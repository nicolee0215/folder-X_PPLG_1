<?php
function cek_data($target){
    if(isset($_GET[$target]) == true){
        return $_GET[$target];
    }else{
        return "data da do";
    }
}
?>
<html>
    <head>
        <title>usk pass test</title>
        <style>
            .bapak{
                display: flex;
                flex-direction: column;
                gap: 5px;
            }
            .nama, .nilai, .lulus{
                display: flex;
                gap: 5px;
                padding: 5px;
            }
        </style>
    </head>
    <body>
        <!-- siapkan 2 input  -->
        <!-- 1. input nama  -->
        <!-- 2. input nilai  -->
        <!-- KKTP = 80 atau lebih  -->
        <!-- menggunakan (function, parameter, return, isset)  -->
        <h1>Test USK</h1>
        <hr>
        <h3><?php echo cek_data('nama');?></h3>
        <h3><?php
        if (cek_data('nilai') == "data da do"){
            echo "data da do";
        }
        else if (cek_data('nilai') >= 80){
            if(cek_data('nilai') > 100){
                echo "gileeee! nilai anda adalah ";
                echo cek_data('nilai');
            }else{
                echo "lulus! nilai anda adlah ";
                echo cek_data('nilai');
            }
        }else{
            echo "TIDAK LULUS! nilai anda adalah ";
            echo cek_data('nilai');
        }
        ?></h3>
        <hr>
        <form action="" method="get">
            <div class="bapak">
                <div class="nama">
                    <label>nama</label>
                    <input type="text" name="nama">
                </div>
                <div class="nilai">
                    <label>nilai</label>
                    <input type="number" name="nilai">
                </div>
                <div class="lulus">
                    <input type="submit" value="cek lulus">
                </div>
            </div>
        </form>
    </body>
</html>