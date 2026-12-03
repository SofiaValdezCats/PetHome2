# Script sencillo para clonar PetHome y subirlo a tu propio GitHub

$nombre = Read-Host "Escribe el nombre para tu nuevo repo (ej. pethome-lina)"

# 1. Clonar el proyecto con todo su historial de commits
git clone https://github.com/allanperezro123-beep/pethome-lina.git $nombre
cd $nombre

# 2. Quitar el origin anterior para conectarlo a tu cuenta
git remote remove origin

# 3. Crear tu repo publico en GitHub y subir todo (ya incluye los commits)
gh repo create $nombre --public --source=. --remote=origin --push

# 4. Mostrar los ultimos commits subidos
git log -n 5 --oneline
