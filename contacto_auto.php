<?php
// contacto_auto.php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "bdconcesionario");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener el ID del auto de la URL
$id = isset($_GET['id']) ? $conexion->real_escape_string($_GET['id']) : 0;
$sql = "SELECT marca, modelo FROM modelos_autos WHERE id = $id";
$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    $auto = $resultado->fetch_assoc();
    $detalle_auto = $auto['marca'] . " " . $auto['modelo'];
} else {
    $detalle_auto = "Consulta General";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Disponibilidad - AutoChile</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <h2><i class="fa-solid fa-envelope"></i> Consultar Disponibilidad</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 30px;">
        Estamos interesados en ayudarte a obtener tu <strong><?php echo htmlspecialchars($detalle_auto); ?></strong>.
    </p>

    <form onsubmit="alert('¡Gracias por tu interés! Un asesor se contactará contigo a la brevedad.'); window.location.href='modelos_disponibles.php'; return false;">
        <div class="form-group">
            <label for="auto_interes">Vehículo de interés:</label>
            <input type="text" id="auto_interes" value="<?php echo htmlspecialchars($detalle_auto); ?>" readonly style="background-color: #f1f5f9; cursor: not-allowed;">
        </div>

        <div class="form-group">
            <label for="nombre_consulta">Nombre completo:</label>
            <input type="text" id="nombre_consulta" required placeholder="Ingrese su nombre">
        </div>

        <div class="form-group">
            <label for="email_consulta">Correo electrónico:</label>
            <input type="email" id="email_consulta" required placeholder="ejemplo@correo.com">
        </div>

        <div class="form-group">
            <label for="mensaje">Mensaje o dudas:</label>
            <textarea id="mensaje" rows="4" placeholder="¿Tienes alguna consulta específica sobre este modelo?"></textarea>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-accent" style="flex: 2;"><i class="fa-solid fa-paper-plane"></i> Enviar Consulta</button>
            <a href="modelos_disponibles.php" class="btn btn-danger" style="flex: 1;"><i class="fa-solid fa-xmark"></i> Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>
<?php $conexion->close(); ?>
