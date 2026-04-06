<?php
// speditar.php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "bdconcesionario");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Recibir los datos enviados desde el formulario mediante el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $conexion->real_escape_string($_POST['id']);
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $apellido = $conexion->real_escape_string($_POST['apellido']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $sexo = $conexion->real_escape_string($_POST['sexo']);
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    $email = $conexion->real_escape_string($_POST['email']);

    // Construir la instrucción SQL UPDATE
    $sql = "UPDATE clientes SET 
            nombre='$nombre', 
            apellido='$apellido', 
            telefono='$telefono', 
            sexo='$sexo', 
            direccion='$direccion', 
            email='$email' 
            WHERE id=$id";

    if ($conexion->query($sql) === TRUE) {
        // Redirigir de vuelta al panel con mensaje de éxito (simplificado)
        header("Location: gestion_clientes.php?mensaje=actualizado");
        exit();
    } else {
        echo "Error actualizando registro: " . $conexion->error;
    }
}

$conexion->close();
?>
