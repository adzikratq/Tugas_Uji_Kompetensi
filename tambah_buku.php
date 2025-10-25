<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id_buku = $_POST['id_buku'];
    $kategori = $_POST['kategori'];
    $nama_buku = $_POST['nama_buku'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_penerbit = $_POST['id_penerbit'];

    $query = "INSERT INTO buku (id_buku, kategori, nama_buku, harga, stok, id_penerbit)
              VALUES ('$id_buku', '$kategori', '$nama_buku', '$harga', '$stok', '$id_penerbit')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data buku berhasil ditambahkan');window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku - UNI BOOKSTORE</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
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

        .btn-container {
            text-align: right;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <h2>Tambah Buku Baru</h2>

    <div class="form-container">
        <form method="POST" action="">
            <table>
                <tr>
                    <td>ID Buku</td>
                    <td><input type="text" name="id_buku" required></td>
                </tr>
                <tr>
                    <td>Kategori</td>
                    <td><input type="text" name="kategori" required></td>
                </tr>
                <tr>
                    <td>Nama Buku</td>
                    <td><input type="text" name="nama_buku" required></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td><input type="number" name="harga" required></td>
                </tr>
                <tr>
                    <td>Stok</td>
                    <td><input type="number" name="stok" required></td>
                </tr>
                <tr>
                    <td>Penerbit</td>
                    <td>
                        <select name="id_penerbit" required>
                            <option value="">-- Pilih Penerbit --</option>
                            <?php
                            $penerbit = mysqli_query($conn, "SELECT * FROM penerbit");
                            while ($row = mysqli_fetch_assoc($penerbit)) {
                                echo "<option value='{$row['id_penerbit']}'>{$row['nama']}</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
            </table>

            <div class="btn-container">
                <button type="submit" name="simpan">💾 Simpan</button>
                <a href="admin.php" class="cancel-btn">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
