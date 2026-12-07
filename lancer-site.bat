@echo off
rem Lance le site sur http://127.0.0.1:8000  (MySQL doit être démarré dans XAMPP)
cd /d "%~dp0"
set PARRAINAGE_DEV_LOGIN=1
set PHPEXE=C:\xamppp\php\php.exe
if not exist "%PHPEXE%" set PHPEXE=php
echo Site : http://127.0.0.1:8000/connexion/
echo NE FERME PAS cette fenetre : le site s'arrete quand elle se ferme. Ctrl+C pour arreter.
start "" /min cmd /c "timeout /t 3 >nul & start http://127.0.0.1:8000/connexion/"
"%PHPEXE%" -S 127.0.0.1:8000 php/routeur-local.php
pause
