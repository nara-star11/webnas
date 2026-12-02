<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_24nasywa";
$link = mysqli_connect($host, $user, $pass, $database);

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sekolah</title>
    <style>
        body { font-family: Arial; font-size: 14px; }
        .bingkai {
            width: 850px;
            border: 2px solid black;
            margin: 30px auto;
        }
        .banner {
            text-align: center;
            border-bottom: 2px solid black;
            padding: 12px;
            font-weight: bold;
        }
        .nav-atas {
            padding: 8px 15px;
            border-bottom: 2px solid black;
            background: #eee;
        }
        .nav-atas a {
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
            color: black;
        }
        .nav-atas a:hover {
            color: black;
            background: transparent;
        }
        .isi {
            display: flex;
        }
        .menu-kiri {
            width: 180px;
            padding: 15px;
            border-right: 2px solid black;
            text-align: center;
        }
        .konten {
            padding: 15px;
            flex-grow: 1;
            overflow: hidden;
        }
    </style>
</head>
<body>

<div class="bingkai">

    <div class="banner">
        BANNER GAMBAR
    </div>

    <!-- Menu Navigasi Atas Standar -->
    <div class="nav-atas">
        <a href="index.php">Beranda</a> | 
        <a href="tambah_database.php">Tambah Data</a> | 
        <a href="tampil_modi_database.php">Tabel Data & Hapus</a>
    </div>

    <div class="isi">

        <!-- Menu Kiri -->
        <div class="menu-kiri">
            <?php include "kel_kompetensi.php"; ?>
        </div>

        <!-- Konten Utama -->
        <div class="konten">
            <?php include "tampil_nama.php"; ?>
        </div>

    </div>

</div>

</body>
</html>
<?php
mysqli_close($link);
?>
<?php
if (!isset($link)) {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $database = "ujian_24nasywa";
    $link = mysqli_connect($host, $user, $pass, $database);
}

echo "<table border='1' width='180' height='200' cellspacing='0' cellpadding='0'>";
echo "<tr>";
echo "<td align='center' style='vertical-align: middle;'>";

$databaris = "SELECT * FROM kategori_kelompok";
if ($result = mysqli_query($link, $databaris)){
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_array($result)){
            echo "<a href='index.php?kode=".$row[1]."'>".$row[2]."</a> <br><br>";
        }
    }
}

echo "</td>";
echo "</tr>";
echo "</table>";
?>
<?php
if (!isset($link)) {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $database = "ujian_24nasywa";
    $link = mysqli_connect($host, $user, $pass, $database);
}

if (isset($_GET['kode'])) {
    $bacatab = "SELECT * FROM nasywa_xsija2 WHERE kode = '".$_GET['kode']."'";
} else {
    $bacatab = "SELECT * FROM nasywa_xsija2";
}

if($result = mysqli_query($link, $bacatab)){
    if(mysqli_num_rows($result) > 0){
        echo "<table border='1' width='100%' cellpadding='5' cellspacing='0'>";
            echo "<tr>";
                echo "<th>no</th>";
                echo "<th>kode</th>";
                echo "<th>kompetensi</th>";
                echo "<th>nis</th>";
                echo "<th>nama</th>";
                echo "<th>tahun_angkatan</th>";
                echo "<th>file_foto</th>";
            echo "</tr>";
            
            while($row = mysqli_fetch_array($result)){
                echo "<tr>";
                    echo "<td>" . $row['no'] . "</td>";
                    echo "<td>" . $row['kode'] . "</td>";
                    echo "<td>" . $row['kompetensi'] . "</td>";
                    echo "<td>" . $row['nis'] . "</td>";
                    echo "<td>" . $row['nama'] . "</td>";
                    echo "<td>" . $row['tahun_angkatan'] . "</td>";
                    echo "<td><img src='up/" . $row['file_foto'] . "' width='100' height='100'></td>";
                echo "</tr>";
            }
        echo "</table>";

        mysqli_free_result($result);
    } else{
        echo "tidak bisa mencocokkan data.";
    }
} else{
    echo "ERROR: tidak bisa menjalankan query. " . mysqli_error($link);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
    <style>
        body { font-family: Arial; font-size: 14px; }
        .kotak { 
            width: 440px; 
            background: #ffffff;
            border: 1px solid black;
            margin: 30px auto; 
            padding: 15px; 
        }
        td { padding: 5px; }
        input[type="submit"] {
            background-color: #de71bd;
            color: white;
            border: 1px solid black;
            padding: 8px 15px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        .kembali { display: block; margin-bottom: 15px; text-decoration: none; font-weight: bold; color: black; }
    </style>
</head>
<body>
    <div style="width: 440px; margin: 30px auto;">
        <a href="index.php" class="kembali">← Kembali ke Beranda</a>
        <div class="kotak">
            <form action="proses_simpan.php" method="post" enctype="multipart/form-data">
                <table>
                    <tr>
                        <td>Masukan kompetensi</td>
                        <td>
                            <select name="kompetensi" required>
                                <option value="k01|SIJA">SIJA</option>
                                <option value="k02|TKJ">TKJ</option>
                                <option value="k03|RPL">RPL</option>
                                <option value="k04|DKV">DKV</option>
                            </select>
                        </td>
                    </tr>
                    <tr><td>Masukan Nis</td><td><input type="text" name="nis" required></td></tr>
                    <tr><td>Masukan Nama</td><td><input type="text" name="nama" required></td></tr>
                    <tr><td>Masukan Tahun angkatan</td><td><input type="text" name="tahun_angkatan" required></td></tr>
                    <tr><td>Upload file foto</td><td><input type="file" name="file_foto" accept="image/*" required></td></tr>
                </table>
                <input type="submit" value="Simpan">
            </form>
        </div>
    </div>
</body>
</html>
```php
<?php
$conn = mysqli_connect("localhost", "root", "", "ujian_24nasywa");

$data_kompetensi = explode("|", $_POST['kompetensi']);
$kode = $data_kompetensi[0] ?? '';
$kompetensi = $data_kompetensi[1] ?? '';

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$tahun_angkatan = (int) $_POST['tahun_angkatan'];

$file_foto = basename($_FILES['file_foto']['name']);
$tmp = $_FILES['file_foto']['tmp_name'];

if (move_uploaded_file($tmp, "up/" . $file_foto)) {
    $file_db = $file_foto;
    
    $simdb = "INSERT INTO nasywa_xsija2 (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
              VALUES ('$kode', '$kompetensi', '$nis', '$nama', '$tahun_angkatan', '$file_db')";

    if (mysqli_query($conn, $simdb)) {
        echo "Data sudah tersimpan.<br><br>";
        echo "<a href='tampil_modi_database.php'>Lihat Tabel Data</a> | <a href='tambah_database.php'>Tambah Data Lagi</a>";
    } else {
        echo "Gagal simpan: " . mysqli_error($conn);
    }
} else {
    echo "Upload file gagal.";
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tabel Data & Hapus</title>
    <style>
        body { font-family: Arial; font-size: 14px; margin: 20px; }
        .kembali { display: inline-block; margin-bottom: 15px; text-decoration: none; font-weight: bold; color: black; }
    </style>
</head>
<body>
    <a href="index.php" class="kembali">← Kembali ke Beranda</a>
    <h3>Daftar Seluruh Data & Hapus</h3>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <tr>
            <th> no </th> <th> kode </th>  <th> kompetensi </th> <th> nis </th> <th> nama </th> <th> tahun_angkatan </th> <th> file_foto </th> <th> delete </th>
        </tr> 

        <?php 
        $conn = mysqli_connect("localhost", "root", "", "ujian_24nasywa");
        $databaca = "SELECT * FROM nasywa_xsija2";
        $datares = mysqli_query($conn, $databaca); 

        while ($datarr = mysqli_fetch_array($datares)) {
            echo "<tr>";
            echo "<td> " . $datarr[0] . "</td>";
            echo "<td> " . $datarr[1] . "</td>";
            echo "<td> " . $datarr[2] . "</td>";
            echo "<td> " . $datarr[3] . "</td>";
            echo "<td> " . $datarr[4] . "</td>";
            echo "<td> " . $datarr[5] . "</td>";
            echo "<td align='center'> <img src='up/" . $datarr[6] . "' width='100' height='100'> </td>";
            echo "<td align='center'> <a href='delete.php?pilno=" . $datarr[0] . "'> Delete </a> </td>";
            echo "</tr>";
        }
        mysqli_close($conn);
        ?>
    </table>
</body>
</html>

<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_24nasywa";

$link = mysqli_connect($host, $user, $pass, $database);
$hapus = "DELETE FROM nasywa_xsija2 WHERE no='$_GET[pilno]'";

if ($dataquery = mysqli_query($link, $hapus)) {
    echo "data sudah di hapus<br><br>";
    echo "<a href='tampil_modi_database.php'>Kembali ke Tabel Data</a>";
} else {
    echo "Gagal menghapus: " . mysqli_error($link);
}
mysqli_close($link);
?>
```[cite: 20]