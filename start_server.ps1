# Casino Site - Quick Start Script for Windows (PowerShell version)
# This script helps start the Node.js server

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Casino Site - Quick Start" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check if Node.js is installed
$nodeCheck = node --version 2>&1
if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: Node.js is not installed or not in PATH" -ForegroundColor Red
    Write-Host "Please install Node.js from https://nodejs.org/" -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit 1
} else {
    Write-Host "Node.js found: $nodeCheck" -ForegroundColor Green
}

Write-Host ""

# Navigate to server directory
$scriptPath = Split-Path -Parent -Path $MyInvocation.MyCommand.Definition
$serverPath = Join-Path $scriptPath "server"

if (-not (Test-Path $serverPath)) {
    Write-Host "ERROR: Could not find server directory" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}

Push-Location $serverPath
Write-Host "Current directory: $(Get-Location)" -ForegroundColor Green

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Starting Node.js Server" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Server will start on port 2053" -ForegroundColor Green
Write-Host "Keep this window open while testing" -ForegroundColor Green
Write-Host "To stop: Press Ctrl+C" -ForegroundColor Yellow
Write-Host ""

# Start the server
npm start

Pop-Location
