<?php
include('config.php');
include('header.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Mengambil parameter pencarian jika ada
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Query untuk mendapatkan data lingkup jurusan dengan filter pencarian
$sql = "SELECT lj.id_lingkup_jurusan, j.nama_jurusan, k.nama_kriteria 
        FROM lingkup_jurusan lj
        JOIN jurusan j ON lj.id_jurusan = j.id_jurusan
        JOIN kriteria k ON lj.id_kriteria = k.id_kriteria
        WHERE j.nama_jurusan LIKE '%$search%' OR k.nama_kriteria LIKE '%$search%'";
$result = $conn->query($sql);

if (!$result) {
    die("Query Error: " . $conn->error);
}
?>

<?php
include 'navbar.php';
?>
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Lingkup Jurusan</h1>
        </div>
        <div class="container mt-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <a href="input_lingkup_jurusan.php" class="btn btn-primary mb-4"><i class=""></i> Tambah Lingkup Jurusan</a>
                        <!-- Formulir Pencarian -->
                        <form method="get" action="" class="mb-3 col-lg-4">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Cari Lingkup Jurusan..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Jurusan</th>
                                    <th>Kriteria</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo $row['nama_jurusan']; ?></td>
                                        <td><?php echo $row['nama_kriteria']; ?></td>
                                        <td>
                                            <a href="edit_lingkup_jurusan.php?id=<?php echo $row['id_lingkup_jurusan']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                                            <a href="hapus_lingkup_jurusan.php?id=<?php echo $row['id_lingkup_jurusan']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');"><i class="bi bi-trash-fill"></i> Hapus</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('footer.php'); ?>