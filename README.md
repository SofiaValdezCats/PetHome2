# 🐾 PetHome Lina

> Aplicación web estudiantil en HTML5/Bootstrap 5 + PHP y MySQL/MariaDB para gestión de usuarios por roles, datos personales, mascotas, carnet de vacunas y API REST básica.

---

## 🏗️ Arquitectura del Sistema

```mermaid
flowchart TD
    Login["🔐 Login Bootstrap + PHP (index.php)"] -->|POST| Validate["🛡️ Validar Credenciales (validar.php)"]
    Login -->|Enlace| Register["📝 Registro de Usuarios (registro.php)"]
    Validate -->|Sesión activa| Dash["🏠 Dashboard en vivo (dashboard.php)"]

    Dash -->|fetch JSON GET/POST/DELETE| Api["🔌 API REST (api/mascotas.php)"]
    Dash --> Pets["🐶 CRUD Mascotas (mascotas.php)"]
    Dash --> Datos["👤 Datos Personales (datos.php)"]
    Dash --> Report["📊 Reporte Vacunas (reporte.php)"]

    Pets --> SavePet["💾 guardar_mascota.php"]
    Pets --> EditPet["✏️ editar.php"]
    Pets --> DelPet["🗑️ eliminar.php"]
    Pets --> Vac["💉 vacunas.php"]

    Register --> SessionGuard["🔑 sesion.php + conexion.php"]
    Validate --> SessionGuard
    Api --> SessionGuard
    Vac --> SessionGuard
    Report --> SessionGuard
    SessionGuard --> DB[("🗄️ MySQL / MariaDB: pethome_login")]
```

---

## 📁 Estructura del Proyecto

```text
pethome-lina/
├── api/
│   └── mascotas.php                 # API REST JSON (GET, POST, PUT, DELETE)
├── index.html                       # Maqueta HTML5/Bootstrap 5 del login
├── index.php                        # Login principal con diseño PetHome conectado a PHP
├── registro.php                     # Registro de usuarios con roles y password_hash
├── validar.php                      # Inicio de sesión y redirección al dashboard
├── logout.php                       # Cierre de sesión
├── sesion.php                       # Guardián de sesión y resolución de id_usuario
├── dashboard.php                    # Panel principal con mascotas en vivo (fetch) y vacunas
├── mascotas.php                     # Listado CRUD de mascotas
├── guardar_mascota.php              # Inserción de mascotas
├── editar.php                       # Edición de mascota
├── eliminar.php                     # Eliminación de mascota
├── vacunas.php                      # CRUD de vacunas por mascota
├── reporte.php                      # Reporte imprimible de vacunas
├── datos.php                        # Panel por rol y formulario de datos personales
├── guardar_datos.php                # Inserción de datos personales
├── conexion.php                     # Conexión MySQLi UTF-8mb4 a pethome_login
├── pethome_login.sql                # Esquema completo (usuarios, datos_personales, mascotas, vacunas)
├── "PetHome Logo.jpeg"              # Logo principal mostrado en el login
├── estilo.css                       # Estilos generales PetHome
├── tablas.css                       # Estilos de tablas y botones CRUD
├── .gitignore                       # Exclusiones de entorno y temporales
└── README.md                        # Documentación técnica y arquitectura
```

---

## ⚡ Guía de Inicio Rápido (XAMPP / Local)

### Prerrequisitos
- **XAMPP** (Apache + PHP + MySQL/MariaDB).

### Instalación y Ejecución
```bash
# 1. Clonar el repositorio dentro de htdocs (por ejemplo C:\xampp\htdocs\pethome-lina)
git clone https://github.com/allanperezro123-beep/pethome-lina.git
cd pethome-lina

# 2. Importar el esquema en MySQL / phpMyAdmin
mysql -u root -p < pethome_login.sql

# 3. Abrir en el navegador
# http://localhost/pethome-lina/
```
