@echo off
rem Lance le site sur http://127.0.0.1:8000  (MySQL doit être démarré dans XAMPP)
cd /d "%~dp0"
set PARRAINAGE_DEV_LOGIN=1
set PHPEXE=C:\xampp\php\php.exe
if not exist "%PHPEXE%" set PHPEXE=php
echo Site : http://127.0.0.1:8000/connexion/   (Ctrl+C pour arreter)
start "" http://127.0.0.1:8000/connexion/
"%PHPEXE%" -S 127.0.0.1:8000 php/routeur-local.php
pause
