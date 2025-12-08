# changuitas-project

## Descripción breve
Proyecto de Laravel corriendo en Docker con soporte para Node/Tailwind y HTMX. Contiene configuración inicial para desarrollo local, base de datos SQLite, estilos compilados con Tailwind y comandos Artisan esenciales.

---

## Requisitos

- [Docker & Docker Compose](https://www.docker.com/products/docker-desktop)
- PHP 8.3.x (dentro del contenedor)
- Composer (dentro del contenedor)
- Node.js & npm (dentro del contenedor, para Tailwind)
- Tailwind v3.4.3
- HTMX v1.9.12 (ya incluido)

---

## Instalación y Configuración

### 1. Clonar el repositorio
```bash
git clone https://github.com/AlexiasXro/Changuita-docker.git
cd Changuita-docker
```

### 2. Levantar contenedores con Docker (run)
```bash
docker-compose up -d --build
```

Esto creará y levantará:
- `laravel_app` → contenedor PHP/Laravel
- `laravel_nginx` → contenedor web server Nginx
- (Opcional: contenedor Node para Tailwind si lo configuramos)

### 3. Ingresar al contenedor de Laravel
```bash
docker exec -it laravel_app bash
```

### 4. Instalar dependencias
```bash
composer install
npm install
```

### 5. Configurar archivo `.env`
```bash
cp .env.example .env
php artisan key:generate
```

> Nota: `.env` ya tiene configuración SQLite y drivers de cache/session compatibles con Docker.

### 6. Migraciones y Seeder inicial
```bash
php artisan migrate
php artisan db:seed
```
> Esto crea tablas iniciales y un usuario administrador por defecto. Cambia usuario/contraseña en `DatabaseSeeder.php` antes de producción.

### 7. Compilar estilos Tailwind
```bash
npx tailwindcss -i tailwind.input.css -o ./public/style.global.css
```

> Para desarrollo continuo:
```bash
npx tailwindcss -i tailwind.input.css -o ./public/style.global.css --watch
```

---

## Comandos útiles dentro del contenedor

| Comando | Función |
|---------|---------|
| `php artisan serve` | Levanta servidor local de Laravel |
| `php artisan migrate` | Ejecuta migraciones |
| `php artisan db:seed` | Ejecuta seeders de la base de datos |
| `php artisan key:generate` | Genera clave de aplicación |
| `php artisan cache:clear` | Limpia cache de configuración |
| `php artisan config:cache` | Cachea configuración |
| `npm run build` | Compila estilos Tailwind (si está configurado) |

---

## Estructura de estilos en vistas

Incluir en el `<head>` de cualquier vista principal:

```html
<!-- Google Fonts: ejemplo con Inter -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

<!-- Estilos compilados Tailwind -->
<link rel="stylesheet" href="/style.global.css">

<!-- HTMX -->
<script src="/htmx-v1-9-12.min.js"></script>
```

---

## Documentación

1. [Introducción](documentation/spanish/introduction.md)
2. [Descripción del proyecto](documentation/spanish/description.md)
3. [Desarrollo del Sistema](documentation/spanish/development.md)
4. [Sistema de Sustento Financiero](documentation/spanish/financial_income.md)
5. Requerimientos detallados:
   - [Ambiente Físico](documentation/spanish/requirements/environment.md)
   - [Interfaces](documentation/spanish/requirements/interfaces.md)
   - [Usuarios y Factores Humanos](documentation/spanish/requirements/users.md)
   - [Funcionalidad](documentation/spanish/requirements/functionality.md)
   - [Documentación](documentation/spanish/requirements/documentation.md)
   - [Datos](documentation/spanish/requirements/data.md)
   - [Recursos](documentation/spanish/requirements/resources.md)
   - [Seguridad](documentation/spanish/requirements/security.md)
   - [Control de Calidad](documentation/spanish/requirements/quality_assurance.md)
   - [Factibilidad](documentation/spanish/requirements/feasibility.md)

---

> ✅ Este README está listo para cualquier desarrollador que quiera levantar el proyecto en Docker, compilar estilos con Tailwind y trabajar con Laravel/HTMX sin conflictos.

