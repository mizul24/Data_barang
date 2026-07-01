<?php
// ============================================
// UAS PEMROGRAMAN PHP - DATA BARANG (CRUD)
// ============================================
include "config.php";

// Ambil parameter menu dari URL (default: list)
$menu = isset($_GET['menu']) ? $_GET['menu'] : 'list';

// ----------- PROSES SIMPAN (Tambah / Ubah) -----------
if (isset($_POST['simpan'])) {
    $id    = $_POST['id'];
    $kode  = mysqli_real_escape_string($koneksi, $_POST['kode']);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga = (int) $_POST['harga'];

    if ($id == "") {
        // Tambah data baru
        $query = "INSERT INTO barang (kode, nama, harga) VALUES ('$kode', '$nama', '$harga')";
    } else {
        // Update data lama
        $query = "UPDATE barang SET kode='$kode', nama='$nama', harga='$harga' WHERE id='$id'";
    }
    mysqli_query($koneksi, $query);
    header("Location: uas.php?menu=list");
    exit;
}

// ----------- PROSES HAPUS -----------
if ($menu == 'hapus' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM barang WHERE id='$id'");
    echo "<script>
            alert('Data berhasil dihapus');
            window.location.href='uas.php?menu=list';
          </script>";
    exit;
}

// ----------- AMBIL DATA UNTUK FORM (Ubah) -----------
$edit_id = '';
$edit_kode = '';
$edit_nama = '';
$edit_harga = '';

if ($menu == 'input' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $hasil = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
    if ($row = mysqli_fetch_assoc($hasil)) {
        $edit_id    = $row['id'];
        $edit_kode  = $row['kode'];
        $edit_nama  = $row['nama'];
        $edit_harga = $row['harga'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>UAS PHP - Data Barang</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            margin: 20px;
            color: #000;
        }
        .header-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .header-info table td {
            padding: 2px 6px;
        }
        h1.judul {
            text-align: center;
            font-size: 20px;
            border-top: 2px solid #000;
            padding-top: 10px;
            margin-top: 0;
        }
        .container {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }
        .form-box {
            border: 1px solid #000;
            padding: 8px;
        }
        .form-box table td {
            padding: 4px;
        }
        .form-box input[type=text],
        .form-box input[type=number] {
            width: 220px;
            padding: 3px;
            box-sizing: border-box;
        }
        .form-box button {
            padding: 4px 14px;
            margin-right: 5px;
            cursor: pointer;
        }
        table.data {
            border-collapse: collapse;
            min-width: 600px;
        }
        table.data th, table.data td {
            border: 1px solid #000;
            padding: 5px 10px;
            text-align: left;
        }
        table.data th {
            text-align: center;
            background: #f2f2f2;
        }
        table.data td.center {
            text-align: center;
        }
        .btn-aksi {
            padding: 2px 8px;
            margin: 0 2px;
            cursor: pointer;
        }
        .footer {
            text-align: center;
            margin-top: 60px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header-info">
        <table>
            <tr><td>NIM</td><td>: 222301006</td></tr>
            <tr><td>NAMA</td><td>: MUHAMMAD HILMI ZULKARNAEN</td></tr>
        </table>
        <div><?php echo date("d M Y"); ?></div>
    </div>

    <h1 class="judul">DATA BARANG</h1>

    <div class="container">

        <!-- FORM INPUT / UBAH -->
        <div class="form-box">
            <form method="post" action="uas.php?menu=simpan">
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <table>
                    <tr>
                        <td>Kode</td>
                        <td><input type="text" name="kode" value="<?php echo $edit_kode; ?>" required></td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td><input type="text" name="nama" value="<?php echo $edit_nama; ?>" required></td>
                    </tr>
                    <tr>
                        <td>Harga</td>
                        <td><input type="number" name="harga" value="<?php echo $edit_harga; ?>" required></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <button type="submit" name="simpan">SIMPAN</button>
                            <button type="button" onclick="window.location.href='uas.php?menu=list'">KEMBALI</button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>

        <!-- TABEL DATA -->
        <table class="data">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Harga</th>
                <th colspan="2">Aksi</th>
            </tr>
            <?php
            $no = 1;
            $hasil = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id ASC");
            while ($row = mysqli_fetch_assoc($hasil)) {
            ?>
            <tr>
                <td class="center"><?php echo $no++; ?></td>
                <td><?php echo $row['kode']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                <td class="center">
                    <button class="btn-aksi" onclick="window.location.href='uas.php?menu=input&id=<?php echo $row['id']; ?>'">Ubah</button>
                </td>
                <td class="center">
                    <button class="btn-aksi" onclick="if(confirm('Yakin hapus data ini?')) window.location.href='uas.php?menu=hapus&id=<?php echo $row['id']; ?>'">Hapus</button>
                </td>
            </tr>
            <?php
            }
            ?>
        </table>
    </div>
    </div>

</body>
</html>