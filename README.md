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
├── scripts/
│   ├── clonar_y_crear_repo.ps1      # Script Windows para clonar y crear nuevo repo con historial
│   └── clonar_y_crear_repo.sh       # Script macOS/Linux equivalente
├── clonar_a_nuevo_repo.bat          # Lanzador doble clic en Windows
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
├── estilo.css                       # Estilos generales PetHome
├── tablas.css                       # Estilos de tablas y botones CRUD
├── .gitignore                       # Exclusiones de entorno y temporales
└── README.md                        # Documentación técnica y arquitectura
```

---

## ⚡ Guía de Inicio Rápido (XAMPP / Local)

### Prerrequisitos
- **XAMPP** (Apache + PHP + MySQL/MariaDB).
- **Git** y **GitHub CLI (`gh`)** si deseas duplicar el repositorio con el script automático.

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

---

## 🧬 Clonar y Crear Tu Propio Repositorio (con los mismos commits)

Para crear una copia nueva del proyecto en tu propia cuenta de GitHub conservando exactamente el mismo historial de commits:

### Opción A — Windows (doble clic o PowerShell)
Ejecuta [clonar_a_nuevo_repo.bat](clonar_a_nuevo_repo.bat) o en PowerShell:
```powershell
.\scripts\clonar_y_crear_repo.ps1 -NewRepoName "mi-pethome" -Visibility public
```

### Opción B — Linux / macOS (Git Bash)
```bash
bash scripts/clonar_y_crear_repo.sh https://github.com/allanperezro123-beep/pethome-lina.git mi-pethome public
```

*(El script clona el repositorio completo, crea tu nuevo repositorio mediante `gh repo create`, reconfigura `origin` y hace `git push --all` + `--tags` para conservar todos los commits).*

---

## 🛡️ Estándares de Ingeniería & Normas ISO

- **ISO/IEC 25010 (Calidad de Producto de Software):**
  - **Adecuación Funcional & Usabilidad:** CRUD completo de mascotas y vacunas, reporte imprimible y dashboard reactivo con `fetch()`.
  - **Mantenibilidad:** Reutilización centralizada de sesión en `sesion.php` y endpoints REST separados en `api/mascotas.php`.
- **ISO/IEC 27001 (Seguridad de la Información):**
  - Consultas preparadas (`mysqli::prepare`) en todas las operaciones SQL, validación de propiedad (`id_usuario`) por sesión activa, `password_hash`/`password_verify` y escape XSS (`htmlspecialchars`).
  - Credenciales de entorno local/LAN aisladas fuera del historial público de GitHub.
- **ISO/IEC/IEEE 26514 (Documentación Técnica):**
  - Diagrama de arquitectura Mermaid, árbol de directorios, guía reproducible de despliegue y automatización de clonación.
