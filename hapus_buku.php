<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = "DELETE FROM buku WHERE id_buku='$id'";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data buku berhasil dihapus');window.location='admin.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
