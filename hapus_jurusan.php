<?php
include('config.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$id = $_GET['id'];

$sql = "DELETE FROM jurusan WHERE id_jurusan='$id'";
if ($conn->query($sql) === TRUE) {
    header('Location: jurusan.php');
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
