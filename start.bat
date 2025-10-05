@echo off
echo Starting BrutalBomber...

if exist "C:\xampp\xampp-control.exe" (
    echo Starting XAMPP Control Panel...
    start "" "C:\xampp\xampp-control.exe"
    timeout /t 5 /nobreak >nul
) else (
    echo XAMPP not found! Please install XAMPP first.
    echo Download from: https://www.apachefriends.org/index.html
    pause
    exit /b
)

echo Opening BrutalBomber in your browser...
timeout /t 3 /nobreak >nul
start "" "http://localhost/bomb3r/"

echo.
echo BrutalBomber is now running!
echo Use the XAMPP Control Panel to stop the server when finished.
echo.
pause