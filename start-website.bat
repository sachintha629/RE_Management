@echo off
title CeylonNest Real Estate - Laravel Development Server
echo ===============================================================
echo   Starting CeylonNest Real Estate Management Website
echo   URL: http://127.0.0.1:8000
echo   Ensure XAMPP MySQL (Port 3307) is running!
echo ===============================================================
cd /d "%~dp0real-estate-app"
"C:\xampp\php\php.exe" -d extension=gd -d extension=zip artisan serve --host=127.0.0.1 --port=8000
pause
