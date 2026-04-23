# Radio Noticias - Sistema de Gestión de Contenido

Sistema de gestión de contenido para un portal de noticias de radio. Permite publicar noticias, anuncios, horarios de programación y configuración del sitio.

## Requisitos

- PHP 8.2+
- MySQL 5.7+
- Composer
- Laravel 11

## Instalación

1. Clonar el repositorio:
```bash
git clone <repo-url> radio-noticias
cd radio-noticias
```

2. Instalar dependencias:
```bash
composer install
```

3. Configurar variables de entorno:
```bash
cp .env.example .env
```

4. Generar clave de aplicación:
```bash
php artisan key:generate
```

5. Configurar base de datos en `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lvc_db
DB_USERNAME=root
DB_PASSWORD=
```

6. Ejecutar migraciones:
```bash
php artisan migrate
```

7. Iniciar servidor:
```bash
php artisan serve
```

## Estructura del Sistema

### Modelos

- **Noticia**: Título, contenido, imagen, categoría, hashtags, publicación
- **Anuncio**: Título, contenido, diseño (HTML/CSS), activo/inactivo
- **HorarioProgramacion**: Programa, día, hora inicio, hora fin, activo
- **Setting**: Configuraciones del sitio (título,	description, etc.)
- **User**: Administradores del sistema

### Rutas Públicas

| Ruta | Descripción |
|------|-------------|
| `/` | Lista de noticias publicadas |
| `/noticia/{id}` | Ver noticia completa |
| `/sobre-nosotros` | Página informativa |
| `/horarios` | Grid de programación |

### Panel de Administración

| Ruta | Descripción |
|------|-------------|
| `/admin/login` | Inicio de sesión |
| `/admin/noticias` | Gestor de noticias |
| `/admin/anuncios` | Gestor de anuncios |
| `/admin/horarios` | Programación |
| `/admin/configuracion` | Configuración del sitio |

### Credenciales

Usuario: `admin`
Contraseña: `admin123` (configurable en `.env` → `APP_ADMIN_PASSWORD`)

## Comandos Útiles

```bash
# Migraciones
php artisan migrate                    # Ejecutar migraciones
php artisan migrate:rollback         # Revertir última migración
php artisan migrate:fresh           # Recrear base de datos

# Limpiar caché
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Ver rutas
php artisan route:list

# Reinstalar dependencias
composer dump-autoload
```

## Estructura de Archivos

```
radio-noticias/
├── app/
│   ├── Http/Controllers/     # Controladores
│   ├── Models/               # Modelos Eloquent
│   └── ...
├── config/                   # Configuración Laravel
├── database/
│   └── migrations/          # Migraciones
├── public/                  # Archivos públicos
├── resources/
│   └── views/              # Vistas Blade
├── routes/
│   └── web.php             # Rutas web
├── storage/                 # Archivos Laravel
├── .env                    # Variables de entorno
├── artisan                 # CLI de Laravel
├── composer.json           # Dependencias PHP
└── package.json           # Dependencias Node
```

## Base de Datos

### Tablas

- `users` - Administradores
- `noticias` - Noticias del portal
- `anuncios` - Anuncios publicitarios
- `horario_programacion` - Programmación radial
- `settings` - Configuraciones del sitio
- `migrations` - Control de migraciones
- `jobs` - Cola de trabajos
- `cache` - Caché

## Variables de Entorno (.env)

```env
APP_NAME=LVC Radio Noticias
APP_ENV=local
APP_KEY=<clave-generada>
APP_DEBUG=true
APP_URL=http://localhost

APP_ADMIN_PASSWORD=admin123
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lvc_db
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

## Solución de Problemas

### PHP version mismatch
Si hay conflicto de versión, usar PHP específico:
```bash
C:\laragon\bin\php\php-8.3.29-nts-Win32-vs16-x64\php.exe artisan serve
```

### Error de conexión a MySQL
Verificar que MySQL esté corriendo y las credenciales en `.env` sean correctas.

### Error de migraciones
```bash
php artisan migrate:fresh --seed
```

## Despliegue en cPanel

### Paso 1: Preparar archivos localmente

1. **Generar clave de aplicación** (si no existe):
```bash
php artisan key:generate
```

2. **Limpiar caché**:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

3. **Optimizar para producción**:
```bash
php artisan optimize
```

4. **Comprimir el proyecto** (excluir vendor si el servidor tiene SSH):
```bash
# Crear archivo .gitignore si no existe y excluye vendor
echo "vendor/" > .gitignore
git archive -o radio-noticias.zip HEAD
```

### Paso 2: Configurar cPanel

1. **Crear base de datos MySQL**:
   - Ve a `MySQL Databases` en cPanel
   - Crea una nueva base de datos: `tuusuario_lvc_db`
   - Crea un usuario: `tuusuario_admin`
   - Asigna todos los privilegios

2. **Crear subdomain** (opcional):
   - Ve a `Subdomains` en cPanel
   - Crea: `radio.tudominio.com`
   - Carpeta public_html/radio

### Paso 3: Subir archivos

**Opción A - Con SSH (recomendado)**:
```bash
# Conectar al servidor
ssh tuusuario@servidor.com

# Subir archivo zip y extraer
unzip radio-noticias.zip -d public_html/
cd public_html

# Instalar dependencias (requiere tener composer instalado en cPanel)
composer install --optimize-autoloader --no-dev

# Permisos (si es necesario)
chmod -R 775 storage bootstrap/cache
```

**Opción B - Sin SSH (composer local + subir vendor)**:
Si tu servidor no tiene Composer instalado, haz esto:

1. **En tu PC local** - Instalar dependencias:
```bash
composer install --optimize-autoloader
```

2. **Compilar assets con Vite** (si usas Tailwind/Vite):
```bash
npm install
npm run build
```

3. Incluir en el ZIP:
   - `vendor/`
   - `node_modules/`
   - `public/build/` (generado por npm run build)
   - Toutes las carpetas excepto `.git/`

4. Subir todo por FTP/File Manager

5. NO necesitas ejecutar composer en el servidor

**Opción B - Solo FTP/cPanel File Manager**:
1. Sube `radio-noticias.zip` a `public_html/`
2. Extrae en el Gestor de archivos de cPanel
3. O mueve el contenido a `public_html/`

### Paso 4: Configurar .env en producción

Edita el archivo `.env` con los datos del servidor:

```
APP_NAME=LVC Radio Noticias
APP_ENV=production
APP_DEBUG=false
APP_URL=https://radio.tudominio.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=tuusuario_lvc_db
DB_USERNAME=tuusuario_admin
DB_PASSWORD=tu_password

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
```

### Paso 5: Ejecutar migraciones

```bash
php artisan migrate
php artisan db:seed --class=DatabaseSeeder
```

### Paso 6: Configurar dominio en cPanel

1. Ve a `Domains` → `Redirects`
2. Configura el redirect si es necesario

### Estructura esperada en cPanel

```
public_html/
├── .env
├── artisan
├── composer.json
├── storage/
├── bootstrap/
├── app/
├── config/
├── public/           ← contenido aquí
│   ├── index.php
│   └── .htaccess
└── vendor/
```

### Problemas comunes en cPanel

**Error 500 - Internal Server Error**:
- Verificar `.htaccess` en `public/`
- Permisos: `chmod -R 755 public/`
- Permisos storage: `chmod -R 775 storage/`

**Error de conexión a base de datos**:
- Verificar que `DB_HOST` sea `localhost`
- Verificar credenciales

**No carga estilos/CSS**:
```bash
php artisan view:clear
php artisan config:cache
```

**微信公众号/hcaptcha no carga**:
```bash
php artisan storage:link
```