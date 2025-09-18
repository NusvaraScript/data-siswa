<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Tambah Data Stok</h2>
        <hr/>
        <form method="POST">
            <div class="form-group">
                <label>Nama Siswa</label>
                <input type="text" class="form-control" name="n" required>
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select class="form-control" name="jk" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-Laki">Laki-Laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Kelas</label>
                <select class="form-control" name="k" required>
                    <option value="">-- Pilih Kelas Siswa --</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jurusan</label>
                <select class="form-control" name="j" requrired>
                    <option value="">-- Pilih Jurusan Siswa --</option>
                    <option value="Animasi">Animasi</option>
                    <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                    <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                    <option value="Teknik Sepeda Motor">Teknik Sepeda Motor</option>
                    <option value="Teknik Elektronika Industri">Teknik Elektronika Industri</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success mr-2" name="insert">Simpan</button>
            <a href="siswa.php" class="btn btn-danger">Batal</a>
        </form>
        <?php
            include 'koneksi.php';
            if (isset($_POST['insert'])) {
                $nama = $_POST['n'];
                $jenis_kelamin = $_POST['jk'];
                $kelas = $_POST['k'];
                $jurusan = $_POST['j'];

                $query=mysqli_query($config, "INSERT INTO siswa values('', '$nama', '$jenis_kelamin', '$kelas', '$jurusan')");
                echo "<div class='alert alert-info mt-5'>Data Berhasil Disimpan!</div>";
                echo "<meta http-equiv='refresh' content='1;url=siswa.php'>";
            }
        ?>
    </div>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>