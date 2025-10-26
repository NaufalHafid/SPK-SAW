<?php
include('config.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$id = $_GET['id'];

$sql = "DELETE FROM kriteria WHERE id_kriteria='$id'";
if ($conn->query($sql) === TRUE) {
    header('Location: kriteria.php');
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
