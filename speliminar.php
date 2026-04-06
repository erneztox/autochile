<?php
// speliminar.php
// Conexión a la base de datos MySQL (se asume que existe)
$conexion = new mysqli("localhost", "root", "", "bdconcesionario");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener el ID del cliente de la URL
if (isset($_GET['id'])) {
    $id = $conexion->real_escape_string($_GET['id']);
    
    // Preparar la instrucción SQL para eliminar el cliente
    $sql = "DELETE FROM clientes WHERE id = $id";

    if ($conexion->query($sql) === TRUE) {
        // Redirigir de vuelta al panel de gestión
        header("Location: gestion_clientes.php?mensaje=eliminado");
        exit();
    } else {
        echo "Error al eliminar el registro: " . $conexion->error;
    }
} else {
    // Si no se recibe ID, redirigir sin más
    header("Location: gestion_clientes.php");
    exit();
}

$conexion->close();
?>
