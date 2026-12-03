@echo off
echo === Clonar PetHome y crear tu propio repositorio ===
echo.
set /p NUEVO_REPO=Escribe el nombre para tu nuevo repo (ej. pethome-lina): 

echo.
echo 1. Clonando el proyecto con todos los commits...
git clone https://github.com/allanperezro123-beep/pethome-lina.git "%NUEVO_REPO%"
cd "%NUEVO_REPO%"

echo.
echo 2. Quitando la conexion al repo anterior...
git remote remove origin

echo.
echo 3. Creando tu repo publico en GitHub y subiendo todos los commits...
gh auth status >nul 2>&1 || gh auth login
gh repo create "%NUEVO_REPO%" --public --source=. --remote=origin --push

echo.
echo Listo! Estos son los commits en tu nuevo repositorio:
git log -n 5 --oneline
echo.
pause
