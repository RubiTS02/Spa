# 🧖‍♀️ Beauty Spa - Guía de Instalación

## 📋 Requisitos Previos

### Para macOS:
```bash
# Instalar Homebrew (si no lo tienes)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Instalar PHP 8.3
brew install php 8.3

# Instalar Composer
brew install composer

# Instalar Node.js
brew install node
```

### Para Ubuntu/Debian:
```bash
# Actualizar repositorios
sudo apt update

# Instalar PHP 8.3 y extensiones necesarias
sudo apt install php8.3 php8.3-cli php8.3-mbstring php8.3-xml php8.3-sqlite3 php8.3-curl php8.3-zip

# Instalar Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Instalar Node.js
curl -fsSL https://deb.nodesource.com/setup_lts.x | sudo -E bash -
sudo apt-get install -y nodejs
```

### Para Windows:
1. Descargar e instalar [XAMPP](https://www.apachefriends.org/) (incluye PHP 8.3)
2. Descargar e instalar [Composer](https://getcomposer.org/download/)
3. Descargar e instalar [Node.js](https://nodejs.org/)

## 🚀 Instalación Automática (Recomendado)

### Opción 1: Script Automático
```bash
# Dar permisos de ejecución al script
chmod +x install.sh

# Ejecutar el instalador
./install.sh
```

### Opción 2: Instalación Manual

#### 1. Clonar/Descargar el proyecto
```bash
# Si tienes Git
git clone [URL_DEL_REPOSITORIO]
cd Beauty-Spa-main

# O descargar y extraer el ZIP
```

#### 2. Instalar dependencias
```bash
# Dependencias de PHP
composer install

# Dependencias de Node.js
npm install
```

#### 3. Configurar el entorno
```bash
# Copiar archivo de configuración
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate
```

#### 4. Configurar base de datos
```bash
# Crear base de datos SQLite
touch database/database.sqlite

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders (datos iniciales)
php artisan db:seed
```

#### 5. Configurar storage
```bash
# Crear enlace simbólico para archivos
php artisan storage:link
```

#### 6. Compilar assets
```bash
# Compilar CSS y JS
npm run build
```

## 🎯 Verificar Instalación

### 1. Iniciar el servidor
```bash
php artisan serve
```

### 2. Acceder a la aplicación
- **URL**: http://127.0.0.1:8000
- **Admin 1**: prueba@gmail.com / #Prueba123
- **Admin 2**: admin@admin.com / admin123

## 📁 Estructura de Archivos Importantes

```
Beauty-Spa-main/
├── database/
│   └── database.sqlite          # Base de datos SQLite
├── storage/
│   └── app/public/product/      # Imágenes y videos subidos
├── public/
│   └── storage -> ../storage/app/public  # Enlace simbólico
├── .env                         # Configuración del entorno
└── install.sh                   # Script de instalación automática
```

## 🔧 Configuración Adicional

### Configurar puerto personalizado
```bash
php artisan serve --port=8080
```

### Modo desarrollo (con recarga automática)
```bash
# Terminal 1: Servidor PHP
php artisan serve

# Terminal 2: Compilación de assets en tiempo real
npm run dev
```

### Configurar base de datos MySQL (opcional)
1. Editar `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beauty_spa
DB_USERNAME=root
DB_PASSWORD=
```

2. Crear base de datos MySQL
3. Ejecutar migraciones: `php artisan migrate:fresh --seed`

## 🐛 Solución de Problemas

### Error: "Vite manifest not found"
```bash
npm run build
```

### Error: "Storage link already exists"
```bash
rm public/storage
php artisan storage:link
```

### Error: "Permission denied"
```bash
# En macOS/Linux
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### Error: "SQLite database not found"
```bash
touch database/database.sqlite
php artisan migrate
```

## 📞 Soporte

Si encuentras problemas durante la instalación:

1. Verifica que tienes PHP 8.3 o superior: `php -v`
2. Verifica que tienes Composer: `composer -V`
3. Verifica que tienes Node.js: `node -v`
4. Revisa los logs de Laravel: `tail -f storage/logs/laravel.log`

## 🎉 ¡Listo!

Tu aplicación Beauty Spa está lista para usar. Puedes:
- Crear secciones y servicios desde el panel de administración
- Subir imágenes y videos
- Gestionar reservaciones
- Personalizar el diseño según tus necesidades 