@echo off
cd /d "%~dp0"
if not exist yt-dlp.exe curl -L -s -o yt-dlp.exe https://github.com/yt-dlp/yt-dlp/releases/latest/download/yt-dlp.exe
python index.py
