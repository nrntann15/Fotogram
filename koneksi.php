<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_fotogram"
);

if(!$conn){
    die("Koneksi gagal");
}

?>