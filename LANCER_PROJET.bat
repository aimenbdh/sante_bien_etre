@echo off
setlocal
title Repit Sante - serveur local
cd /d "%~dp0"
set "MYSQL=C:\xampp\mysql\bin\mysql.exe"
set "PHP=C:\xampp\php\php.exe"
set "OPT=-u root --default-character-set=utf8mb4"

if not exist "%MYSQL%" goto noxampp
if not exist "%PHP%" goto noxampp

"%PHP%" -r "exit(PHP_VERSION_ID >= 80100 ? 0 : 1);"
if errorlevel 1 goto oldphp

"%MYSQL%" %OPT% -e "SELECT 1" >nul 2>&1
if errorlevel 1 goto nomysql

"%MYSQL%" %OPT% -e "SELECT 1 FROM repit_sante_final.users LIMIT 1" >nul 2>&1
if errorlevel 1 goto install

echo Base deja presente : vos donnees sont conservees.
"%MYSQL%" %OPT% < "SQL\regroupement_migration.sql"
if errorlevel 1 goto sqlerror
goto run

:install
echo Installation de la base repit_sante_final...
"%MYSQL%" %OPT% < "SQL\repit_sante_final.sql" >nul
if errorlevel 1 goto sqlerror

:run
echo.
echo Site : http://localhost:8001/index.php?action=login
echo Laissez cette fenetre ouverte. Fermez-la pour arreter le site.
echo.
start "" /b cmd /c "timeout /t 2 /nobreak >nul & start http://localhost:8001/index.php?action=login"
"%PHP%" -S localhost:8001 -t .
echo Le serveur s'est arrete.
goto end

:noxampp
echo ERREUR : XAMPP est introuvable dans C:\xampp.
goto end
:oldphp
echo ERREUR : ce projet demande PHP 8.1 ou plus recent. Version actuelle :
"%PHP%" -v
goto end
:nomysql
echo ERREUR : connexion a MySQL impossible. Demarrez MySQL dans XAMPP, puis relancez.
"%MYSQL%" %OPT% -e "SELECT 1"
goto end
:sqlerror
echo ERREUR pendant l'import de la base : voir le message ci-dessus.
:end
pause
