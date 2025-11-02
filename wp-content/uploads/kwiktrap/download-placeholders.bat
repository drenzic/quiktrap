@echo off
REM Kwiktrap Placeholder Image Downloader for Windows
REM This script downloads placeholder images for testing

echo ========================================
echo Kwiktrap Placeholder Image Downloader
echo ========================================
echo.
echo This will download placeholder images to test the landing page.
echo Replace these with your actual product images later.
echo.

cd /d "%~dp0"

echo Downloading hero image...
curl -o kwiktrap-hero.jpg "https://placehold.co/1800x1200/667eea/ffffff.jpg?text=Kwiktrap+Hero+Image"
if %errorlevel% equ 0 (
    echo [OK] Hero image downloaded
) else (
    echo [ERROR] Failed to download hero image
)

echo.
echo Downloading front diagram...
curl -o diagram-front.png "https://placehold.co/800x800/764ba2/ffffff.png?text=Front+View+Diagram"
if %errorlevel% equ 0 (
    echo [OK] Front diagram downloaded
) else (
    echo [ERROR] Failed to download front diagram
)

echo.
echo Downloading side diagram...
curl -o diagram-side.png "https://placehold.co/800x800/2563eb/ffffff.png?text=Side+View+Diagram"
if %errorlevel% equ 0 (
    echo [OK] Side diagram downloaded
) else (
    echo [ERROR] Failed to download side diagram
)

echo.
echo ========================================
echo Download complete!
echo ========================================
echo.
echo Next steps:
echo 1. Replace these placeholders with your actual images
echo 2. Keep the same file names
echo 3. Optimize images for web before uploading
echo.
pause

