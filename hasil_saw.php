<?php
include('config.php');
include('header.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Fungsi untuk mendapatkan hasil perhitungan semua siswa
function get_hasil_perhitungan($conn)
{
    $sql = "SELECT h.nis, s.nama_siswa, s.kelas, j.nama_jurusan, h.nilai_total 
            FROM hasil h
            JOIN siswa s ON h.nis = s.nis
            JOIN jurusan j ON h.id_jurusan = j.id_jurusan
            ORDER BY s.nama_siswa ASC"; // Mengurutkan berdasarkan nama siswa
    return $conn->query($sql);
}

// Fungsi untuk mendapatkan statistik hasil perhitungan
function get_statistik($conn)
{
    $sql = "SELECT j.nama_jurusan, COUNT(*) AS jumlah_siswa, AVG(h.nilai_total) AS nilai_rata_rata
            FROM hasil h
            JOIN jurusan j ON h.id_jurusan = j.id_jurusan
            GROUP BY j.nama_jurusan";
    return $conn->query($sql);
}

if (isset($_POST['submit'])) {
    $nis = $_POST['nis'];

    // Query untuk mendapatkan data siswa
    $sql_siswa = "SELECT * FROM siswa WHERE nis='$nis'";
    $result_siswa = $conn->query($sql_siswa);
    $row_siswa = $result_siswa->fetch_assoc();

    // Query untuk mendapatkan nilai siswa
    $sql_nilai = "SELECT k.nama_kriteria, k.bobot, k.tipe, n.nilai 
                  FROM nilai n 
                  JOIN kriteria k ON n.id_kriteria = k.id_kriteria 
                  WHERE n.nis = '$nis'";
    $result_nilai = $conn->query($sql_nilai);

    // Membuat matriks keputusan
    $matriks_keputusan = [];
    while ($row_nilai = $result_nilai->fetch_assoc()) {
        $matriks_keputusan[] = $row_nilai;
    }

    // Normalisasi matriks keputusan
    $normalisasi = [];
    foreach ($matriks_keputusan as $row) {
        $kriteria = $row['nama_kriteria'];
        $nilai = $row['nilai'];

        // Mengambil nilai maksimum dan minimum dari matriks keputusan yang sesuai dengan kriteria
        $nilai_kriteria = array_column($matriks_keputusan, 'nilai', 'nama_kriteria');
        $max_nilai = max($nilai_kriteria);
        $min_nilai = min($nilai_kriteria);

        if ($row['tipe'] == 'benefit') {
            $row['rij'] = $nilai / $max_nilai;
        } else {
            $row['rij'] = $min_nilai / $nilai;
        }

        $normalisasi[] = $row;
    }

    // Menghitung skor total untuk setiap jurusan
    $sql_jurusan = "SELECT * FROM jurusan";
    $result_jurusan = $conn->query($sql_jurusan);
    $skor_total = [];

    while ($row_jurusan = $result_jurusan->fetch_assoc()) {
        $id_jurusan = $row_jurusan['id_jurusan'];
        $skor_total[$id_jurusan] = 0;

        foreach ($normalisasi as $row) {
            // Ambil lingkup jurusan berdasarkan kriteria
            $sql_lingkup = "SELECT * FROM lingkup_jurusan WHERE id_jurusan='$id_jurusan' 
                        AND id_kriteria=(SELECT id_kriteria FROM kriteria WHERE nama_kriteria = '{$row['nama_kriteria']}')";
            $result_lingkup = $conn->query($sql_lingkup);

            if ($result_lingkup->num_rows > 0) {
                // Implementasi rumus Sk = Σ (Rij * Wi)
                $skor_total[$id_jurusan] += $row['rij'] * $row['bobot']; // Rij = nilai normalisasi, Wi = bobot
            }
        }
    }

    // Menentukan jurusan rekomendasi
    $id_jurusan_rekomendasi = array_keys($skor_total, max($skor_total))[0];
    $sql_jurusan_rekomendasi = "SELECT * FROM jurusan WHERE id_jurusan='$id_jurusan_rekomendasi'";
    $result_jurusan_rekomendasi = $conn->query($sql_jurusan_rekomendasi);
    $row_jurusan_rekomendasi = $result_jurusan_rekomendasi->fetch_assoc();
    $total_nilai = max($skor_total);

    // Menghapus hasil lama jika ada
    $sql_delete_hasil = "DELETE FROM hasil WHERE nis='$nis'";
    $conn->query($sql_delete_hasil);

    // Menyimpan hasil baru ke dalam tabel hasil
    $sql_hasil = "INSERT INTO hasil (nis, id_jurusan, nilai_total) VALUES ('$nis', '$id_jurusan_rekomendasi', '$total_nilai')";
    $conn->query($sql_hasil);
}
?>
<?php
include('navbar.php');
?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Rekomendasi Jurusan</h1>
        </div>
        <div class="container mt-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3 form-group">
                            <label for="nis" class="form-label">Pilih Siswa</label>
                            <select class="form-control select2" id="nis" name="nis" required>
                                <option value="">Pilih NISN atau Nama Siswa</option>
                                <?php
                                // Query untuk mendapatkan daftar siswa dan mengurutkan berdasarkan nama_siswa
                                $sql_siswa_dropdown = "SELECT * FROM siswa ORDER BY nama_siswa ASC";
                                $result_siswa_dropdown = $conn->query($sql_siswa_dropdown);
                                while ($row_siswa_dropdown = $result_siswa_dropdown->fetch_assoc()) {
                                    echo "<option value='{$row_siswa_dropdown['nis']}'>{$row_siswa_dropdown['nis']} - {$row_siswa_dropdown['nama_siswa']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" name="submit"><i class="bi bi-calculator"></i> Hitung</button>
                    </form>

                </div>
            </div>
        </div>

        <div class="container mt-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <?php if (isset($_POST['submit'])) { ?>
                        <hr>
                        <div class="card-header">
                            <h3 class="mt-4">Matriks Keputusan</h3>
                        </div>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Kriteria</th>
                                    <th>Nilai</th>
                                    <th>Bobot</th>
                                    <th>Hasil Normalisasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($normalisasi as $row) { ?>
                                    <tr>
                                        <td><?php echo $row['nama_kriteria']; ?></td>
                                        <td><?php echo $row['nilai']; ?></td>
                                        <td><?php echo $row['bobot']; ?></td>
                                        <td><?php echo $row['rij']; ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                        <div class="card-header">
                            <h3 class="mt-4">Total Skor Setiap Jurusan</h3>
                        </div>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Jurusan</th>
                                    <th>Skor Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($skor_total as $id_jurusan => $skor) {
                                    $sql_jurusan = "SELECT * FROM jurusan WHERE id_jurusan='$id_jurusan'";
                                    $result_jurusan = $conn->query($sql_jurusan);
                                    $row_jurusan = $result_jurusan->fetch_assoc();
                                    echo "<tr>
                                  <td>{$row_jurusan['nama_jurusan']}</td>
                                  <td>{$skor}</td>
                                  </tr>";
                                } ?>
                            </tbody>
                        </table>
                </div>
            </div>
        </div>

        <div class="container mt-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <div class="card-header">
                        <h3 class="mt-4">Rekomendasi Jurusan</h3>
                    </div>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <p><strong>NISN:</strong> <?php echo $row_siswa['nis']; ?></p>
                            <p><strong>Nama Siswa:</strong> <?php echo $row_siswa['nama_siswa']; ?></p>
                            <p><strong>Kelas:</strong> <?php echo $row_siswa['kelas']; ?></p>
                            <p><strong>Jurusan Rekomendasi:</strong> <?php echo $row_jurusan_rekomendasi['nama_jurusan']; ?></p>
                            <p><strong>Deskripsi:</strong> <?php echo $row_jurusan_rekomendasi['deskripsi']; ?></p>
                            <p><strong>Total Nilai:</strong> <?php echo $total_nilai; ?></p>
                            <a href="cetak_hasil.php?nis=<?php echo $row_siswa['nis']; ?>" target="_blank" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Hasil</a>
                        </div>
                    </div>
                <?php } ?>
                </div>
            </div>
        </div>

        <hr>


        <div class="container mt-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <div class="card-header">
                        <h3 class="mt-4">Laporan Hasil Perhitungan</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Jurusan Rekomendasi</th>
                                    <th>Total Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $hasil_perhitungan = get_hasil_perhitungan($conn);
                                while ($row_hasil = $hasil_perhitungan->fetch_assoc()) {
                                    echo "<tr>
                                <td>{$row_hasil['nis']}</td>
                                <td>{$row_hasil['nama_siswa']}</td>
                                <td>{$row_hasil['kelas']}</td>
                                <td>{$row_hasil['nama_jurusan']}</td>
                                <td>{$row_hasil['nilai_total']}</td>
                              </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <div class="card-header">
                        <h3 class="mt-4">Statistik Hasil Perhitungan</h3>
                    </div>
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Jurusan</th>
                                <th>Jumlah Siswa</th>
                                <th>Nilai Rata-Rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $statistik = get_statistik($conn);
                            while ($row_statistik = $statistik->fetch_assoc()) {
                                echo "<tr>
                                <td>{$row_statistik['nama_jurusan']}</td>
                                <td>{$row_statistik['jumlah_siswa']}</td>
                                <td>{$row_statistik['nilai_rata_rata']}</td>
                              </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<?php include('footer.php'); ?>