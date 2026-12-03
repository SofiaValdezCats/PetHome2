# 🐾 PetHome Lina

> Prototipo web en HTML5/Bootstrap 5 + PHP y MySQL para gestión de usuarios por roles, datos personales y registro de mascotas.

---

## 🏗️ Arquitectura del Sistema

```mermaid
flowchart TD
    UI["🌐 Frontend HTML/Bootstrap (index.html)"] -. "Diseño base de login" .-> Login["🔐 Login PHP (index.php)"]
    Login -->|POST| Validate["🛡️ Validar Credenciales (validar.php)"]
    Login -->|Enlace| Register["📝 Registro de Usuarios (registro.php)"]
    Validate -->|Sesión activa| Personal["👤 Panel & Datos Personales (datos.php)"]
    Personal -->|POST| SaveData["💾 Guardar Datos (guardar_datos.php)"]
    Personal -->|Enlace| Pets["🐶 Mis Mascotas (mascotas.php)"]
    Pets -->|POST| SavePet["💾 Guardar Mascota (guardar_mascota.php)"]
    Personal -->|Cerrar sesión| Logout["🚪 Logout (logout.php)"]
    Pets -->|Cerrar sesión| Logout

    Register --> DBConn["🔌 Conexión MySQLi (conexion.php)"]
    Validate --> DBConn
    SaveData --> DBConn
    Pets --> DBConn
    SavePet --> DBConn
    DBConn --> DB[("🗄️ MySQL: pethome_login")]
```

---

## 📁 Estructura del Proyecto

```text
pethome-lina/
├── index.html              # Maqueta visual del login (Bootstrap 5.3)
├── index.php               # Vista principal de inicio de sesión (PHP)
├── registro.php            # Registro de usuarios con roles y password_hash
├── validar.php             # Verificación de login e inicio de sesión PHP
├── logout.php              # Cierre y destrucción de sesión
├── datos.php               # Panel por rol y formulario de datos personales
├── guardar_datos.php       # Inserción de datos personales en MySQL
├── mascotas.php            # Listado y formulario de registro de mascotas
├── guardar_mascota.php     # Inserción de mascotas asociadas al usuario
├── conexion.php            # Conexión MySQLi (UTF-8mb4) a pethome_login
├── pethome_login.sql       # Esquema SQL inicial (usuarios y datos_personales)
├── .gitignore              # Exclusiones de entorno y temporales
└── README.md               # Documentación técnica y arquitectura
```

---

## ⚡ Guía de Inicio Rápido

### Prerrequisitos
- Servidor local con PHP y MySQL/MariaDB (por ejemplo XAMPP o Laragon).
- Navegador web moderno (para visualizar `index.html` o ejecutar los módulos PHP).

### Instalación y Ejecución Local
```bash
# 1. Clonar el repositorio
git clone https://github.com/allanperezro123-beep/pethome-lina.git
cd pethome-lina

# 2. Importar el esquema inicial en MySQL
mysql -u root -p < pethome_login.sql

# 3. Previsualizar el prototipo HTML estático o levantar servidor PHP
php -S localhost:8000
```

> **Nota sobre la base de datos:** `pethome_login.sql` define actualmente las tablas `usuarios` y `datos_personales`; el módulo `mascotas.php` / `guardar_mascota.php` espera adicionalmente una tabla `mascotas` en `pethome_login`.

---

## 🛡️ Estándares de Ingeniería & Normas ISO

Este repositorio documenta su estructura y evolución siguiendo las directrices de:

- **ISO/IEC 25010 (Calidad de Producto de Software):**
  - **Adecuación Funcional & Usabilidad:** Separación clara de vistas por rol (`propietario`, `veterinario`, `fundacion`, `adoptante`, `administrador`) y diseño responsivo en `index.html` con Bootstrap 5.3.
  - **Mantenibilidad:** Módulos PHP separados por flujo funcional (autenticación, datos personales y mascotas) y conexión centralizada en `conexion.php`.
- **ISO/IEC 27001 (Seguridad de la Información):**
  - Uso de consultas preparadas (`mysqli::prepare`) en autenticación, registro, datos personales y mascotas, junto con `password_hash` / `password_verify` y escape HTML (`htmlspecialchars`).
  - Sin credenciales reales expuestas en el repositorio (`conexion.php` usa configuración local estándar de desarrollo).
- **ISO/IEC/IEEE 26514 (Documentación Técnica):**
  - Estructura jerárquica con diagrama de arquitectura, árbol de directorios, prerrequisitos y comandos reproducibles.
