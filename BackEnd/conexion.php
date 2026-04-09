<?php
$host = "localhost";
$usuario = "root";
$password = "";
$bd = "ventas_db";

// Crear conexión
$conn = new mysqli($host, $usuario, $password, $bd);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Opcional: establecer charset
$conn->set_charset("utf8");
?>