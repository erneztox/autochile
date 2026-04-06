# 🚗 Concesionario AutoChile - Sistema de Gestión

Este es un sistema web completo para la gestión de un concesionario de autos, desarrollado con **PHP 8.2**, **MariaDB** y **Vanilla CSS**. Ofrece una experiencia de usuario fluida y un diseño premium responsivo.

## 🚀 Guía de Instalación Rápida (Arch Linux)

Para poner en marcha el proyecto sin configuraciones complejas de Apache/Nginx, asegúrate de tener instalados `php` y `mariadb`.

### 1. Preparar la Base de Datos
Importa el esquema inicial en tu MariaDB local.

```bash
mariadb -u root < db_setup.sql
```
*(Se creará la base de datos `bdconcesionario` con tablas de clientes y modelos de autos).*

### 2. Habilitar MySQLi en PHP
Asegúrate de que la extensión `mysqli` esté habilitada en `/etc/php/php.ini`. Puedes hacerlo con este comando:

```bash
sudo sed -i 's/;extension=mysqli/extension=mysqli/' /etc/php/php.ini
```

### 3. Iniciar el Servidor
Utiliza el script lanzador incluido:

```bash
chmod +x start_autochile.sh
./start_autochile.sh
```

El sitio estará disponible en: **[http://localhost:8000](http://localhost:8000)**

---

## 📂 Estructura del Proyecto y Código

El sistema está dividido en módulos funcionales para facilitar su mantenimiento:

### 🏠 Interfaz de Usuario
*   `index.php`: Landing page principal con acceso rápido al catálogo y gestión.
*   `modelos_disponibles.php`: Muestra los vehículos disponibles en una cuadrícula de tarjetas modernas y responsivas.
*   `contacto_auto.php`: Formulario de consulta específico para cada vehículo.
*   `estilos.css`: Estilos globales del sistema (Variables CSS, Flexbox, CSS Grid).

### 👥 Gestión de Clientes (Panel Administrativo)
*   `gestion_clientes.php`: Listado completo de clientes registrados con opciones de edición y borrado.
*   `buscar_cliente.php`: Buscador en tiempo real de registros por nombre, apellido o email.
*   `nuevo_cliente.php`: Formulario estilizado para el registro de nuevos usuarios.
*   `editar_cliente.php`: Formulario precargado para actualizar información de clientes existentes.

### ⚙️ Procesamiento Backend (Lógica)
*   `procesar_registro.php`: Recibe los datos del formulario de registro e inserta en la base de datos.
*   `speditar.php`: Procesa las actualizaciones de datos de los clientes mediante sentencias `UPDATE`.
*   `speliminar.php`: Ejecuta la eliminación de registros de clientes (`DELETE`).
*   `db_setup.sql`: Contiene el esquema de tablas e inserción de datos iniciales.

## 🛠️ Tecnologías Utilizadas
*   **Backend:** PHP 8.2 (Mysqli).
*   **Base de Datos:** MariaDB (MySQL compatible).
*   **Frontend:** HTML5, Vanilla CSS (Sin librerías externas para mayor ligereza).
*   **Iconografía:** Font Awesome 6.4 (CDN).
*   **Tipografía:** Inter (Google Fonts).

---
© 2026 Concesionario AutoChile. Desarrollado con pasión por la calidad automotriz.
