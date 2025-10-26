<?php
include('config.php');
include('header.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

if (isset($_POST['submit'])) {
    $nis = $_POST['nis'];
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $nilai = $_POST['nilai'];

    // Insert data siswa
    $sql_siswa = "INSERT INTO siswa (nis, nama_siswa, kelas) VALUES ('$nis', '$nama_siswa', '$kelas')";
    if ($conn->query($sql_siswa) === TRUE) {
        // Insert nilai siswa
        foreach ($nilai as $id_kriteria => $nilai_kriteria) {
            $sql_nilai = "INSERT INTO nilai (nis, id_kriteria, nilai) VALUES ('$nis', '$id_kriteria', '$nilai_kriteria')";
            $conn->query($sql_nilai);
        }
        $success_message = "Data siswa berhasil ditambahkan.";
    } else {
        $error_message = "Terjadi kesalahan: " . $conn->error;
    }
}


// Query untuk mendapatkan kriteria
$sql_kriteria = "SELECT * FROM kriteria";
$result_kriteria = $conn->query($sql_kriteria);
?>

<?php if (isset($success_message)) { ?>
    <div class="alert alert-success" role="alert">
        <?php echo $success_message; ?>
    </div>
<?php } ?>
<?php if (isset($error_message)) { ?>
    <div class="alert alert-danger" role="alert">
        <?php echo $error_message; ?>
    </div>
<?php } ?>

<?php
include 'navbar.php';
?>

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Tambah Data Siswa</h1>
        </div>

        <div class="container mt-4 col-lg-6 d-flex justify-content-center">
            <div class="card mb-4 shadow-sm ">
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3 ">
                            <label for="nis" class="form-label">NISN</label>
                            <input type="text" class="form-control" id="nis" name="nis" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_siswa" class="form-label">Nama Siswa</label>
                            <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" required>
                        </div>
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas</label>
                            <input type="text" class="form-control" id="kelas" name="kelas" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nilai</label>
                            <?php while ($row_kriteria = $result_kriteria->fetch_assoc()) { ?>
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><?php echo $row_kriteria['nama_kriteria']; ?></span>
                                    <input type="number" class="form-control" name="nilai[<?php echo $row_kriteria['id_kriteria']; ?>]" required>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success" name="submit"><i class="bi bi-check-circle"></i> Simpan</button>
                            <a href="siswa.php" class="btn btn-primary ">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>


<?php include('footer.php'); ?>