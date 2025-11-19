<?php
$host = "localhost";
$user = "root";      // tu usuario MySQL
$pass = "";          // tu contraseña MySQL
$db   = "mi_calculadora";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
