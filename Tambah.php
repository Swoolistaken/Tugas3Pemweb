<?php

include("koneksi.php");

$nim = $_POST['nim'];
$nama = $_POST['name'];
$jk = $_POST['jk'];

$query = "INSERT INTO mahasiswa(nim,nama,jenis_kelamin) VALUES(?,?,?)";
$stmt = $connection->prepare($query);
$stmt->bind_param("sss", $nim, $nama, $jk);
if ($stmt->execute()) {
    header("location:Index.php");
} else{
    echo "Add Gagal";
}

?>
