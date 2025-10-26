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
    $id_jurusan = $_POST['id_jurusan'];
    $id_kriteria = $_POST['id_kriteria'];

    $sql = "UPDATE lingkup_jurusan SET id_jurusan='$id_jurusan', id_kriteria='$id_kriteria' WHERE id_lingkup_jurusan='$id'";
    if ($conn->query($sql) === TRUE) {
        header('Location: lingkup_jurusan.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Query untuk mendapatkan data lingkup jurusan
$sql = "SELECT * FROM lingkup_jurusan WHERE id_lingkup_jurusan='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

// Query untuk mendapatkan daftar jurusan dan kriteria
$sql_jurusan = "SELECT * FROM jurusan";
$sql_kriteria = "SELECT * FROM kriteria";
$result_jurusan = $conn->query($sql_jurusan);
$result_kriteria = $conn->query($sql_kriteria);
?>
<?php
include 'navbar.php';
?>
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Edit Data Lingkup Jurusan</h1>
        </div>
        <div class="container mt-4 d-flex justify-content-center">
            <div class="card mb-4 shadow-sm col-lg-6">
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="id_jurusan">Jurusan</label>
                            <select class="form-control" id="id_jurusan" name="id_jurusan" required>
                                <?php while ($row_jurusan = $result_jurusan->fetch_assoc()) { ?>
                                    <option value="<?php echo $row_jurusan['id_jurusan']; ?>" <?php if ($row_jurusan['id_jurusan'] == $row['id_jurusan']) echo 'selected'; ?>><?php echo $row_jurusan['nama_jurusan']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="id_kriteria">Kriteria</label>
                            <select class="form-control" id="id_kriteria" name="id_kriteria" required>
                                <?php while ($row_kriteria = $result_kriteria->fetch_assoc()) { ?>
                                    <option value="<?php echo $row_kriteria['id_kriteria']; ?>" <?php if ($row_kriteria['id_kriteria'] == $row['id_kriteria']) echo 'selected'; ?>><?php echo $row_kriteria['nama_kriteria']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success" name="submit"><i class="bi bi-check-circle"></i> Simpan</button>
                            <a href="lingkup_jurusan.php" class="btn btn-primary ">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('footer.php'); ?>