<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;

    }
}

function luas_persegi($jari){
    return cek_data($jari) * cek_data($jari) * pi();
}

function luas_lingkaran($jari){
    return cek_data($jari) * cek_data($jari);
}

?>