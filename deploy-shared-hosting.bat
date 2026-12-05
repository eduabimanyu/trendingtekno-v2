@echo off
REM Deploy script for shared hosting (Windows)
REM Run this on the server after uploading files

set PROJECT_DIR=%~dp0
echo Deploying from: %PROJECT_DIR%

REM 1. Install composer dependencies (no dev, optimized)
echo Installing Composer dependencies...
composer install --no-dev --optimize-autoloader --no-interaction
if errorlevel 1 (
    echo Composer install failed!
    exit /b 1
)

REM 2. Setup .env if not exists
if not exist "%PROJECT_DIR%\.env" (
    echo Creating .env from .env.example...
    copy "%PROJECT_DIR%\.env.example" "%PROJECT_DIR%\.env"
    echo IMPORTANT: Edit .env with your database credentials and APP_URL!
    echo Then run this script again.
    exit /b 1
)

REM 3. Generate APP_KEY if not set
findstr /R /B /C:"APP_KEY=base64:" "%PROJECT_DIR%\.env" >nul
if errorlevel 1 (
    echo Generating APP_KEY...
    php "%PROJECT_DIR%\kit" key:generate
)

REM 4. Run migrations
echo Running database migrations...
php "%PROJECT_DIR%\kit" db:migrate
if errorlevel 1 (
    echo Migration failed!
    exit /b 1
)

REM 5. Run seeders (optional - comment out if not needed)
echo Running database seeders...
php "%PROJECT_DIR%\kit" db:seed
if errorlevel 1 (
    echo Seeder failed!
    exit /b 1
)

REM 6. Set permissions (limited on Windows, but try)
echo Setting permissions...
icacls "%PROJECT_DIR%\storage" /grant "Everyone:(OI)(CI)F" /T >nul 2>&1
icacls "%PROJECT_DIR%\bootstrap\cache" /grant "Everyone:(OI)(CI)F" /T >nul 2>&1

REM 7. Clear and cache config
echo Clearing caches...
php "%PROJECT_DIR%\kit" cache:clear 2>nul

REM 8. Verify public/ structure
echo Verifying public/ structure...
if not exist "%PROJECT_DIR%\public\index.php" (
    echo ERROR: public/index.php missing!
    exit /b 1
)
if not exist "%PROJECT_DIR%\public\.htaccess" (
    echo ERROR: public/.htaccess missing!
    exit /b 1
)

REM 9. Ensure assets are in public/assets
if not exist "%PROJECT_DIR%\public\assets" (
    echo Creating public/assets and copying assets...
    mkdir "%PROJECT_DIR%\public\assets" 2>nul
    xcopy "%PROJECT_DIR%\assets\css" "%PROJECT_DIR%\public\assets\css" /E /I /Y >nul 2>&1
    xcopy "%PROJECT_DIR%\assets\js" "%PROJECT_DIR%\public\assets\js" /E /I /Y >nul 2>&1
    xcopy "%PROJECT_DIR%\assets\images" "%PROJECT_DIR%\public\assets\images" /E /I /Y >nul 2>&1
)

echo.
echo ===========================================
echo Deploy completed successfully!
echo ===========================================
echo.
echo Next steps:
echo 1. Point your domain's document root to: %PROJECT_DIR%public
echo 2. Ensure PHP version is 8.2+
echo 3. Verify .env has correct DB credentials and APP_URL
echo 4. Test your site!
