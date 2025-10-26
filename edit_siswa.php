<?php
include('config.php');
include('header.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$nis = $_GET['nis'];

if (isset($_POST['submit'])) {
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $nilai = $_POST['nilai'];

    // Update data siswa
    $sql_siswa = "UPDATE siswa SET nama_siswa='$nama_siswa', kelas='$kelas' WHERE nis='$nis'";
    if ($conn->query($sql_siswa) === TRUE) {
        // Update nilai siswa
        foreach ($nilai as $id_kriteria => $nilai_kriteria) {
            $sql_nilai = "UPDATE nilai SET nilai='$nilai_kriteria' WHERE nis='$nis' AND id_kriteria='$id_kriteria'";
            $conn->query($sql_nilai);
        }
        $success_message = "Data siswa berhasil diperbarui.";
    } else {
        $error_message = "Terjadi kesalahan: " . $conn->error;
    }
}

// Query untuk mendapatkan data siswa
$sql_siswa = "SELECT * FROM siswa WHERE nis='$nis'";
$result_siswa = $conn->query($sql_siswa);
$row_siswa = $result_siswa->fetch_assoc();

// Query untuk mendapatkan nilai siswa
$sql_nilai = "SELECT * FROM nilai WHERE nis='$nis'";
$result_nilai = $conn->query($sql_nilai);
$nilai_siswa = [];
while ($row_nilai = $result_nilai->fetch_assoc()) {
    $nilai_siswa[$row_nilai['id_kriteria']] = $row_nilai['nilai'];
}

// Query untuk mendapatkan kriteria
$sql_kriteria = "SELECT * FROM kriteria";
$result_kriteria = $conn->query($sql_kriteria);
?>

<?php
include 'navbar.php';
?>

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Edit Data Siswa</h1>
        </div>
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

        <div class="card mx-auto mb-5 shadow-sm col-lg-6">
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="nis" class="form-label">NISN</label>
                        <input type="text" class="form-control disabel" readonly="" id="nis" name="nis" value="<?php echo $row_siswa['nis']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama_siswa" class="form-label">Nama Siswa</label>
                        <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" value="<?php echo $row_siswa['nama_siswa']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input type="text" class="form-control" id="kelas" name="kelas" value="<?php echo $row_siswa['kelas']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai</label>
                        <?php while ($row_kriteria = $result_kriteria->fetch_assoc()) { ?>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><?php echo $row_kriteria['nama_kriteria']; ?></span>
                                <input type="number" class="form-control" name="nilai[<?php echo $row_kriteria['id_kriteria']; ?>]" value="<?php echo $nilai_siswa[$row_kriteria['id_kriteria']] ?? ''; ?>" required>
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
    </section>
</div>


<?php include('footer.php'); ?>