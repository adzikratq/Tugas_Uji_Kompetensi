<?php
include 'koneksi.php';

// Ambil buku dengan stok paling sedikit (5 terendah)
$query = mysqli_query($conn, "
    SELECT b.nama_buku, b.stok, p.nama AS penerbit
    FROM buku b
    LEFT JOIN penerbit p ON b.id_penerbit = p.id_penerbit
    ORDER BY b.stok ASC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengadaan Buku - UNI BOOKSTORE</title>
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
      max-width: 900px;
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

    .info {
      text-align: center;
      margin-bottom: 20px;
      color: #444;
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
    <h2>📦 Laporan Pengadaan Buku</h2>
    <p class="info">Berikut adalah daftar buku yang stoknya paling sedikit dan perlu segera dibeli kembali.</p>

    <table>
      <tr>
        <th>No</th>
        <th>Nama Buku</th>
        <th>Penerbit</th>
        <th>Sisa Stok</th>
      </tr>

      <?php 
      $no = 1;
      if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) { ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_buku'] ?></td>
            <td><?= $row['penerbit'] ?></td>
            <td><?= $row['stok'] ?></td>
          </tr>
      <?php 
        }
      } else { ?>
        <tr>
          <td colspan="4" style="text-align:center;">Tidak ada data buku.</td>
        </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>
