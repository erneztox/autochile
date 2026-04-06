<?php
// gestion_clientes.php
// Conexión a la base de datos (se debe asegurar que bdconcesionario exista)
$conexion = new mysqli("localhost", "root", "", "bdconcesionario");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Consulta para obtener todos los clientes registrados
$sql = "SELECT id, nombre, apellido, telefono, sexo, direccion, email FROM clientes ORDER BY id DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Clientes - AutoChile</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <h2><i class="fa-solid fa-users"></i> Panel de Gestión de Clientes</h2>

    <?php if(isset($_GET['mensaje']) && $_GET['mensaje'] == 'registrado'): ?>
        <div style="background-color: #2ecc71; color: white; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 25px;">
            ¡Cliente registrado con éxito!
        </div>
    <?php endif; ?>

    <div class="nav-actions">
        <a href="nuevo_cliente.php" class="btn btn-accent"><i class="fa-solid fa-user-plus"></i> Añadir Nuevo Cliente</a>
        <a href="buscar_cliente.php" class="btn btn-accent" style="background-color: #3498db;"><i class="fa-solid fa-magnifying-glass"></i> Buscar Cliente</a>
        <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
        <a href="modelos_disponibles.php" class="btn btn-warning"><i class="fa-solid fa-car"></i> Ver Catálogo</a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Teléfono</th>
                    <th>Sexo</th>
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
                        echo "<td>" . htmlspecialchars($fila['sexo']) . "</td>";
                        echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                        echo "<td>
                                <a href='editar_cliente.php?id=" . $fila['id'] . "' class='btn btn-warning' style='padding: 6px 12px; font-size: 0.8rem;' title='Editar'><i class='fa-solid fa-pen-to-square'></i></a>
                                <a href='speliminar.php?id=" . $fila['id'] . "' class='btn btn-danger' style='padding: 6px 12px; font-size: 0.8rem;' title='Eliminar' onclick='return confirm(\"¿Está seguro de eliminar este registro?\")'><i class='fa-solid fa-trash'></i></a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align: center; padding: 40px; color: #64748b;'>No hay clientes registrados en el sistema.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<footer style="margin-top: 40px; text-align: center; color: #94a3b8; font-size: 0.85rem;">
    AutoChile - Sistema de Gestión de Información v1.0
</footer>

</body>
</html>
<?php $conexion->close(); ?>
