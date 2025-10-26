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

// Query untuk mendapatkan data kriteria dengan filter pencarian
$sql = "SELECT * FROM kriteria WHERE id_kriteria LIKE '%$search%' OR nama_kriteria LIKE '%$search%' OR tipe LIKE '%$search%'";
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
            <h1>Data Kriteria</h1>
        </div>
        <div class="container mt-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <a href="input_kriteria.php" class="btn btn-primary mb-4"><i class=""></i> Tambah Kriteria</a>
                        <!-- Formulir Pencarian -->
                        <form method="get" action="" class="mb-3 col-lg-4">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Cari Kriteria..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID Kriteria</th>
                                    <th>Nama Kriteria</th>
                                    <th>Bobot</th>
                                    <th>Tipe</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo $row['id_kriteria']; ?></td>
                                        <td><?php echo $row['nama_kriteria']; ?></td>
                                        <td><?php echo $row['bobot']; ?></td>
                                        <td><?php echo $row['tipe']; ?></td>
                                        <td>
                                            <a href="edit_kriteria.php?id=<?php echo $row['id_kriteria']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                                            <a href="hapus_kriteria.php?id=<?php echo $row['id_kriteria']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');"><i class="bi bi-trash-fill"></i> Hapus</a>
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