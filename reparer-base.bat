@echo off
rem Repare la base : tables manquantes + mots de passe haches (MySQL doit etre demarre)
cd /d "%~dp0"
set PHPEXE=C:\xamppp\php\php.exe
if not exist "%PHPEXE%" set PHPEXE=php
"%PHPEXE%" php\dev\reparer-base.php
pause
