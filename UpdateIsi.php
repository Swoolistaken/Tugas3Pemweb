<?php

include ("koneksi.php");

$id = (int )$_POST ['id'];
$nim = $_POST ['nim'];
$nama = $_POST ['name'];
$jk = $_POST ['jk'];

$query = "UPDATE mahasiswa SET nim = ? , nama = ? , jenis_kelamin = ? WHERE id = ?";
$stmt = $connection->prepare ($query);
$stmt-> bind_param("sssi", $nim , $nama,$jk,$id);


if ($stmt-> execute()){
    $message = "Updated";
}else{
    $message = "Failed";
}
    

    header("location: index.php?message=$message");
