# Elitmaster Academy

Sistema de gestión y academia virtual con paquetes de cursos, módulos de socios VIP y funcionalidades avanzadas.

## Requisitos Previos

Asegúrate de que el servidor cumpla con los siguientes requisitos:

- **PHP**: >= 8.3.29 (Recomendado 8.3.x o superior)
- **Base de datos**: MySQL / MariaDB (o la base de datos que estés usando)
- **Composer** (Gestor de dependencias de PHP)
- Servidor Web (Nginx o Apache)

## Instrucciones de Despliegue en Producción

Sigue estos pasos para instalar y desplegar el proyecto desde cero en tu servidor de producción:

### 1. Clonar el repositorio
Descarga el código del repositorio en el directorio público de tu servidor web (ej. `/var/www/elitmasteracademy`).
```bash
git clone https://github.com/TU_USUARIO/TU_REPOSITORIO.git .
```

### 2. Instalar las dependencias de PHP (Composer)
Ejecuta Composer para instalar los paquetes de Laravel. El flag `--no-dev` asegura que no se instalen herramientas de desarrollo en producción.
```bash
composer install --optimize-autoloader --no-dev
```

### 3. Actulizar los Recursos del Frontend (Opcional en el servidor)
Dado que compilas los archivos estáticos en tu entorno local (ejecutando `npm run build`) y los subes a GitHub dentro de la carpeta `public/build`, **no es necesario** tener Node.js ni instalar NPM en el servidor de producción. ¡Tus archivos ya están listos al hacer el git clone / pull!

### 4. Configurar el Entorno (.env)
Copia el archivo de ejemplo para crear tu archivo de configuración de entorno.
```bash
cp .env.example .env
```
Abre el archivo `.env` resultante y configura los siguientes parámetros clave:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://tudominio.com` (Importante para que las rutas generadas sean correctas)
- Credenciales de **Base de Datos** (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
- Credenciales de **Bunny Stream** (`BUNNY_STREAM_LIBRARY_ID`, `BUNNY_STREAM_API_KEY`, etc.)
- Cualquier otra credencial de terceros (pasarelas de pago, correos electrónicos).

### 5. Generar la Clave de la Aplicación
Genera una nueva llave de encriptación que Laravel usará para las sesiones y datos encriptados.
```bash
php artisan key:generate
```

### 6. Ejecutar Migraciones de Base de Datos
Ejecuta las migraciones para crear las tablas en tu base de datos.
*(Nota: Si es la primera vez instalando y requieres datos base, puedes ejecutar `php artisan migrate --seed` si cuentas con seeders configurados).*
```bash
php artisan migrate --force
```

### 7. Vincular la Carpeta de Almacenamiento (Storage)
Crea un enlace simbólico para que los archivos subidos (imágenes, etc.) sean accesibles públicamente desde la web.
```bash
php artisan storage:link
```

### 8. Establecer Permisos Correctos (Servidores Linux)
Asegúrate de que el servidor web (por ejemplo, `www-data` para Apache/Nginx en Ubuntu) tenga permisos de escritura en estas carpetas cruciales:
```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### 9. Optimizar y Cachear la Configuración
Para que Laravel corra lo más rápido posible en producción, crea cachés de todos los componentes clave. Ejecuta estos comandos en orden:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```
*(Importante: Si en el futuro modificas tu archivo `.env`, deberás ejecutar `php artisan config:clear` para que tome los cambios).*

### 10. Configurar las Colas (Si aplica)
Si tu aplicación utiliza trabajos en segundo plano (envío de correos asíncronos, procesamiento de videos, etc.), deberás configurar Supervisor para mantener a los "workers" ejecutándose en segundo plano. El comando que el servidor debe ejecutar de fondo es:
```bash
php artisan queue:work --tries=3
```

---

¡Listo! Con estos pasos completados, la aplicación debería estar funcionando y lista para su uso en producción.

---

## 🔄 Guía de Actualización Segura (Sin Romper la Instalación)

Esta guía te ayudará a actualizar tu instalación de producción de forma segura cuando subas nuevos cambios desde Git.

### ⚠️ Antes de Actualizar

**SIEMPRE haz un backup antes de actualizar:**

```bash
# 1. Backup de la base de datos
mysqldump -u usuario -p nombre_base_datos > backup_$(date +%Y%m%d_%H%M%S).sql

# 2. Backup de archivos subidos (si usas almacenamiento local)
tar -czf storage_backup_$(date +%Y%m%d_%H%M%S).tar.gz storage/app/public

# 3. Backup del archivo .env
cp .env .env.backup_$(date +%Y%m%d_%H%M%S)
```

### 📋 Proceso de Actualización Estándar

Sigue estos pasos **EN ORDEN** para actualizar tu instalación:

```bash
# 1. Activar modo de mantenimiento (muestra página de mantenimiento a usuarios)
php artisan down

# 2. Descargar los últimos cambios desde Git
git pull origin main  # o tu rama principal

# 3. Instalar dependencias PHP actualizadas
composer install --no-dev --optimize-autoloader

# 4. Ejecutar nuevas migraciones de base de datos
php artisan migrate --force

# 5. Limpiar TODOS los cachés (importante después de cambios)
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan event:clear

# 6. Recrear cachés optimizados para producción
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 7. Desactivar modo de mantenimiento
php artisan up
```

### 🚨 Comandos Críticos - ¡NUNCA hagas esto en producción!

```bash
# ❌ NUNCA uses esto en producción:
composer update        # Actualiza paquetes a nuevas versiones (puede romper cosas)
php artisan migrate:fresh  # Borra TODA la base de datos
php artisan migrate:refresh  # Borra y recrea todas las tablas
php artisan db:seed    # Solo si sabes lo que haces
```

### 📝 Script de Actualización Automatizado

Puedes crear un script `update.sh` en la raíz de tu proyecto para automatizar el proceso:

```bash
#!/bin/bash

echo "🔄 Iniciando actualización de Elitmaster Academy..."
echo "=================================================="

# Colores para mejor visualización
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Función para mostrar mensajes
log_step() {
    echo -e "${GREEN}✓${NC} $1"
}

log_warning() {
    echo -e "${YELLOW}⚠${NC} $1"
}

log_error() {
    echo -e "${RED}✗${NC} $1"
}

# Verificar si estamos en la raíz del proyecto
if [ ! -f "artisan" ]; then
    log_error "Error: No se encontró el archivo artisan. ¿Estás en la raíz del proyecto?"
    exit 1
fi

# Paso 1: Modo de mantenimiento
log_step "Activando modo de mantenimiento..."
php artisan down || { log_error "Error al activar modo de mantenimiento"; exit 1; }

# Paso 2: Git pull
log_step "Descargando últimos cambios desde Git..."
git pull origin main || { log_error "Error al hacer git pull"; php artisan up; exit 1; }

# Paso 3: Composer install
log_step "Instalando dependencias PHP..."
composer install --no-dev --optimize-autoloader || { log_error "Error en composer install"; php artisan up; exit 1; }

# Paso 4: Migraciones
log_step "Ejecutando migraciones de base de datos..."
php artisan migrate --force || { log_warning "Advertencia: Algunas migraciones fallaron"; }

# Paso 5: Limpiar cachés
log_step "Limpiando cachés antiguos..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan event:clear

# Paso 6: Recrear cachés
log_step "Recreando cachés optimizados..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Paso 7: Reiniciar workers de cola (si aplica)
if pgrep -f "queue:work" > /dev/null; then
    log_step "Reiniciando workers de cola..."
    php artisan queue:restart
fi

# Paso 8: Desactivar modo de mantenimiento
log_step "Desactivando modo de mantenimiento..."
php artisan up

echo "=================================================="
echo -e "${GREEN}✓ Actualización completada exitosamente!${NC}"
echo "Fecha: $(date)"
```

### 🔧 Para Usar el Script:

```bash
# 1. Crear el script
nano update.sh

# 2. Pegar el contenido del script

# 3. Dar permisos de ejecución
chmod +x update.sh

# 4. Ejecutar cuando necesites actualizar
./update.sh
```

### 🆘 Rollback en Caso de Emergencia

Si algo sale mal después de actualizar:

```bash
# 1. Revertir Git al commit anterior
git reset --hard HEAD~1

# 2. Reinstalar dependencias
composer install --no-dev --optimize-autoloader

# 3. Revertir última migración (si fue la que causó problemas)
php artisan migrate:rollback --step=1

# 4. Limpiar cachés
php artisan config:clear && php artisan cache:clear && php artisan view:clear

# 5. Recrear cachés
php artisan config:cache && php artisan route:cache && php artisan view:cache

# 6. Restaurar backup de base de datos (si es necesario)
mysql -u usuario -p nombre_base_datos < backup_FECHA.sql

# 7. Desactivar modo de mantenimiento
php artisan up
```

### 📊 Verificación Post-Actualización

Después de actualizar, verifica que todo funcione correctamente:

```bash
# Ver estado de migraciones
php artisan migrate:status

# Ver logs recientes por errores
tail -f storage/logs/laravel.log

# Verificar versión de Laravel
php artisan --version

# Listar todas las rutas (opcional)
php artisan route:list
```

### 💡 Consejos Adicionales

1. **Actualiza en horarios de bajo tráfico** (madrugada o fines de semana)
2. **Prueba primero en un ambiente de staging** si es posible
3. **Mantén backups automáticos diarios** de la base de datos
4. **Documenta cada actualización** en un log personal
5. **Revisa el changelog** antes de actualizar para conocer los cambios
6. **Monitorea la aplicación** por 15-30 minutos después de actualizar

### 🔗 Recursos Útiles

- **Logs de la aplicación**: `storage/logs/laravel.log`
- **Logs del servidor web**: `/var/log/nginx/error.log` o `/var/log/apache2/error.log`
- **Estado de servicios**: `systemctl status php8.3-fpm nginx`

---


## 📝 Registro de Cambios (Changelog)

### Última Actualización: Julio 2, 2026

#### ✨ Nuevas Funcionalidades

**Campo de Changelog para Recursos**
- Agregado campo de "Registro de Cambios" para recursos de tipo "Códigos o plantillas"
- Soporte para formato Markdown con renderizado automático
- Función de importar archivos `.md` directamente desde el editor
- Estilos personalizados para mejor visualización del changelog

**Generación de Contenido con IA**
- Integración con múltiples proveedores de IA (Gemini, OpenAI, DeepSeek, CloudCode)
- Generación automática de descripciones cortas (meta descriptions)
- Generación automática de etiquetas (tags) basadas en el contenido
- Configuración centralizada en el panel de administración

#### 🔧 Dependencias Agregadas

```json
{
  "erusev/parsedown": "^1.8"
}
```

#### 📦 Migraciones Incluidas

- `2026_07_02_181237_add_changelog_to_resources_table.php` - Agrega campo `changelog` a tabla resources

#### 🚀 Instrucciones de Actualización para Esta Versión

Si ya tienes una instalación existente, ejecuta:

```bash
# 1. Modo de mantenimiento
php artisan down

# 2. Descargar cambios
git pull origin main

# 3. Instalar nueva dependencia (parsedown)
composer install --no-dev --optimize-autoloader

# 4. Ejecutar migración del campo changelog
php artisan migrate --force

# 5. Limpiar cachés
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# 6. Recrear cachés
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 7. Modo normal
php artisan up
```

---

## 📞 Soporte

Si encuentras algún problema durante la actualización, revisa:
1. Los logs en `storage/logs/laravel.log`
2. La sección de **Rollback en Caso de Emergencia** en este README
3. Verifica que tienes los backups antes de continuar

---

**Desarrollado con ❤️ para Elitmaster Academy**
