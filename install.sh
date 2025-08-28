#!/bin/bash

echo "🚀 Instalador automático para Beauty Spa"
echo "========================================"

# Verificar si PHP está instalado
if ! command -v php &> /dev/null; then
    echo "❌ PHP no está instalado. Por favor instala PHP 8.3 o superior."
    echo "   En macOS: brew install php"
    echo "   En Ubuntu: sudo apt install php8.3 php8.3-cli php8.3-mbstring php8.3-xml php8.3-sqlite3"
    exit 1
fi

# Verificar versión de PHP
PHP_VERSION=$(php -r "echo PHP_VERSION;")
echo "✅ PHP $PHP_VERSION detectado"

# Verificar si Composer está instalado
if ! command -v composer &> /dev/null; then
    echo "❌ Composer no está instalado. Por favor instala Composer."
    echo "   Visita: https://getcomposer.org/download/"
    exit 1
fi

echo "✅ Composer detectado"

# Verificar si Node.js está instalado
if ! command -v node &> /dev/null; then
    echo "❌ Node.js no está instalado. Por favor instala Node.js."
    echo "   En macOS: brew install node"
    echo "   En Ubuntu: sudo apt install nodejs npm"
    exit 1
fi

echo "✅ Node.js detectado"

# Instalar dependencias de PHP
echo "📦 Instalando dependencias de PHP..."
composer install --no-dev --optimize-autoloader

# Instalar dependencias de Node.js
echo "📦 Instalando dependencias de Node.js..."
npm install

# Crear archivo .env si no existe
if [ ! -f .env ]; then
    echo "⚙️  Creando archivo .env..."
    cp .env.example .env
fi

# Generar clave de aplicación
echo "🔑 Generando clave de aplicación..."
php artisan key:generate

# Crear base de datos SQLite
echo "🗄️  Creando base de datos SQLite..."
touch database/database.sqlite

# Ejecutar migraciones
echo "🔄 Ejecutando migraciones..."
php artisan migrate --force

# Ejecutar seeders
echo "🌱 Ejecutando seeders..."
php artisan db:seed --force

# Crear enlace simbólico para storage
echo "🔗 Creando enlace simbólico para storage..."
php artisan storage:link

# Compilar assets
echo "🎨 Compilando assets..."
npm run build

echo ""
echo "✅ ¡Instalación completada!"
echo ""
echo "📋 Información de acceso:"
echo "   🌐 URL: http://127.0.0.1:8000"
echo "   👤 Admin 1: prueba@gmail.com / #Prueba123"
echo "   👤 Admin 2: admin@admin.com / admin123"
echo ""
echo "🚀 Para iniciar el servidor:"
echo "   php artisan serve"
echo ""
echo "📁 Estructura de archivos:"
echo "   📸 Imágenes: storage/app/public/product/"
echo "   🎥 Videos: storage/app/public/product/"
echo "   🗄️  Base de datos: database/database.sqlite" 