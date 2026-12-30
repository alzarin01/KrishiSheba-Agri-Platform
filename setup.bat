@echo off
rem Run once after downloading the project. Needs PHP 8.2+, Composer and Node.js; Python 3.10+ is for the leaf scanner's own model.
cd /d "%~dp0"
if exist C:\xampp\php\php.exe set "PATH=C:\xampp\php;%PATH%"

where php >nul 2>nul || (echo PHP was not found. Install XAMPP: https://www.apachefriends.org & goto stop)
where composer >nul 2>nul || (echo Composer was not found: https://getcomposer.org/download & goto stop)
where npm >nul 2>nul || (echo Node.js was not found: https://nodejs.org & goto stop)
for %%e in (zip gd fileinfo pdo_sqlite mbstring curl) do (
    php -r "exit(extension_loaded('%%e') ? 0 : 1);" || (echo PHP extension "%%e" is off. Open php.ini, remove the ; before "extension=%%e", then run setup.bat again. & goto stop)
)

echo [1/5] PHP packages
call composer install --no-interaction || goto failed
if not exist .env (
    copy .env.example .env >nul
    php artisan key:generate --force || goto failed
)
echo [2/5] Database with demo data
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan migrate --force || goto failed
php artisan demo:prepare || goto failed
if not exist public\storage php artisan storage:link
echo [3/5] Frontend
call npm install || goto failed
call npm run build || goto failed
echo [4/5] Leaf scanner model
where python >nul 2>nul || (echo Python was not found, so the CNN is skipped. The rest of the site works. & goto done)
if not exist ai_service\.venv python -m venv ai_service\.venv
ai_service\.venv\Scripts\python -m pip install -q -r ai_service\requirements.txt || echo The CNN packages could not be installed. The rest of the site works.
:done
echo [5/5] Ready. Now run start.bat
goto stop
:failed
echo Setup stopped at the step above.
:stop
if not defined CI pause
if not exist public\build exit /b 1
