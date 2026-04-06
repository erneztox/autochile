<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concesionario AutoChile - Calidad y Confianza</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .hero {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            border-radius: 16px;
            margin-bottom: 40px;
        }
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            letter-spacing: -0.05em;
        }
        .hero p {
            font-size: 1.25rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 30px;
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        .feature-card {
            padding: 30px;
            background: white;
            border-radius: 12px;
            text-align: center;
            border: 1px solid var(--border-color);
            transition: all 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }
        .feature-card h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="hero">
            <h1>Bienvenido a AutoChile</h1>
            <p>Encuentra el vehículo de tus sueños con la mejor atención y respaldo del mercado.</p>
            <div class="nav-actions">
                <a href="modelos_disponibles.php" class="btn btn-accent" style="padding: 16px 32px; font-size: 1.1rem;">Ver Modelos Disponibles</a>
                <a href="nuevo_cliente.php" class="btn btn-primary" style="padding: 16px 32px; font-size: 1.1rem; border: 1px solid rgba(255,255,255,0.3);">Registrarme como Cliente</a>
            </div>
        </header>

        <section class="features">
            <div class="feature-card">
                <h3>Venta de Vehículos</h3>
                <p>Las mejores marcas con financiamiento a tu medida y entrega inmediata.</p>
            </div>
            <div class="feature-card">
                <h3>Servicio Técnico</h3>
                <p>Mantén tu auto como nuevo con nuestros especialistas certificados.</p>
            </div>
            <div class="feature-card">
                <h3>Gestión de Clientes</h3>
                <p>Acceso exclusivo a nuestro panel para administradores y vendedores.</p>
                <div style="margin-top: 15px;">
                    <a href="gestion_clientes.php" class="btn btn-accent" style="font-size: 0.9rem; padding: 8px 16px;">Acceder al Panel</a>
                </div>
            </div>
        </section>

        <footer style="margin-top: 60px; text-align: center; color: #64748b; font-size: 0.9rem;">
            &copy; 2026 Concesionario AutoChile. Todos los derechos reservados.
        </footer>
    </div>
</body>
</html>
