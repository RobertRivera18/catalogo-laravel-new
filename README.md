# Tienda catálogo administrable (Laravel + Livewire + Alpine + Tailwind + MySQL)

Réplica del proyecto `tienda-catalogo` (React + Firebase) con el stack TALL:
**Laravel 13 · Livewire 4 · Alpine.js (incluido en Livewire) · Tailwind CSS 4 · MySQL/MariaDB**.

**Tienda pública** (`/`)
- Portada configurable, buscador (nombre, marca, modelo, SKU; ignora tildes), orden y 4 vistas (lista, compacta, cuadrícula, grande)
- Filtros por categoría, **Ofertas**, modelo/línea y género (quedan en la URL)
- Tarjetas con marca, «Nuevo», descuento, stock y galería; productos por presentación (decants 5ML/10ML)
- Detalle del producto con enlace directo (`/?producto=<id>`)
- **Mi bolsa** (guardada en la sesión) → el pedido se registra y se abre WhatsApp con el mensaje armado
- Reseñas con estrellas y hasta 3 fotos (se publican al aprobarlas)
- Popup de banners, sorteo con cuenta regresiva y cupones, modo claro/oscuro, efecto de nieve, botones flotantes

**Panel** (`/admin`)
- Resumen: ventas 30 días, pedidos nuevos, valor de inventario, stock bajo, gráfico de ventas
- Productos: crear, editar, duplicar, ocultar, eliminar, stock rápido, imágenes (subida reducida a WebP o URL)
- Categorías, Pedidos (estados + descuento de stock al confirmar), Reseñas (moderación)
- Banners del popup y Sorteo
- Ajustes: nombre, logo, color de marca, WhatsApp, redes, textos de portada, moneda; restaurar datos de ejemplo

## Requisitos

PHP 8.3+ (con GD y pdo_mysql), Composer, Node 20+, MySQL o MariaDB (XAMPP sirve).

## Instalación

```bash
composer install
npm install
cp .env.example .env        # ajusta DB_* si tu MySQL no es root sin contraseña
php artisan key:generate
```

Crea la base de datos `tienda_catalogo` (utf8mb4) en MySQL y luego:

```bash
php artisan migrate --seed  # tablas + datos de ejemplo + usuario admin
npm run build               # o "npm run dev" mientras desarrollas
php artisan serve
```

Abre http://127.0.0.1:8000. Panel: http://127.0.0.1:8000/admin — usuario `admin@demo.com`, contraseña `admin123`.

> **Cambia la contraseña del administrador antes de publicar**, por ejemplo:
> `php artisan tinker --execute "App\Models\User::first()->update(['email' => 'tu@correo.com', 'password' => 'una-clave-segura'])"`

## Publicar

Cualquier hosting con PHP y MySQL (cPanel, VPS, Forge…): sube el proyecto, apunta el dominio a la carpeta `public/`,
configura `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `DB_*`), ejecuta `php artisan migrate --force`
y `npm run build`. Las imágenes subidas se guardan en `public/uploads/` (no necesita `storage:link`).

## Estructura de datos (MySQL)

| Tabla | Contenido |
|---|---|
| `settings` | `store` (nombre, logo, color, WhatsApp, redes, textos, moneda…) y `raffle` (sorteo), como JSON |
| `categories` | `name`, `order`, `active` |
| `products` | `name`, `brand`, `category_id`, `model`, `gender`, `sku`, `price`, `discount` (%), `stock`, `images` (JSON), `variants` (JSON `[{label, price}]`), `size`, `notes`, `description`, `is_new`, `active`, `order` |
| `banners` | `image_url`, `link`, `order`, `active` |
| `reviews` | `name`, `city`, `rating`, `comment`, `photos` (JSON), `approved` |
| `orders` | `code`, `items` (JSON), `total`, `customer_*`, `status`, `stock_applied`, `coupons` |
| `users` | administradores del panel |

## Archivos clave

- `app/Livewire/Store.php` + `resources/views/livewire/store.blade.php`: catálogo, filtros y detalle de producto
- `app/Livewire/Cart.php`: bolsa y envío del pedido por WhatsApp
- `app/Livewire/Reviews.php`: reseñas públicas con fotos
- `app/Livewire/Admin/*`: panel de administración
- `routes/web.php`: rutas de la tienda pública
- `routes/admin.php`: rutas del panel (se registran en `bootstrap/app.php` con el prefijo `/admin`)
- `resources/views/components/store/*`: tarjeta, precio, extras (popup, sorteo, botones flotantes)
- `resources/js/app.js`: datos de Alpine (cuenta regresiva, popup, contador de la bolsa)
- `app/Support/helpers.php`: `store()`, `money()`, `wa_link()`, `img_url()`
- `app/Support/ImageStore.php`: reduce y convierte a WebP las imágenes subidas
- `database/seeders/DemoSeeder.php`: datos de ejemplo

## Pruebas

```bash
php artisan test
```
