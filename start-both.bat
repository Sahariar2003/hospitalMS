@echo off
REM HMS - Dual Server Startup Script for Windows
REM Starts both Node.js (port 3000) and Laravel (port 8000)

setlocal enabledelayedexpansion

echo.
echo ================================================================================
echo             Hospital Management System - Starting both servers
echo ================================================================================
echo.

REM Check if Node is installed
where node >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] Node.js not found. Please install Node.js first.
    pause
    exit /b 1
)

REM Check if PHP is installed
where php >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] PHP not found. Please install PHP first.
    pause
    exit /b 1
)

echo [1/2] Starting Node.js Express Server (Port 3000)...
start "Node.js - Hospital MS API" cmd /k "npm run dev"
echo [OK] Node.js server started in new window
echo.

timeout /t 2 /nobreak

echo [2/2] Starting Laravel Development Server (Port 8000)...
start "Laravel - Hospital MS Web" cmd /k "php artisan serve --port=8000"
echo [OK] Laravel server started in new window
echo.

echo ================================================================================
echo                         Both servers are running!
echo ================================================================================
echo.
echo [API]  Node.js Express:  http://localhost:3000
echo [WEB]  Laravel:          http://localhost:8000
echo.
echo - Node.js will serve API endpoints and health checks
echo - Laravel will serve the web interface and database queries
echo.
echo Close the terminal windows to stop the servers.
echo.
pause
