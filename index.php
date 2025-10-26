<?php
include('config.php');
include('header.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Fungsi untuk mendapatkan statistik data
function get_total_data($conn)
{
    $total_data = [];
    $total_data['siswa'] = $conn->query("SELECT COUNT(*) AS total FROM siswa")->fetch_assoc()['total'];
    $total_data['jurusan'] = $conn->query("SELECT COUNT(*) AS total FROM jurusan")->fetch_assoc()['total'];
    $total_data['kriteria'] = $conn->query("SELECT COUNT(*) AS total FROM kriteria")->fetch_assoc()['total'];
    return $total_data;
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

// Mengambil data statistik
$total_data = get_total_data($conn);
$statistik = get_statistik($conn);
$jurusan_labels = [];
$jumlah_siswa_data = [];
$nilai_rata_rata_data = [];
while ($row_statistik = $statistik->fetch_assoc()) {
    $jurusan_labels[] = $row_statistik['nama_jurusan'];
    $jumlah_siswa_data[] = $row_statistik['jumlah_siswa'];
    $nilai_rata_rata_data[] = $row_statistik['nilai_rata_rata'];
}
?>

<?php
include('navbar.php');
?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Dashboard</h1>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="far fa-user"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Data Siswa</h4>
                        </div>
                        <div class="card-body">
                            <?php echo $total_data['siswa']; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="far fa-newspaper"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Jurusan</h4>
                        </div>
                        <div class="card-body">
                            <?php echo $total_data['jurusan']; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="far fa-file"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Kriteria</h4>
                        </div>
                        <div class="card-body">
                            <?php echo $total_data['siswa']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 col-md-12 col-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Statistics</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="nilaiRataRataChart"></canvas>
                        <hr>
                        <canvas id="jumlahSiswaChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12 col-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4>SPK Pemilihan Jurusan Kuliah</h4>
                    </div>

                    <div class="card-body">
                        <p>Aplikasi ini dirancang untuk membantu menentukan jurusan kuliah yang sesuai berdasarkan nilai mata pelajaran siswa menggunakan metode SAW (Simple Additive Weighting) yang telah dimodifikasi sedemikian rupa untuk memenuhi kebutuhan sistem. Berikut adalah fitur yang tersedia pada aplikasi ini:</p>
                        <ul class="list-unstyled list-unstyled-border">
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Data Siswa</div>
                                    <span class="text-small">Tambahkan data siswa besera nilai kompetensi jurusanya.</span>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Perhitungan</div>
                                    <span class="text-small">Lakukan Perhitungan untuk mendapatkan hasil rekomendasi jurusan setelah menginputkan data siswa.</span>
                                    <u class="text-small underline">Anda Dapat mencetak hasilnya di tombol cetak pada Card hasil rekomendasi</u>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Data Lainnya</div>
                                    <ul>
                                        <li><b>Data Jurusan: </b><span class="text-small">Manajemen data jurusan seperti merubah Deskripsi ataupun nama jurusan yang lebih relevan sesuai perkembangan zaman.</span></li>
                                        <li><b>Data Kriteria: </b><span class="text-small">Manajemen data kriteria seperti merubah nama matapelajaran sesuai dengan kirukulum yang tersedia.</span></li>
                                        <li><b>Data Lingkup Jurusan: </b><span class="text-small">Manajemen data Lingkup jurusan dengan memilih Mata Pelajaran apa yang sesuai dengan Jurusan tersebut.</span></li>
                                    </ul>

                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Ruang Lingkup Jurusan</h4>
                        <div class="card-header-action">
                            <a href="lingkup_jurusan.php" class="btn btn-primary">View All</a>
                        </div>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Jurusan</th>
                                    <th>Kriteria</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql_lingkup = "SELECT j.nama_jurusan, GROUP_CONCAT(k.nama_kriteria SEPARATOR ', ') AS kriteria 
                                    FROM lingkup_jurusan lj
                                    JOIN jurusan j ON lj.id_jurusan = j.id_jurusan
                                    JOIN kriteria k ON lj.id_kriteria = k.id_kriteria
                                    GROUP BY j.nama_jurusan";
                                $result_lingkup = $conn->query($sql_lingkup);
                                while ($row_lingkup = $result_lingkup->fetch_assoc()) {
                                    echo "<tr>
                                <td>{$row_lingkup['nama_jurusan']}</td>
                                <td>{$row_lingkup['kriteria']}</td>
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


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Mengaktifkan tooltip Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Data untuk Grafik Jumlah Siswa per Jurusan
    var ctx = document.getElementById('jumlahSiswaChart').getContext('2d');
    var jumlahSiswaChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($jurusan_labels); ?>,
            datasets: [{
                label: 'Jumlah Siswa',
                data: <?php echo json_encode($jumlah_siswa_data); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Data untuk Grafik Nilai Rata-Rata per Jurusan
    var ctx2 = document.getElementById('nilaiRataRataChart').getContext('2d');
    var nilaiRataRataChart = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($jurusan_labels); ?>,
            datasets: [{
                label: 'Nilai Rata-Rata',
                data: <?php echo json_encode($nilai_rata_rata_data); ?>,
                backgroundColor: 'rgba(255, 206, 86, 0.2)',
                borderColor: 'rgba(255, 206, 86, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<?php include('footer.php'); ?>