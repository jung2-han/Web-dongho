@echo off
REM Try to use XAMPP php.exe first, otherwise fallback to php on PATH
set XAMPP_PHP=C:\xampp\php\php.exe
if exist "%XAMPP_PHP%" (
  "%XAMPP_PHP%" "%~dp0run_timkiem.php"
  exit /b %errorlevel%
)

REM Fallback to php in PATH
php "%~dp0run_timkiem.php"
if %errorlevel% neq 0 (
  echo PHP not found. Please install PHP CLI or adjust the path in this .bat file.
)
exit /b %errorlevel%
