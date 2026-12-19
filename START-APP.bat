@echo off
title TG Transfer Tool
cd /d "%~dp0"
python app.py
if errorlevel 1 (
  echo.
  echo [ERROR] App did not start! Run 1-INSTALL.bat first.
  pause
)
