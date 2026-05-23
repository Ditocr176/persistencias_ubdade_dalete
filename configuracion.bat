@echo off
setlocal

echo Configurar variables de entorno para PHP
set "PHP_PATH=C:\APPS\xampp\php"
if exist "%PHP_PATH%\php.exe" (
    setx PATH "%PATH%;%PHP_PATH%" >nul
    set "PATH=%PATH%;%PHP_PATH%"
    echo PATH actualizado con %PHP_PATH%
) else (
    echo ERROR: No se encontro PHP en %PHP_PATH%
    echo Verifique que XAMPP este instalado en esa ruta.
)

echo Instalando la extension de Intelephense...
code --install-extension bmewburn.vscode-intelephense-client || echo No se pudo instalar la extension (omitido si code no esta en PATH).

echo Configurar Composer...
if not exist composer-setup.php (
    powershell -NoProfile -Command "Invoke-WebRequest -Uri 'https://getcomposer.org/installer' -OutFile 'composer-setup.php'"
)
if exist composer-setup.php (
    php composer-setup.php --install-dir=. --filename=composer.phar
    if errorlevel 1 (
        echo ERROR: Fallo la instalación de Composer.
        goto :EOF
    )
    del /f /q composer-setup.php
) else (
    echo ERROR: No se pudo descargar composer-setup.php.
    goto :EOF
)

echo Creando carpeta public...
if not exist public mkdir public

echo Creando public\index.php...
>public\index.php (
    echo ^<?php
    echo declare(strict_types=1);
    echo require __DIR__ . '/../vendor/autoload.php';
    echo
    echo Flight::route('/', function() {
    echo     echo 'Hola desde FlightPHP';
    echo });
    echo
    echo Flight::start();
)

echo Iniciando Composer y FlightPHP...
php composer.phar init --no-interaction --name="pruebavisual/project" --description="Proyecto FlightPHP" --author="usuario" --require="flightphp/core" --stability=stable
if errorlevel 1 (
    echo ERROR: composer init fallo.
)

php composer.phar require flightphp/core --no-interaction
if errorlevel 1 (
    echo ERROR: composer require flightphp/core fallo.
)

echo Iniciando el servidor de desarrollo en http://localhost:8000 ...
php -S localhost:8000 -t public

echo Finalizando.
endlocal