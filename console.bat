@echo off
rem Opens a console with php, wp (WP-CLI) and mysql on PATH, inside the WordPress folder
set "PATH=%~dp0php;%~dp0mysql\bin;%PATH%"
cd /d "%~dp0www"
echo php, wp, mysql are available here. Example: wp plugin list
cmd /k
