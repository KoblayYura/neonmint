@echo off
cd /d "%~dp0"
echo Starting MySQL...
start "CRM MySQL" /min "%~dp0mysql\bin\mysqld.exe" --defaults-file="%~dp0mysql\my.ini" --console
echo Starting Apache...
start "CRM Apache" /min "%~dp0apache\bin\httpd.exe"
timeout /t 4 /nobreak >nul
start "" http://localhost:8080
echo Site: http://localhost:8080   Admin: http://localhost:8080/wp-admin
