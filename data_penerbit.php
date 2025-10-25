<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Penerbit - UNI BOOKSTORE</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="logo">📚 UNI BOOKSTORE</div>
  <ul>
    <li><a href="admin.php">Home</a></li>
    <li><a href="data_buku.php">Data Buku</a></li>
    <li><a href="data_penerbit.php" class="active">Data Penerbit</a></li>
    <li><a href="pengadaan.php">Pengadaan</a></li>
  </ul>
</nav>

<!-- Wrapper konten -->
<div class="page-wrapper">
  <div class="container">
    <h2>📦 Data Penerbit</h2>
    <a href="tambah_penerbit.php" class="btn-tambah">+ Tambah Penerbit</a>

    <table>
      <thead>
        <tr>
          <th>ID Penerbit</th>
          <th>Nama</th>
          <th>Alamat</th>
          <th>Kota</th>
          <th>Telepon</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $query = "SELECT * FROM penerbit";
        $result = mysqli_query($koneksi, $query);

        if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['id_penerbit']}</td>";
            echo "<td>{$row['nama']}</td>";
            echo "<td>{$row['alamat']}</td>";
            echo "<td>{$row['kota']}</td>";
            echo "<td>{$row['telepon']}</td>";
            echo "<td>
                    <a href='edit_penerbit.php?id={$row['id_penerbit']}' class='btn-edit'>Ubah</a>
                    <a href='copy_penerbit.php?id={$row['id_penerbit']}' class='btn-copy'>Salin</a>
                    <a href='hapus_penerbit.php?id={$row['id_penerbit']}' class='btn-delete' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Hapus</a>
                  </td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='6' class='empty'>Tidak ada data penerbit.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
