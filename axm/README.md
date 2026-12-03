# AXM · Stay ahead!

Tienda online de zapatillas urbanas, deportivas y de edición limitada. Proyecto de grupo (DAW) desarrollado con **Laravel 12**, PHP, HTML, CSS y JavaScript, basado en la presentación *AXM*.

Autores de la presentación: Alejandro Narváez Ferre · Mario Bermúdez Jaimez.

## Qué incluye (según la presentación)

| Módulo | Qué hace |
|---|---|
| Catálogo | Filtros por marca, categoría, talla, color, precio y stock (por **GET**), orden, búsqueda y chips de filtros activos |
| Ficha de producto | Selector dinámico de color/talla con stock real, favoritos, guía de tallas en ventana emergente |
| Carrito | Guardado en **sesión**, cantidades, cupones, barra de envío gratis (actualización por `fetch`) |
| Checkout de 6 pasos | Datos → Dirección → Entrega → Pago (simulado) → Revisión → Confirmación; compra como invitado; transacción con control de stock |
| Reventa | Tasación en vivo (objeto `ResaleValuator`), rechazo automático por estado, aprobación/rechazo por un empleado con motivo |
| Roles | `cliente`, `empleado`, `administrador`, `socio` con middleware `role:` |
| Panel empleado | Pedidos (cambio de estado, reposición de stock en devoluciones), inventario, tasaciones |
| Panel administrador | CRUD de productos con variantes dinámicas, usuarios/roles, cupones, auditoría y variables globales |
| Dashboard de socios | Facturación, beneficio, gastos, margen, evolución mensual (gráfico en `<canvas>`) y más vendidos. Solo lectura |

## Instalación

Requisitos: **PHP 8.2+** (extensiones `pdo_sqlite`, `mbstring`, `xml`, `curl`, `fileinfo`) y **Composer**. No hace falta Node ni compilar assets (CSS y JS están en `public/`).

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # en Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan serve
```

Abre <http://localhost:8000>.

> La base de datos por defecto es SQLite (cero configuración). Para usar MySQL cambia las variables `DB_*` en `.env`.

### Cuentas de demostración (contraseña `password`)

| Rol | Email |
|---|---|
| Cliente | `cliente@axm.test` |
| Empleado | `empleado@axm.test` |
| Administrador | `admin@axm.test` |
| Socio | `socio@axm.test` |

Cupones de ejemplo: `AXM10` (10 %), `STAYAHEAD` (15 %).

### Tests

```bash
php artisan test
```

## Dónde está cada requisito del enunciado

**Servidor**
- *Laravel*: rutas en `routes/web.php`, controladores en `app/Http/Controllers`, Eloquent en `app/Models`, migraciones y seeders en `database/`.
- *Funciones*: `app/helpers.php` (`money`, `shipping_cost`, `size_chart`…) y métodos de los controladores.
- *Arrays y matrices*: `Cart::lines()` (matriz de líneas), `size_chart()` (matriz de tallas), tarifas de envío, `PartnerController::monthly()`.
- *Objetos*: `app/Services/Cart.php`, `app/Services/ResaleValuator.php` y todos los modelos.
- *Sesiones*: carrito, cupón, último pedido y autenticación (`Cart`, `AuthController`).
- *GET y POST*: filtros del catálogo (GET) y formularios de carrito, checkout, reventa y paneles (POST).
- *Variables globales*: `$_SERVER`, `$_GET`, `$_POST`, `$_COOKIE` en `app/Http/Middleware/TrackVisit.php` y en `Admin/AdminController::system()` (pantalla *Admin → Sistema*).
- *Procesamiento en PHP*: totales, descuentos, tasación, informes de socios.

**Cliente** (`public/js/axm.js`, `public/css/axm.css`, vistas Blade)
- *HTML y CSS*: diseño responsive, accesible (foco visible, `aria-*`, saltar al contenido), paleta negro/blanco/gris con rojo.
- *Funciones, arrays y matrices*: variantes de producto, pasos del checkout, filas `[etiqueta, valor]`.
- *Objetos propios y predefinidos*: `Toast`, `Api`, `FavStore` (propios); `URLSearchParams`, `FormData`, `Intl.NumberFormat`, `Set`, `JSON`, `Date`, `localStorage` (predefinidos).
- *DOM dinámico*: selector de variantes, chips de filtros, stepper y revisión del checkout, filas de variantes en admin, filtro de inventario.
- *Ventanas*: `window.open` (guía de tallas, impresión de ticket), `window.close`, `window.print`, `window.location`, `window.scrollTo`.

**Integración**: `fetch()` con JSON y token CSRF contra `/carrito/*`, `/checkout/totales`, `/reventa/estimar` y `/socios/datos`; el servidor valida de nuevo todo lo que valida el cliente.

## Estructura

```
app/Http/Controllers   Shop, Cart, Checkout, Account, Auth, Partner, Staff/, Admin/
app/Http/Middleware    EnsureRole (roles), TrackVisit (variables globales)
app/Services           Cart, ResaleValuator
app/Models             User, Brand, Product, Variant, Order, OrderLine, Coupon, ResaleRequest, AuditLog
resources/views        layouts, shop, account, staff, admin, partners
public/css, public/js  estilos y JavaScript del cliente
tests                  Unit (valoración, helpers) y Feature (flujo de compra, roles, reventa)
```

## Notas

- El pago es simulado: no se recogen datos bancarios.
- Los dibujos de zapatilla son un SVG propio genérico (`resources/views/components/sneaker.blade.php`), coloreado por producto.
- La presentación menciona Java y MySQL; el enunciado del trabajo exige Laravel/Symfony, por lo que el backend aquí es Laravel y la arquitectura por capas (controladores → servicios → modelos) se mantiene.
