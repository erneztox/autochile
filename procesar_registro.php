<?php
// procesar_registro.php
// Configuración de conexión a la base de datos MySQL (ajustar según servidor real)
$servidor = "localhost";
$usuario = "root";
$contraseña = "";
$base_datos = "bdconcesionario";

// Crear la conexión
$conexion = new mysqli($servidor, $usuario, $contraseña, $base_datos);

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Recibir los datos enviados desde el formulario mediante el método POST
// En un sistema real, se debería usar real_escape_string para evitar SQL Injection
$nombre = $conexion->real_escape_string($_POST['nombre']);
$apellido = $conexion->real_escape_string($_POST['apellido']);
$telefono = $conexion->real_escape_string($_POST['telefono']);
$sexo = $conexion->real_escape_string($_POST['sexo']);
$direccion = $conexion->real_escape_string($_POST['direccion']);
$email = $conexion->real_escape_string($_POST['email']);

// Preparar la instrucción SQL para insertar los datos en la tabla 'clientes'
$sql = "INSERT INTO clientes (nombre, apellido, telefono, sexo, direccion, email)
        VALUES ('$nombre', '$apellido', '$telefono', '$sexo', '$direccion', '$email')";

if ($conexion->query($sql) === TRUE) {
    // Redirigir con mensaje de éxito (simplificado)
    header("Location: gestion_clientes.php?mensaje=registrado");
    exit();
} else {
    echo "Error al registrar cliente: " . $conexion->error;
}

// Cerrar la conexión a la base de datos
$conexion->close();
?>
