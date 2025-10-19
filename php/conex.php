<?php
$servername = "db.inf.uct.cl";
$username = "lchavez";
$password = "Yok+IR43NGmPZgJr1";
$dbname = "A2025_lchavez";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>

