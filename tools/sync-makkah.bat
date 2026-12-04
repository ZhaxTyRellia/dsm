@echo off
cd /d "%~dp0"
if not exist yt-dlp.exe curl -L -s -o yt-dlp.exe https://github.com/yt-dlp/yt-dlp/releases/latest/download/yt-dlp.exe
if not exist python\python.exe (
    mkdir python 2>nul
    curl -L -s -o python\py.zip https://www.python.org/ftp/python/3.12.8/python-3.12.8-embed-amd64.zip
    tar -xf python\py.zip -C python
    del python\py.zip
)
python\python.exe index.py
