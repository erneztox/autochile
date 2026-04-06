<?php
// editar_cliente.php
// Conexión a la base de datos (se debe asegurar que bdconcesionario exista)
$conexion = new mysqli("localhost", "root", "", "bdconcesionario");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener el ID del cliente de la URL
if (!isset($_GET['id'])) {
    header("Location: gestion_clientes.php");
    exit();
}

$id = $conexion->real_escape_string($_GET['id']);
$sql = "SELECT id, nombre, apellido, telefono, sexo, direccion, email FROM clientes WHERE id = $id";
$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    $cliente = $resultado->fetch_assoc();
} else {
    header("Location: gestion_clientes.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente - AutoChile</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <h2><i class="fa-solid fa-user-edit"></i> Editar Datos del Cliente</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 30px;">Actualice la información del registro ID: <?php echo htmlspecialchars($cliente['id']); ?></p>

    <form action="speditar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($cliente['id']); ?>">

        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
        </div>

        <div class="form-group">
            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($cliente['apellido']); ?>" required>
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono:</label>
            <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono']); ?>" required>
        </div>

        <div class="form-group">
            <label for="sexo">Sexo:</label>
            <select id="sexo" name="sexo" required>
                <option value="Masculino" <?php if($cliente['sexo'] == 'Masculino') echo 'selected'; ?>>Masculino</option>
                <option value="Femenino" <?php if($cliente['sexo'] == 'Femenino') echo 'selected'; ?>>Femenino</option>
                <option value="Otro" <?php if($cliente['sexo'] == 'Otro') echo 'selected'; ?>>Otro</option>
            </select>
        </div>

        <div class="form-group">
            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($cliente['direccion']); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>" required>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-warning" style="flex: 2;"><i class="fa-solid fa-save"></i> Guardar Cambios</button>
            <a href="gestion_clientes.php" class="btn btn-danger" style="flex: 1;"><i class="fa-solid fa-xmark"></i> Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>
<?php $conexion->close(); ?>
