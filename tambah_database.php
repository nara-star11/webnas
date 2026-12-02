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
            border: 1px solid #dcdde1;
            border-radius: 8px; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin: 0 auto; 
            padding: 24px; 
        }

        td { padding: 5px; }

        input[type="submit"] {
            background-color: #de71bd;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 15px;
            width: 100%;
            transition: background-color 0.2s;
        }

        input[type="submit"]:hover {
            background-color: #b979ae;
        }
    </style>
</head>
<body>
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
</body>
</html>