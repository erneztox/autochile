<?php
// buscar_cliente.php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "bdconcesionario");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Recibir el criterio de búsqueda mediante el método GET
$busqueda = isset($_GET['busqueda']) ? $conexion->real_escape_string($_GET['busqueda']) : "";
$sql = "SELECT id, nombre, apellido, telefono, email FROM clientes WHERE nombre LIKE '%$busqueda%' OR apellido LIKE '%$busqueda%' OR email LIKE '%$busqueda%' ORDER BY id DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Clientes - AutoChile</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <h2><i class="fa-solid fa-magnifying-glass"></i> Buscador de Clientes</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 30px;">Introduzca el nombre o apellido para realizar la búsqueda.</p>

    <form action="buscar_cliente.php" method="GET" style="max-width: 100%; display: flex; gap: 10px; margin-bottom: 40px;">
        <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Escriba aquí para buscar..." style="flex: 1; margin: 0;">
        <button type="submit" class="btn btn-accent" style="white-space: nowrap;"><i class="fa-solid fa-search"></i> Buscar</button>
        <a href="gestion_clientes.php" class="btn btn-primary" style="white-space: nowrap;"><i class="fa-solid fa-users"></i> Listar Todos</a>
    </form>

    <?php if ($busqueda != ""): ?>
        <p style="margin-bottom: 20px; font-weight: 600; color: #2c3e50;">Resultados para "<?php echo htmlspecialchars($busqueda); ?>":</p>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultado && $resultado->num_rows > 0) {
                        while($fila = $resultado->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $fila['id'] . "</td>";
                            echo "<td><strong>" . htmlspecialchars($fila['nombre']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($fila['apellido']) . "</td>";
                            echo "<td>" . htmlspecialchars($fila['telefono']) . "</td>";
                            echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                            echo "<td>
                                    <a href='editar_cliente.php?id=" . $fila['id'] . "' class='btn btn-warning' style='padding: 6px 12px; font-size: 0.8rem;' title='Editar'><i class='fa-solid fa-pen-to-square'></i></a>
                                    <a href='speliminar.php?id=" . $fila['id'] . "' class='btn btn-danger' style='padding: 6px 12px; font-size: 0.8rem;' title='Eliminar' onclick='return confirm(\"¿Está seguro de eliminar este registro?\")'><i class='fa-solid fa-trash'></i></a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; padding: 40px; color: #64748b;'>No se encontraron registros que coincidan con su búsqueda.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
<?php $conexion->close(); ?>
