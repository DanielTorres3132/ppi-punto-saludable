# Punto Saludable

Aplicacion web en Laravel 12 para el proyecto integrador Punto Saludable. Incluye frontend Blade y backend MVC para registro, autenticacion, catalogo, carrito, pedidos, inventario, metodos de pago simples y reportes.

## Funcionalidades

- Registro e inicio de sesion por rol: comprador, vendedor y administrador.
- Catalogo de productos con categoria, precio, imagen y stock.
- Carrito de compras y finalizacion de pedido.
- Pago por efectivo o transferencia reportada.
- Panel administrativo para inventario, ultimos pedidos y notificaciones.
- Gestion de estados del pedido y del pago.
- Reporte de ventas por rango de fechas.

## Credenciales demo

Despues de ejecutar los seeders:

- Administrador: `admin@puntosaludable.test` / `password`
- Vendedor: `vendedor@puntosaludable.test` / `password`
- Comprador: `comprador@puntosaludable.test` / `password`

## Instalacion

```bash
composer install
cp .env.example .env
php artisan key:generate
```

La instalacion inicial quedo creada con SQLite, pero este equipo no tiene habilitado `pdo_sqlite`. Hay dos caminos:

### Opcion A: SQLite

Instalar el driver y reiniciar PHP/terminal:

```bash
sudo apt install php8.2-sqlite3
php artisan migrate:fresh --seed
php artisan serve
```

### Opcion B: MySQL/MariaDB

Crear una base de datos y ajustar `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=punto_saludable
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

Luego ejecutar:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

La aplicacion quedara disponible normalmente en `http://127.0.0.1:8000`.

Conforma equipo de trabajo
Linda Estefania Moreno
Evelin Cristina Montoya
Kevin Andres Pineda
Daniel Molina Torres
