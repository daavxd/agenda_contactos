<?php
$host = "sql202.infinityfree.com";
$usuario = "if0_43509652";
$password = "Daav2006";
$bd = "if0_43509652_agenda_contactos";

$conexion = mysqli_connect($host, $usuario, $password, $bd);

if (!$conexion) {
    die("Error de conexión a la base de datos: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8mb4");
?>