<?php
include 'koneksi.php';

// Ambil data dari tabel buku & penerbit
$query = mysqli_query($conn, "
    SELECT b.*, p.nama AS penerbit
    FROM buku b
    LEFT JOIN penerbit p ON b.id_penerbit = p.id_penerbit
    ORDER BY b.id_buku ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin - UNI BOOKSTORE</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f6f8fc;
      margin: 0;
      padding: 0;
    }

    header {
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      padding: 15px 40px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    nav {
      margin-bottom: 10px;
    }

    nav a {
      margin-right: 20px;
      text-decoration: none;
      color: #2b4c7e;
      font-weight: 500;
      font-size: 15px;
    }

    nav a:hover {
      text-decoration: underline;
    }

    header h1 {
      font-size: 24px;
      color: #2b4c7e;
      display: flex;
      align-items: center;
    }

    header h1::before {
      content: "📚";
      font-size: 28px;
      margin-right: 10px;
    }

    .container {
      width: 90%;
      max-width: 1100px;
      margin: 30px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    h2 {
      text-align: center;
      color: #2b4c7e;
      margin-bottom: 25px;
    }

    .top-actions {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .btn-tambah {
      background-color: #2b4c7e;
      color: #fff;
      padding: 10px 16px;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }

    .btn-tambah:hover {
      background-color: #1e3559;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      border: 1px solid #e5e7eb;
      padding: 10px;
      text-align: left;
    }

    th {
      background-color: #edf2fb;
      color: #2b4c7e;
      font-weight: 600;
    }

    tr:nth-child(even) {
      background-color: #f9fafc;
    }

    a.edit, a.hapus {
      padding: 6px 10px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      transition: 0.2s;
    }

    a.edit {
      background-color: #4e73df;
      color: white;
    }

    a.edit:hover {
      background-color: #3b5bb5;
    }

    a.hapus {
      background-color: #e74a3b;
      color: white;
    }

    a.hapus:hover {
      background-color: #c43d30;
    }
  </style>
</head>
<body>
  <header>
    <nav>
      <a href="index.php">Home</a>
      <a href="admin.php">Admin</a>
      <a href="pengadaan.php">Pengadaan</a>
    </nav>
    <h1>UNI BOOKSTORE</h1>
  </header>

  <div class="container">
    <h2>📖 Data Buku</h2>

    <div class="top-actions">
      <a href="tambah_buku.php" class="btn-tambah">➕ Tambah Buku</a>
    </div>

    <table>
      <tr>
        <th>ID Buku</th>
        <th>Kategori</th>
        <th>Nama Buku</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Penerbit</th>
        <th>Aksi</th>
      </tr>

      <?php while ($row = mysqli_fetch_assoc($query)) : ?>
      <tr>
        <td><?= $row['id_buku'] ?></td>
        <td><?= $row['kategori'] ?></td>
        <td><?= $row['nama_buku'] ?></td>
        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
        <td><?= $row['stok'] ?></td>
        <td><?= $row['penerbit'] ?></td>
        <td>
          <a href="edit_buku.php?id=<?= $row['id_buku'] ?>" class="edit">Edit</a>
          <a href="hapus_buku.php?id=<?= $row['id_buku'] ?>" class="hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
