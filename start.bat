@echo off
rem Starts the website, the live chat and the leaf scanner's model, each in its own window. Close the windows to stop.
cd /d "%~dp0"
if exist C:\xampp\php\php.exe set "PATH=C:\xampp\php;%PATH%"
if not exist vendor (echo Run setup.bat first. & pause & exit /b 1)

start "KrishiSheba website" cmd /k php artisan serve --host=127.0.0.1 --port=8000
start "KrishiSheba live chat" cmd /k php artisan reverb:start --host=127.0.0.1 --port=8080
if exist ai_service\.venv\Scripts\python.exe start "KrishiSheba leaf scanner" /d ai_service cmd /k .venv\Scripts\python -m uvicorn main:app --host 127.0.0.1 --port 8001
ping -n 5 127.0.0.1 >nul
start "" http://127.0.0.1:8000
