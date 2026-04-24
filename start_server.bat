@ECHO OFF
REM Casino Site - Quick Start Script for Windows
REM This script helps start the Node.js server and opens the website
REM Run this after: (1) Laragon is started, (2) Database is created

ECHO.
ECHO ========================================
ECHO Casino Site - Quick Start
ECHO ========================================
ECHO.

REM Check if Node.js is installed
node --version >nul 2>&1
if errorlevel 1 (
    echo ERROR: Node.js is not installed or not in PATH
    echo Please install Node.js from https://nodejs.org/
    pause
    exit /b 1
)

ECHO Checking Node.js version...
node --version
ECHO.

REM Navigate to server directory
cd /d "%~dp0server"
if errorlevel 1 (
    echo ERROR: Could not navigate to server directory
    pause
    exit /b 1
)

REM Check if npm packages are installed
if not exist "node_modules" (
    echo Installing npm packages...
    call npm install
    if errorlevel 1 (
        echo ERROR: Failed to install npm packages
        pause
        exit /b 1
    )
)

ECHO.
ECHO ========================================
ECHO Starting Node.js Server
ECHO ========================================
ECHO.
ECHO Server will start on port 2053
ECHO To stop the server, press Ctrl+C
ECHO.
ECHO Keep this window open while testing!
ECHO.

REM Start the server
call npm start
pause
