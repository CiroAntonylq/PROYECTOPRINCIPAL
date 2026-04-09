<?php
// Incluye la conexión
include("conexion.php");

// Verificar método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir datos del formulario
    $producto = $_POST["producto"];
    $cantidad = $_POST["cantidad"];
    $precio = $_POST["precio"];
    $total = $cantidad * $precio;

    // Validación básica
    if (!empty($producto) && $cantidad > 0 && $precio > 0) {

        // Preparar consulta segura
        $stmt = $conn->prepare("INSERT INTO ventas (producto, cantidad, precio, total) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sidd", $producto, $cantidad, $precio, $total);

        // Ejecutar
        if ($stmt->execute()) {
            // Venta guardada correctamente, redirige a la tabla
            header("Location: listar_ventas.php");
            exit();
        } else {
            echo "<h2 style='color:red;'>❌ Error al guardar: " . $stmt->error . "</h2>";
        }

        $stmt->close();
    } else {
        echo "<h2 style='color:orange;'>⚠️ Datos inválidos</h2>";
    }
}

$conn->close();
?>