<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id'");
$buku = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $kategori = $_POST['kategori'];
    $nama_buku = $_POST['nama_buku'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_penerbit = $_POST['id_penerbit'];

    $query = "UPDATE buku SET 
                kategori='$kategori', 
                nama_buku='$nama_buku', 
                harga='$harga', 
                stok='$stok', 
                id_penerbit='$id_penerbit'
              WHERE id_buku='$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data buku berhasil diperbarui');window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku - UNI BOOKSTORE</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: #f6f8fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            max-width: 600px;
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
        }

        td {
            padding: 10px 0;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccd2e3;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
            transition: 0.3s;
            background-color: #f9fafc;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            border-color: #2b4c7e;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(43, 76, 126, 0.3);
        }

        .btn-container {
            text-align: right;
            margin-top: 15px;
        }

        button {
            background-color: #2b4c7e;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;
        }

        button:hover {
            background-color: #1e3559;
        }

        a.cancel-btn {
            display: inline-block;
            margin-left: 10px;
            color: #2b4c7e;
            text-decoration: none;
            font-weight: 500;
        }

        a.cancel-btn:hover {
            text-decoration: underline;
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
        <h2>✏️ Edit Data Buku</h2>

        <form method="POST" action="">
            <table>
                <tr>
                    <td>ID Buku</td>
                    <td><input type="text" name="id_buku" value="<?= $buku['id_buku'] ?>" readonly></td>
                </tr>
                <tr>
                    <td>Kategori</td>
                    <td><input type="text" name="kategori" value="<?= $buku['kategori'] ?>" required></td>
                </tr>
                <tr>
                    <td>Nama Buku</td>
                    <td><input type="text" name="nama_buku" value="<?= $buku['nama_buku'] ?>" required></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td><input type="number" name="harga" value="<?= $buku['harga'] ?>" required></td>
                </tr>
                <tr>
                    <td>Stok</td>
                    <td><input type="number" name="stok" value="<?= $buku['stok'] ?>" required></td>
                </tr>
                <tr>
                    <td>Penerbit</td>
                    <td>
                        <select name="id_penerbit" required>
                            <option value="">-- Pilih Penerbit --</option>
                            <?php
                            $penerbit = mysqli_query($conn, "SELECT * FROM penerbit");
                            while ($row = mysqli_fetch_assoc($penerbit)) {
                                $selected = ($row['id_penerbit'] == $buku['id_penerbit']) ? 'selected' : '';
                                echo "<option value='{$row['id_penerbit']}' $selected>{$row['nama']}</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
            </table>

            <div class="btn-container">
                <button type="submit" name="update">💾 Perbarui</button>
                <a href="admin.php" class="cancel-btn">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
