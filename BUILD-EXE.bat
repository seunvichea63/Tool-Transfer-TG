@echo off
title TG Tool - Build EXE
cd /d "%~dp0"
echo Building TG-Tool.exe ... please wait (5-10 min)
python -m pip install pyinstaller
python -m PyInstaller --noconfirm --onedir --console --name "TG-Tool" ^
  --icon="assets\app.ico" ^
  --add-data "api;api" ^
  --add-data "assets;assets" ^
  --add-data "index.php;." ^
  --collect-all fastapi ^
  --collect-all uvicorn ^
  --collect-all telethon ^
  --collect-all webview ^
  app.py
echo.
echo ============================================
echo   [OK] Build done! Find TG-Tool.exe in "dist" folder
echo   ** Copy folder api\sessions next to the .exe **
echo ============================================
pause