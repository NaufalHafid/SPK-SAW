<?php
include('config.php');
include('header.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kriteria = $_POST['nama_kriteria'];
    $bobot = $_POST['bobot'];
    $tipe = $_POST['tipe'];

    $sql = "INSERT INTO kriteria (nama_kriteria, bobot, tipe) VALUES ('$nama_kriteria', '$bobot', '$tipe')";
    if ($conn->query($sql) === TRUE) {
        header('Location: kriteria.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<?php
include 'navbar.php';
?>

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Tambah Data Kriteria</h1>
        </div>
        <div class="container mt-4 d-flex justify-content-center">
            <div class="card mb-4 shadow-sm col-lg-6">
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
                            <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria" required>
                        </div>
                        <div class="mb-3">
                            <label for="bobot" class="form-label">Bobot</label>
                            <input type="number" class="form-control" id="bobot" name="bobot" step="0.1" min="0.1" required>
                        </div>
                        <div class="mb-3">
                            <label for="tipe">Tipe</label>
                            <select class="form-control" id="tipe" name="tipe" required>
                                <option value="" disabled selected>Pilih Tipe</option>
                                <option value="benefit">Benefit</option>
                                <option value="cost">Cost</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success" name="submit"><i class="bi bi-check-circle"></i> Simpan</button>
                            <a href="kriteria.php" class="btn btn-primary ">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('footer.php'); ?>