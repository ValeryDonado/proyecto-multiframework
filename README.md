# Votanica

Sistema de inventario para una tienda de plantas de interior. Son dos aplicaciones PHP, hechas con frameworks distintos, que trabajan sobre la misma base de datos MySQL.

## Estructura del proyecto

- admin-core: panel de administración hecho con Laravel. Tiene inicio de sesión, dashboard con estadísticas y CRUD de productos.
- api-servicios: API REST hecha con Slim y tienda pública hecha con Bootstrap 5 y Vue 3.
- base-de-datos: script SQL de respaldo de la base de datos.

*Para la demostración:* inicia sesión en el panel de admin-core, pulsa *Ver tienda* en el menú lateral y se abre la tienda pública, donde se pueden añadir productos al carrito y simular la compra. 

## Tecnologías

- PHP 8.3
- Laravel 13 con Laravel UI
- Slim 4
- MySQL con PDO
- Bootstrap 5, Vue 3 y Chart.js
- Laragon como entorno local

## Requisitos

- PHP 8.2 o superior
- Composer
- MySQL (incluido en Laragon)
- Node.js y npm

## Instalación del panel de administración (admin-core)

1. Clonar el repositorio y entrar a la carpeta del panel:


git clone URL_DEL_REPOSITORIO
cd Votanica/admin-core


2. Instalar las dependencias:


composer install
npm install
npm run build


3. Crear el archivo de configuración y la clave de la aplicación:


copy .env.example .env
php artisan key:generate


4. Crear en MySQL una base de datos llamada proyecto_multiframework.

5. Abrir el archivo .env y revisar estos datos:


DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=proyecto_multiframework
DB_USERNAME=root
DB_PASSWORD=


6. Crear las tablas y el enlace para las imágenes:


php artisan migrate
php artisan storage:link


7. Encender el panel:


php artisan serve


El panel queda en http://127.0.0.1:8000. La primera vez, crea un usuario desde la pantalla de registro (/register).

## Instalación de la API y la tienda (api-servicios)

1. Abrir otra terminal, entrar a la carpeta e instalar las dependencias:


cd Votanica/api-servicios
composer install


2. Revisar el archivo conexion.php. Por defecto usa el servidor 127.0.0.1, la base proyecto_multiframework, el usuario root y la clave vacía.

3. Encender la API:


php -S localhost:8080 index.php


## Direcciones principales

- Panel de administración: http://127.0.0.1:8000
- Tienda pública: http://localhost:8080/tienda
- Listado de productos en JSON: http://localhost:8080/api/productos

## Endpoints de la API

GET /api/productos

Devuelve todos los productos con su categoría, precio, stock e imagen.

POST /api/productos/descontar

Descuenta unidades del stock. Recibe un JSON como este:


{ "id": 1, "cantidad": 1 }


Respuestas posibles:

- 200: compra simulada correctamente, devuelve el stock nuevo.
- 400: datos inválidos.
- 404: el producto no existe.
- 409: stock insuficiente.

## Base de datos

- categorias: id, nombre, descripcion, created_at, updated_at.
- productos: id, nombre, precio, stock, ruta_imagen, id_categoria, created_at, updated_at.

La columna id_categoria es una llave foránea hacia categorias, lo que garantiza la integridad referencial. Las tablas se crean con las migraciones de Laravel, y en la carpeta base-de-datos hay una copia en SQL.

## Funcionalidades

Panel de administración:
- Inicio de sesión y registro.
- Dashboard con tarjetas, gráficas y estadísticas del inventario.
- Inventario con crear, editar, eliminar y subir foto del producto.
- Aviso de productos por reponer en el menú lateral.

Tienda pública:
- Catálogo en tarjetas y en tabla.
- Búsqueda por nombre o categoría y filtro por categoría.
- Botón Simular compra, que descuenta el stock en tiempo real sin recargar la página.

## Cómo se conectan las dos aplicaciones

El panel de Laravel y la API de Slim usan la misma base de datos. Si el administrador cambia el stock en el panel, la tienda lo muestra. Si alguien simula una compra en la tienda, el administrador ve el stock nuevo en el panel.

## Autor

Desarrollado por Valery. Proyecto académico del programa de Programación de Software.