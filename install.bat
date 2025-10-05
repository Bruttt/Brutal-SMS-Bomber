@echo off
echo Installing BrutalBomber...

if exist "C:\xampp\htdocs" (
    echo XAMPP detected!
) else (
    echo XAMPP not found! Please install XAMPP first.
    echo Download from: https://www.apachefriends.org/index.html
    pause
    exit /b
)

if not exist "C:\xampp\htdocs\bomb3r" (
    mkdir "C:\xampp\htdocs\bomb3r"
    echo Created bomb3r directory
)

echo Copying files to C:\xampp\htdocs\bomb3r...
xcopy "*.php" "C:\xampp\htdocs\bomb3r\" /Y
xcopy "*.json" "C:\xampp\htdocs\bomb3r\" /Y
xcopy "*.txt" "C:\xampp\htdocs\bomb3r\" /Y

echo Installation complete!
echo.
echo To run BrutalBomber:
echo 1. Start XAMPP Control Panel
echo 2. Start Apache service
echo 3. Open your browser and go to: http://localhost/bomb3r/
echo.
pause