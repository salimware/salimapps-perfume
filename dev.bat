@echo off
setlocal

:: Set PHP 8.5.12 Path
set "PHP_DIR=D:\laragon\bin\php\php-8.5.12-nts-Win32-vs17-x64"
set "PHP_BIN=%PHP_DIR%\php.exe"

:: Verify PHP binary exists
if not exist "%PHP_BIN%" (
    echo [ERROR] PHP 8.5 executable not found at:
    echo "%PHP_BIN%"
    echo Silakan periksa path instalasi PHP di Laragon Anda.
    pause
    exit /b 1
)

:: Prepend PHP 8.5 to session PATH
set "PATH=%PHP_DIR%;%PATH%"

cls
echo ====================================================================
echo   SalimApps Perfume Development Server (Laravel 13)
echo ====================================================================
echo   PHP Engine : PHP 8.5.12 (%PHP_BIN%)
echo   App URL    : http://127.0.0.1:8001
echo   Admin URL  : http://127.0.0.1:8001/login
echo ====================================================================
echo   Tekan Ctrl+C untuk menghentikan server.
echo.

:: Run Laravel development server
"%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8001 %*

if %ERRORLEVEL% neq 0 (
    echo.
    echo [INFO] Server stopped.
    pause
)

endlocal

