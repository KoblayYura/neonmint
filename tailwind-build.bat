@echo off
rem One-off minified Tailwind CSS build for the theme
cd /d "%~dp0www"
"%~dp0tools\tailwindcss.exe" -i wp-content\themes\crm\assets\css\input.css -o wp-content\themes\crm\assets\css\tailwind.css --minify
