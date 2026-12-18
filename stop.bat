@echo off
cd /d "%~dp0"
echo Stopping Apache...
taskkill /IM httpd.exe /F >nul 2>&1
echo Stopping MySQL...
"%~dp0mysql\bin\mysqladmin.exe" --defaults-file="%~dp0mysql\my.ini" shutdown
echo Done.
