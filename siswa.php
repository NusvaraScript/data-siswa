<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Siswa</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>
<body>
    <div class="container-fluid mt-2">
        <h2 class="text-center">Data Siswa</h2>
        <hr>
        <form method="POST">
            <div class="form-group form-inline">
                <input class="form-control mr-2" type="text" name="input_nama" placeholder="Ketik Nama Barang...">
                <button class="btn btn-success" type="submit" name="cari_nama">Cari</button>
            </div>
        </form>      
        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Jenis Kelamin</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include 'koneksi.php';
                    $nomor = 1;
                    if (isset($_POST['cari_nama'])) {
                        $input = $_POST['input_nama'];
                        if ($input != "") {
                            $query = mysqli_query($config, "SELECT * FROM siswa WHERE nama LIKE '%$input%'");
                        } else {
                            $query = mysqli_query($config, "SELECT * FROM siswa");
                        }
                    } else {
                        $query = mysqli_query($config, "SELECT * FROM siswa");
                    }

                    $cekdata = mysqli_num_rows($query);
                    if ($cekdata < 1) {
                        echo "<tr>";
                        echo "<td colspan='6'><center class='bg-danger text-white'>Data tidak ditemukan</center></td>";
                        echo "</tr>";
                        echo "<meta http-equiv='refresh' content='2;url=siswa.php'>";
                    } else {
                        $nomor = 1;
                        while ($data = mysqli_fetch_array($query)) {
                ?>
                <tr>
                    <td><?php echo $nomor; ?></td>
                    <td><?php echo $data['nama'] ?></td>
                    <td><?php echo $data['jenis_kelamin'] ?></td>
                    <td><?php echo $data['kelas'] ?></td>
                    <td><?php echo $data['jurusan'] ?></td>
                    <td>
                        <a href="hapus.php?id=<?php echo $data['nis']; ?>" 
                        onclick="return confirm('Yakin data <?php echo $data['nama']?> dihapus?')" class="btn btn-danger">Hapus</a>
                    </td>
                </tr>
                <?php
                            $nomor++;
                        }
                    }
                ?>
            </tbody>
        </table>
        <a href="tambah.php" class="btn btn-primary">Tambah Data</a>
    </div>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>