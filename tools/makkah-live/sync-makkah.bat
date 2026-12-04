@echo off
title Makkah Live Python Server
cd /d "%~dp0"

if not exist "yt-dlp.exe" (
    echo Mengunduh yt-dlp.exe...
    curl -L -f -s "https://github.com/yt-dlp/yt-dlp/releases/latest/download/yt-dlp.exe" -o "yt-dlp.exe"
)

python index.py
pause