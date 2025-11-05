@echo off
set XAMPP_PHP=C:\xampp\php\php.exe
if exist "%XAMPP_PHP%" (
  "%XAMPP_PHP%" "%~dp0run_danhgia.php"
  exit /b %errorlevel%
)
php "%~dp0run_danhgia.php"
if %errorlevel% neq 0 (
  echo PHP not found. Please install PHP CLI or adjust the path in this .bat file.
)
exit /b %errorlevel%
