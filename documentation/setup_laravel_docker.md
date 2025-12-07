# Guía completa: Laravel en Docker con SQLite

Esta guía te permite levantar un proyecto Laravel dentro de Docker, usando SQLite como base de datos.

---

## 1️⃣ Entrar al contenedor

```bash
docker exec -it laravel_app bash
```

---

## 2️⃣ Crear el archivo `.env`

```bash
cp .env.example .env
```

---

## 3️⃣ Configurar `.env` para SQLite

Editá `.env` con tu editor favorito (`nano` o `vi`):

```bash
nano .env
```

Modificá las líneas de base de datos:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/var/www/html/database/database.sqlite
```

> Comentá cualquier configuración de MySQL.

Guardá y salí.

---

## 4️⃣ Crear la base de datos SQLite y ajustar permisos

```bash
touch database/database.sqlite
chmod -R 777 database
chmod 777 database/database.sqlite
```

---

## 5️⃣ Instalar dependencias con Composer

```bash
composer install
```

> Esto creará la carpeta `vendor/` y descargará todas las dependencias necesarias.

---

## 6️⃣ Generar la clave de Laravel

```bash
php artisan key:generate
```

> Esto actualizará la línea `APP_KEY` en tu `.env`.

---

## 7️⃣ Limpiar caches y configurar Laravel

```bash
php artisan config:clear
php artisan cache:clear
php artisan config:cache
```

---

## 8️⃣ Ejecutar migraciones

```bash
php artisan migrate
```

> Esto creará todas las tablas necesarias en `database/database.sqlite`.

---

## 9️⃣ Verificar que funciona

```bash
php artisan tinker
DB::connection()->getPdo();  # Debe conectarse sin errores
```

---

Con esto, tu proyecto Laravel estará funcionando correctamente dentro de Docker usando SQLite.

