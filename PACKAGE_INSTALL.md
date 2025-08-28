# 📦 Guía de Empaquetado - Beauty Spa

## 🎯 Para Exportar el Proyecto

### 1. Preparar el proyecto para distribución

```bash
# Limpiar archivos innecesarios
rm -rf node_modules/
rm -rf vendor/
rm -rf storage/app/public/product/*
rm -rf storage/logs/*
rm -rf storage/framework/cache/*
rm -rf storage/framework/sessions/*
rm -rf storage/framework/views/*
rm -rf bootstrap/cache/*

# Mantener solo archivos esenciales
find . -name ".DS_Store" -delete
find . -name "Thumbs.db" -delete
```

### 2. Crear archivo ZIP para distribución

```bash
# En macOS/Linux
zip -r Beauty-Spa-Project.zip . -x "node_modules/*" "vendor/*" "storage/app/public/product/*" "storage/logs/*" "storage/framework/cache/*" "storage/framework/sessions/*" "storage/framework/views/*" "bootstrap/cache/*" ".git/*" ".DS_Store" "Thumbs.db"

# O usar tar
tar --exclude='node_modules' --exclude='vendor' --exclude='storage/app/public/product' --exclude='storage/logs' --exclude='storage/framework/cache' --exclude='storage/framework/sessions' --exclude='storage/framework/views' --exclude='bootstrap/cache' --exclude='.git' -czf Beauty-Spa-Project.tar.gz .
```

## 📋 Archivos Incluidos en el Paquete

### ✅ Archivos ESENCIALES (incluir):
- `app/` - Código de la aplicación
- `config/` - Configuraciones
- `database/migrations/` - Migraciones de BD
- `database/seeders/` - Datos iniciales
- `resources/` - Vistas y assets
- `routes/` - Rutas de la aplicación
- `storage/app/public/` - Directorio para archivos (vacío)
- `public/` - Archivos públicos
- `composer.json` - Dependencias PHP
- `package.json` - Dependencias Node.js
- `vite.config.js` - Configuración de Vite
- `tailwind.config.js` - Configuración de Tailwind
- `artisan` - Comandos de Laravel
- `install.sh` - Script de instalación automática
- `README_INSTALL.md` - Guía de instalación
- `.env.example` - Configuración de ejemplo

### ❌ Archivos EXCLUIDOS (no incluir):
- `node_modules/` - Dependencias Node.js (se instalan)
- `vendor/` - Dependencias PHP (se instalan)
- `storage/app/public/product/*` - Archivos subidos por usuarios
- `storage/logs/*` - Logs de la aplicación
- `storage/framework/cache/*` - Cache de Laravel
- `storage/framework/sessions/*` - Sesiones
- `storage/framework/views/*` - Vistas compiladas
- `bootstrap/cache/*` - Cache de bootstrap
- `.git/` - Control de versiones
- `.env` - Configuración local
- `database/database.sqlite` - Base de datos local

## 🚀 Instrucciones para el Destinatario

### Opción 1: Instalación Automática
```bash
# 1. Extraer el archivo
unzip Beauty-Spa-Project.zip
cd Beauty-Spa-Project

# 2. Ejecutar instalador automático
chmod +x install.sh
./install.sh

# 3. Iniciar servidor
php artisan serve
```

### Opción 2: Instalación Manual
```bash
# 1. Extraer el archivo
unzip Beauty-Spa-Project.zip
cd Beauty-Spa-Project

# 2. Seguir README_INSTALL.md
# Ver archivo README_INSTALL.md para instrucciones detalladas
```

## 🔧 Configuración Post-Instalación

### Verificar instalación:
```bash
# Verificar que todo funciona
php artisan serve
# Abrir http://127.0.0.1:8000

# Verificar usuarios admin
# - prueba@gmail.com / #Prueba123
# - admin@admin.com / admin123
```

### Crear contenido inicial:
1. Iniciar sesión como admin
2. Ir a Panel de Administración
3. Crear secciones de servicios
4. Añadir servicios con imágenes/videos
5. Crear testimonios

## 📊 Tamaño del Paquete

El paquete final debería tener aproximadamente:
- **Sin node_modules/vendor**: ~5-10 MB
- **Con dependencias**: ~200-300 MB

## 🎯 Checklist de Empaquetado

- [ ] Limpiar archivos temporales
- [ ] Incluir `install.sh` con permisos de ejecución
- [ ] Incluir `README_INSTALL.md`
- [ ] Incluir `.env.example`
- [ ] Excluir `node_modules/` y `vendor/`
- [ ] Excluir archivos de usuario (`storage/app/public/product/*`)
- [ ] Excluir logs y cache
- [ ] Probar instalación en entorno limpio
- [ ] Verificar que el script `install.sh` funciona
- [ ] Documentar credenciales de acceso

## 🔄 Actualizaciones

Para actualizar el proyecto en otra computadora:

1. Hacer backup de la base de datos:
```bash
cp database/database.sqlite database/database_backup.sqlite
```

2. Hacer backup de archivos subidos:
```bash
cp -r storage/app/public/product/ storage/app/public/product_backup/
```

3. Reemplazar archivos del proyecto

4. Ejecutar migraciones:
```bash
php artisan migrate
```

5. Restaurar archivos si es necesario 