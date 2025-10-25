<?php
include 'koneksi.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = mysqli_query($conn, "
    SELECT b.*, p.nama AS penerbit 
    FROM buku b 
    JOIN penerbit p ON b.id_penerbit = p.id_penerbit
    WHERE b.nama_buku LIKE '%$search%'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>UNI BOOKSTORE - Home</title>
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
      max-width: 1000px;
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

    form {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 20px;
      gap: 10px;
    }

    input[type="text"] {
      padding: 10px 14px;
      border: 1px solid #ccd2e3;
      border-radius: 8px;
      width: 300px;
      font-size: 15px;
      outline: none;
      transition: 0.3s;
    }

    input[type="text"]:focus {
      border-color: #2b4c7e;
      box-shadow: 0 0 5px rgba(43, 76, 126, 0.2);
    }

    button {
      background-color: #2b4c7e;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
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
    <h2>Daftar Buku</h2>

    <form method="GET">
      <input type="text" name="search" placeholder="Cari Nama Buku..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit">🔍 Cari</button>
    </form>

    <table>
      <tr>
        <th>ID Buku</th>
        <th>Kategori</th>
        <th>Nama Buku</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Penerbit</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($query)) : ?>
      <tr>
        <td><?= $row['id_buku'] ?></td>
        <td><?= $row['kategori'] ?></td>
        <td><?= $row['nama_buku'] ?></td>
        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
        <td><?= $row['stok'] ?></td>
        <td><?= $row['penerbit'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
