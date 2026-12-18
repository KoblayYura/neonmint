@echo off
rem Dev mode: Tailwind rebuilds CSS on every theme template change
cd /d "%~dp0www"
"%~dp0tools\tailwindcss.exe" -i wp-content\themes\crm\assets\css\input.css -o wp-content\themes\crm\assets\css\tailwind.css --watch
