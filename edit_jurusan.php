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
    $nama_jurusan = $_POST['nama_jurusan'];
    $deskripsi = $_POST['deskripsi'];

    $sql = "UPDATE jurusan SET nama_jurusan='$nama_jurusan', deskripsi='$deskripsi' WHERE id_jurusan='$id'";
    if ($conn->query($sql) === TRUE) {
        header('Location: jurusan.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Query untuk mendapatkan data jurusan
$sql = "SELECT * FROM jurusan WHERE id_jurusan='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<?php
include 'navbar.php';
?>

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Edit Data Jurusan</h1>
        </div>
        <div class="container mt-4 d-flex justify-content-center">
            <div class="card mb-4 shadow-sm col-lg-6 ">
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="nama_jurusan" class="form-label">Nama Jurusan</label>
                            <input type="text" class="form-control" id="nama_jurusan" name="nama_jurusan" value="<?php echo $row['nama_jurusan']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" required><?php echo $row['deskripsi']; ?></textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success" name="submit"><i class="bi bi-check-circle"></i> Submit</button>
                            <a href="jurusan.php" class="btn btn-primary ">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>


<?php include('footer.php'); ?>