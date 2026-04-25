@echo off
chcp 65001 > nul
title Kairos Link — Installation

echo.
echo  ╔══════════════════════════════════════════╗
echo  ║      ⚡  KAIROS LINK  —  SETUP           ║
echo  ╚══════════════════════════════════════════╝
echo.

:: ── Check PHP ────────────────────────────────────────────────────────────────
where php > nul 2>&1
if %errorlevel% neq 0 (
    echo  [ERREUR] PHP est introuvable.
    echo.
    echo  Installez PHP 8.1+ et ajoutez-le au PATH Windows.
    echo  Telechargez : https://windows.php.net/download
    echo  Choisissez : PHP 8.1 VS16 x64 Thread Safe (.zip)
    echo.
    pause & exit /b 1
)

for /f "tokens=2 delims= " %%v in ('php -r "echo PHP_VERSION;"') do set PHP_VER=%%v
echo  [OK] PHP trouve : %PHP_VER%

:: ── Check Composer ────────────────────────────────────────────────────────────
where composer > nul 2>&1
if %errorlevel% neq 0 (
    echo  [ERREUR] Composer est introuvable.
    echo  Installez Composer : https://getcomposer.org/Composer-Setup.exe
    echo.
    pause & exit /b 1
)
echo  [OK] Composer trouve
echo.

:: ── Step 1: Dependencies ─────────────────────────────────────────────────────
echo  [1/5] Installation des dependances Composer...
echo  (Cela peut prendre 1-2 minutes)
echo.
composer install --no-interaction --prefer-dist --optimize-autoloader
if %errorlevel% neq 0 (
    echo  [ERREUR] Echec de composer install.
    pause & exit /b 1
)

:: ── Step 2: .env ──────────────────────────────────────────────────────────────
echo.
echo  [2/5] Configuration de l'environnement...
if not exist ".env" (
    copy .env.example .env > nul
    echo  [OK] Fichier .env cree
) else (
    echo  [OK] Fichier .env existant conserve
)

:: ── Step 3: APP_KEY ───────────────────────────────────────────────────────────
echo.
echo  [3/5] Generation de la cle d'application...
php artisan key:generate --ansi
if %errorlevel% neq 0 ( echo  [ERREUR] key:generate echoue. & pause & exit /b 1 )

:: ── Step 4: Database ──────────────────────────────────────────────────────────
echo.
echo  [4/5] Creation de la base de donnees SQLite...
if not exist "database\kairos_link.sqlite" (
    type nul > database\kairos_link.sqlite
    echo  [OK] Fichier SQLite cree
)
php artisan migrate:fresh --force --ansi
if %errorlevel% neq 0 ( echo  [ERREUR] Migration echouee. & pause & exit /b 1 )

:: ── Step 5: Seed ──────────────────────────────────────────────────────────────
echo.
echo  [5/5] Chargement des donnees de demonstration...
php artisan db:seed --force --ansi
if %errorlevel% neq 0 ( echo  [ERREUR] Seeding echoue. & pause & exit /b 1 )

:: ── Done ──────────────────────────────────────────────────────────────────────
echo.
echo  ╔══════════════════════════════════════════════════════╗
echo  ║          ✅  INSTALLATION TERMINEE !                 ║
echo  ╠══════════════════════════════════════════════════════╣
echo  ║  Lancez maintenant :  php artisan serve              ║
echo  ║  Puis ouvrez :        http://localhost:8000          ║
echo  ╠══════════════════════════════════════════════════════╣
echo  ║  Admin    : admin@kairos.com       / password        ║
echo  ║  Etudiant : amina@etudiant.com     / password        ║
echo  ╚══════════════════════════════════════════════════════╝
echo.

set /p START="Lancer le serveur maintenant ? (O/N) : "
if /i "%START%"=="O" (
    echo  Serveur demarre sur http://localhost:8000 ...
    php artisan serve
)
pause
