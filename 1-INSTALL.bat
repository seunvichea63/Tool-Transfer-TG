@echo off
title TG Tool - Install
cd /d "%~dp0"
echo ============================================
echo   Installing dependencies (first time only)
echo ============================================
echo.
python --version >nul 2>^&1
if errorlevel 1 (
  echo [ERROR] Python not found! Install Python 3.10+ first:
  echo https://www.python.org/downloads/
  echo ** When installing, check "Add Python to PATH" **
  pause
  exit /b
)
echo Installing... please wait
python -m pip install --upgrade pip
python -m pip install -r api\requirements.txt
echo.
echo ============================================
echo   [OK] Done! Now double-click START-APP.bat
echo ============================================
pause
