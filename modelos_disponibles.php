<?php
// modelos_disponibles.php
// Conexión a la base de datos MySQL (se asume que bdconcesionario existe)
$conexion = new mysqli("localhost", "root", "", "bdconcesionario");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Consulta para obtener todos los modelos de autos disponibles
$sql = "SELECT id, marca, modelo, año, precio, color, imagen_url, descripcion, disponible
        FROM modelos_autos
        WHERE disponible = 1
        ORDER BY marca, modelo";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Modelos de Autos Disponibles - AutoChile</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <h2><i class="fa-solid fa-car"></i> Modelos Disponibles</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 40px; font-size: 1.1rem;">
        Explora nuestra selección de vehículos de alta gama y encuentra el ideal para ti.
    </p>

    <div class="nav-actions">
        <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-house"></i> Volver al Inicio</a>
        <a href="gestion_clientes.php" class="btn btn-accent"><i class="fa-solid fa-users-gear"></i> Gestionar Clientes</a>
    </div>

    <div class="modelos-grid">
        <?php
        if ($resultado && $resultado->num_rows > 0) {
            while($auto = $resultado->fetch_assoc()) {
                echo '<div class="tarjeta-auto">';
                // Mostrar imagen si existe, de lo contrario mostrar una imagen por defecto
                if (!empty($auto['imagen_url'])) {
                    echo '<img src="' . htmlspecialchars($auto['imagen_url']) . '" alt="' . htmlspecialchars($auto['marca'] . ' ' . $auto['modelo']) . '">';
                } else {
                    echo '<img src="https://via.placeholder.com/600x400?text=AutoChile+Próximamente" alt="Imagen no disponible">';
                }
                echo '<div class="tarjeta-contenido">';
                echo '<span style="background-color: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">' . htmlspecialchars($auto['marca']) . '</span>';
                echo '<h3 style="margin-top: 8px;">' . htmlspecialchars($auto['marca']) . ' ' . htmlspecialchars($auto['modelo']) . '</h3>';
                echo '<div class="detalle"><i class="fa-solid fa-calendar-days"></i> Año: ' . htmlspecialchars($auto['año']) . '</div>';
                echo '<div class="detalle"><i class="fa-solid fa-palette"></i> Color: ' . htmlspecialchars($auto['color']) . '</div>';
                echo '<div class="precio">$' . number_format($auto['precio'], 0, ',', '.') . '</div>';
                echo '<div class="descripcion">' . htmlspecialchars($auto['descripcion']) . '</div>';
                echo '<a href="contacto_auto.php?id=' . $auto['id'] . '" class="btn btn-accent" style="width: 100%; margin-top: 20px;"><i class="fa-solid fa-circle-info"></i> Consultar Disponibilidad</a>';
                echo '</div></div>';
            }
        } else {
            echo '<div style="grid-column: 1/-1; text-align: center; padding: 60px; color: #64748b; background: white; border-radius: 12px; border: 1px dashed var(--border-color);">
                    <i class="fa-solid fa-car-burst fa-3x" style="margin-bottom: 15px; opacity: 0.5;"></i>
                    <p>No hay modelos de autos registrados en este momento. Vuelve pronto.</p>
                  </div>';
        }
        ?>
    </div>

    <footer style="margin-top: 60px; text-align: center; color: #94a3b8; font-size: 0.85rem; border-top: 1px solid #e2e8f0; padding-top: 20px;">
        AutoChile - Tu confianza es nuestra garantía.
    </footer>
</div>
</body>
</html>
<?php $conexion->close(); ?>
