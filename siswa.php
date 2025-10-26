<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
include 'config.php';
include 'header.php';
?>

<?php
include 'navbar.php';
?>

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Siswa</h1>
        </div>
        <div class="container mt-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <a href="input_siswa.php" class="btn btn-primary mb-4"><i class=""></i> Tambah Siswa</a>
                        <!-- Formulir Pencarian -->
                        <form method="get" action="" class="mb-3 col-lg-4">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Cari siswa..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>NISN</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $search = isset($_GET['search']) ? $_GET['search'] : '';
                                $sql = "SELECT * FROM siswa 
                                        WHERE nis LIKE '%$search%' OR nama_siswa LIKE '%$search%' OR kelas LIKE '%$search%' 
                                        ORDER BY nama_siswa ASC"; // Mengurutkan berdasarkan nama siswa
                                $result = $conn->query($sql);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                <td>{$row['nis']}</td>
                                <td>{$row['nama_siswa']}</td>
                                <td>{$row['kelas']}</td>
                                <td>";
                                    $nis = $row['nis'];
                                    $nilai_sql = "SELECT k.nama_kriteria, n.nilai 
                                      FROM nilai n 
                                      JOIN kriteria k ON n.id_kriteria = k.id_kriteria 
                                      WHERE n.nis = '$nis'";
                                    $nilai_result = $conn->query($nilai_sql);
                                    echo "<ul class='list-unstyled'>";
                                    while ($nilai_row = $nilai_result->fetch_assoc()) {
                                        echo "<li>{$nilai_row['nama_kriteria']}: {$nilai_row['nilai']}</li>";
                                    }
                                    echo "</ul>";
                                    echo "</td>
                              <td>
                                  <a href='edit_siswa.php?nis={$row['nis']}' class='btn btn-warning btn-sm'><i class='bi bi-pencil'></i> Edit</a>
                                  <a href='hapus_siswa.php?nis={$row['nis']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'><i class='bi bi-trash'></i> Hapus</a>
                              </td>
                              </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>