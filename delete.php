<?php
include("koneksi.php");

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $query = "DELETE FROM mahasiswa WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: Index.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . $stmt->error;
    }
} else {
    echo "ID tidak ditemukan!";
}
?>
