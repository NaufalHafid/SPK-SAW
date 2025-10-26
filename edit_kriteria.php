<?php
include('config.php');
include('header.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kriteria = $_POST['nama_kriteria'];
    $bobot = $_POST['bobot'];
    $tipe = $_POST['tipe'];

    $sql = "UPDATE kriteria SET nama_kriteria='$nama_kriteria', bobot='$bobot', tipe='$tipe' WHERE id_kriteria='$id'";
    if ($conn->query($sql) === TRUE) {
        header('Location: kriteria.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Query untuk mendapatkan data kriteria
$sql = "SELECT * FROM kriteria WHERE id_kriteria='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<?php
include 'navbar.php';
?>

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Edit Data Kriteria</h1>
        </div>
        <div class="container mt-4 d-flex justify-content-center">
            <div class="card mb-4 shadow-sm col-lg-6">
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
                            <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria" value="<?php echo $row['nama_kriteria']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="bobot" class="form-label">Bobot</label>
                            <input type="number" class="form-control" id="bobot" name="bobot" step="0.1" min="0.1" value="<?php echo $row['bobot']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="tipe">Tipe</label>
                            <select class="form-control" id="tipe" name="tipe" required>
                                <option value="benefit" <?php if ($row['tipe'] == 'benefit') echo 'selected'; ?>>Benefit</option>
                                <option value="cost" <?php if ($row['tipe'] == 'cost') echo 'selected'; ?>>Cost</option>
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