<?php
include('config.php');
session_start();

$nis = $_GET['nis'];

// Query untuk mendapatkan data siswa
$sql_siswa = "SELECT * FROM siswa WHERE nis='$nis'";
$result_siswa = $conn->query($sql_siswa);
$row_siswa = $result_siswa->fetch_assoc();

// Query untuk mendapatkan hasil perhitungan
$sql_hasil = "SELECT h.nilai_total, j.nama_jurusan, j.deskripsi 
              FROM hasil h 
              JOIN jurusan j ON h.id_jurusan = j.id_jurusan 
              WHERE h.nis = '$nis'";
$result_hasil = $conn->query($sql_hasil);
$row_hasil = $result_hasil->fetch_assoc();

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

// Menghitung skor total (Si) untuk setiap jurusan
$sql_jurusan = "SELECT * FROM jurusan";
$result_jurusan = $conn->query($sql_jurusan);
$skor_total = [];
while ($row_jurusan = $result_jurusan->fetch_assoc()) {
    $id_jurusan = $row_jurusan['id_jurusan'];
    $skor_total[$id_jurusan] = 0;
    foreach ($normalisasi as $row) {
        $sql_lingkup = "SELECT * FROM lingkup_jurusan WHERE id_jurusan='$id_jurusan' AND id_kriteria=(SELECT id_kriteria FROM kriteria WHERE nama_kriteria = '{$row['nama_kriteria']}')";
        $result_lingkup = $conn->query($sql_lingkup);
        if ($result_lingkup->num_rows > 0) {
            $skor_total[$id_jurusan] += $row['bobot'] * $row['rij'];
        }
    }
}

// Fungsi untuk mengubah tanggal ke bahasa Indonesia
function tgl_indo($tanggal)
{
    $bulan = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal, 1 = bulan, 2 = tahun
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}

$tanggal_sekarang = tgl_indo(date('Y-m-d'));
$hari_sekarang = date('l');
$hari_indonesia = array(
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
);
$hari_sekarang = $hari_indonesia[$hari_sekarang];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekomendasi Jurusan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function printPage() {
            window.print();
        }
    </script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
        }

        .kop-surat {
            text-align: center;
        }

        .kop-surat img {
            width: 110px;
        }

        .kop-surat h2,
        .kop-surat h3 {
            margin: 0;
        }

        .container {
            max-width: 800px;
        }

        .garis {
            border-bottom: 2px solid black;
        }

        .ttd {
            text-align: right;
            margin-top: px;
        }

        .garis2 {
            display: inline-block;
            width: 200px;
            border-top: 2px solid black;
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body onload="printPage()">
    <div class="container mt-4">
        <div class="kop-surat pb-3">
            <div style="float: left; width: 15%;">
                <img src="img/sumbar.png" alt="">
            </div>
            <div style="display:inline-block; width: 70%;">
                <h2>SMK NEGERI 4 PAYAKUMBUH</h2>
                <h4>LAPORAN HASIL REKOMENDASI JURUSAN</h4>
                <p>Payakumbuh, <?php echo "$hari_sekarang, $tanggal_sekarang"; ?></p>
            </div>
            <div style="float: right; width: 15%;">
                <img src="img/smk.jpg" alt="">
            </div>
        </div>
        <div class="garis"></div>
        <div>
            <h4 class="text-center pt-2">DATA SISWA</h4>
            <table class="table table-bordered p-0">
                <tbody>
                    <tr>
                        <td class="m-0"><strong>NISN</strong></td>
                        <td><?php echo $row_siswa['nis']; ?></td>
                    </tr>
                    <tr>
                        <td class="m-0"><strong>Nama Siswa </strong></td>
                        <td><?php echo $row_siswa['nama_siswa']; ?></td>
                    </tr>
                    <tr>
                        <td class="m-0"><strong>Kelas</strong></td>
                        <td><?php echo $row_siswa['kelas']; ?></td>
                    </tr>
                </tbody>
            </table>

            <h4 class="text-center pt-2">HASIL REKOMENDASI</h4>
            <table class="table table-bordered p-0">
                <tbody>
                    <tr>
                        <td class="m-0"><strong>Jurusan Rekomendasi</strong></td>
                        <td><?php echo $row_hasil['nama_jurusan']; ?></td>
                    </tr>
                    <tr>
                        <td class="m-0"><strong>Deskripsi</strong></td>
                        <td> <?php echo $row_hasil['deskripsi']; ?></td>
                    </tr>
                    <tr>
                        <td class="m-0"><strong>Total Nilai</strong></td>
                        <td><?php echo $row_hasil['nilai_total']; ?>/0.5</td>
                    </tr>
                </tbody>
            </table>


            <p class="m-0"> </p>
            <p class="m-0"></p>
            <p class="m-0"> </p>

            <h4 class=" text-center pt-2">SKOR REKOMENDASI JURUSAN</h4>
            <table class="table table-bordered">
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
        <!-- <div class="ttd">
            <p>Payakumbuh, <?php echo "$hari_sekarang, $tanggal_sekarang"; ?></p>
            <p><strong>Kepala Sekolah</strong></p>
            <br><br>
            <p class="m-0"><strong>Dwisnarti, S.Si, M.Pd</strong></p>
            <div class="garis2 m-0"></div>
            <p class="m-0"><strong>NIP. 19800520 200604 2 008</strong></p>
        </div> -->
    </div>
</body>

</html>