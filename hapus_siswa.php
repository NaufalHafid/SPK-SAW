<?php
include('config.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$nis = $_GET['nis'];

// Hapus data terkait di tabel nilai
$sql_nilai = "DELETE FROM nilai WHERE nis='$nis'";
if ($conn->query($sql_nilai) === TRUE) {
    // Hapus data terkait di tabel hasil
    $sql_hasil = "DELETE FROM hasil WHERE nis='$nis'";
    if ($conn->query($sql_hasil) === TRUE) {
        // Jika berhasil menghapus data di tabel nilai dan hasil, lanjutkan untuk menghapus data di tabel siswa
        $sql_siswa = "DELETE FROM siswa WHERE nis='$nis'";
        if ($conn->query($sql_siswa) === TRUE) {
            header('Location: siswa.php');
            exit();
        } else {
            echo "Error: " . $sql_siswa . "<br>" . $conn->error;
        }
    } else {
        echo "Error: " . $sql_hasil . "<br>" . $conn->error;
    }
} else {
    echo "Error: " . $sql_nilai . "<br>" . $conn->error;
}
