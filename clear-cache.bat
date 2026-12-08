@echo off
title SalimApps - Clear Cache
cd /d "D:\site\aplikasi\salimapps-perfume"

set PHP="D:\laragon\bin\php\php-8.4.23-Win32-vs17-x64\php.exe"
set ARTISAN=artisan

echo ============================================
echo  SalimApps Perfume - Clear All Caches
echo ============================================
echo.

echo [1/5] Clearing config cache...
%PHP% %ARTISAN% config:clear
if errorlevel 1 goto :error

echo [2/5] Clearing view cache...
%PHP% %ARTISAN% view:clear
if errorlevel 1 goto :error

echo [3/5] Clearing route cache...
%PHP% %ARTISAN% route:clear
if errorlevel 1 goto :error

echo [4/5] Clearing cache (key-value)...
%PHP% %ARTISAN% cache:clear
if errorlevel 1 goto :error

echo [5/5] Clearing language cache (if any)...
%PHP% %ARTISAN% lang:clear >nul 2>&1 || echo       (lang:clear tidak tersedia - normal, lang file tidak di-cache)
echo.

echo ============================================
echo  Semua cache berhasil di-clear!
echo ============================================
echo.
echo Anda juga bisa rebuild cache untuk dev-mode:
echo   D:\laragon\bin\php\php-8.4.23-Win32-vs17-x64\php.exe artisan optimize
echo.
pause
exit /b 0

:error
echo.
echo [ERROR] Terjadi kesalahan saat clear cache.
echo.
pause
exit /b 1
