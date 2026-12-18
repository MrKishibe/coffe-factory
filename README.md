# Coffee factory — versión PHP (MVC + MySQL)

Aplicación web para explorar el menú de **Coffee factory** y calcular el consumo total en **USD** y **Bolívares** con la tasa oficial del BCV. Toda la lógica (datos, filtros, carrito, usuarios y tasa de cambio) se ejecuta en **PHP** con arquitectura **MVC**.

> La estructura de carpetas y los nombres de archivos siguen la misma lógica del proyecto **Idealo**: `config/`, `src/controllers`, `src/models`, `src/helpers`, `src/view`, `assets/`, `composer.json` y un `FrontController.php` como punto de entrada.

## Cambios principales

- El menú ya no está escrito en JavaScript: las 8 categorías, **90 platillos y 14 variantes** se guardan en MySQL.
- Los usuarios se registran, inician sesión y se guardan en la tabla `users` (contraseñas con `password_hash`).
- Carrito y filtros se manejan en el servidor (sesiones + formularios PHP).
- La tasa BCV se consulta desde PHP, se guarda en `exchange_rates` y se reutiliza 15 minutos.
- Panel de administración para crear/editar/eliminar platillos y gestionar roles de usuarios.
- `menu.txt` contiene todos los platillos por categoría con sus precios en USD.

## Estructura

```text
coffe-factory/
├── index.php                       # Sesión + autoload + FrontController (igual que Idealo)
├── composer.json                   # Autoload PSR-4: CoffeeFactory\ -> src/, config/
├── vendor/autoload.php             # Generado por composer dump-autoload
├── .htaccess
├── config/
│   ├── app.php                     # Zona horaria, TTL de la tasa BCV, timeout HTTP
│   ├── database.php                # namespace CoffeeFactory\Config — class Database
│   └── coffe_factory.sql           # Esquema + datos iniciales (IMPORTAR)
├── src/
│   ├── controllers/                # FrontController.php, HomeController.php,
│   │                               # AuthController.php, CarritoController.php,
│   │                               # ProductoController.php, UsuarioController.php
│   ├── models/                     # ModeloBase.php + *Model.php
│   ├── helpers/                    # helpers.php, Session.php, View.php
│   └── view/                       # layouts/, auth/, home/, producto/, usuario/, partials/
├── assets/
│   ├── css/{style.css,app.css}     # Diseño original + ajustes PHP
│   └── js/app.js                   # Solo fondos animados y búsqueda instantánea
├── menu.txt                        # Listado de platillos y precios por categoría
└── README.md
```

## Instalación (XAMPP)

1. Inicia **Apache** y **MySQL** en XAMPP.
2. Abre `phpMyAdmin` → selecciona la pestaña **SQL** y pega el contenido de `config/coffe_factory.sql`, o ejecuta:

   ```bash
   mysql -u root < config/coffe_factory.sql
   ```

   > El script crea la base `coffe_factory` y **recrea las tablas** (borra datos anteriores).

3. Si tu MySQL usa otra contraseña, edita `config/database.php` (igual que en Idealo, ahí están las credenciales).
4. Si moviste el proyecto de carpeta, regenera el autoload:

   ```bash
   composer dump-autoload
   ```

5. Visita:

   ```text
   http://localhost/coffe factory/coffe-factory/
   ```

   (La carpeta contiene espacios; las URLs se calculan automáticamente.)

## Cuentas de ejemplo

| Rol      | Correo                        | Contraseña  |
| -------- | ----------------------------- | ----------- |
| admin    | `admin@coffe_factory.local`   | `admin123`  |
| cliente  | `cliente@coffe_factory.local` | `cliente123`|

También puedes registrar nuevas cuentas desde **Crear cuenta**. Si ya cambiaste el correo del administrador en tu base de datos, ingresa con ese correo.

## Rutas principales

El enrutador acepta `?r=...` (o `?url=...`, y también `?controller=...&action=...` como en Idealo).

| Ruta | Descripción |
| ---- | ----------- |
| `index.php?r=home` | Menú completo |
| `index.php?r=home&cat=bubble-tea` | Filtrar por categoría |
| `index.php?r=home&q=matcha` | Buscar platillos |
| `index.php?r=carrito/add` | Agregar al carrito (POST) |
| `index.php?r=carrito/update` / `carrito/clear` | Ajustar o limpiar carrito (POST) |
| `index.php?r=auth/login` / `auth/register` | Autenticación |
| `index.php?r=producto/listar` | ABM de platillos (admin) |
| `index.php?r=usuario/listar` | Gestión de usuarios (admin) |

## Notas

- Los precios en Bolívares se calculan con la última tasa obtenida de `ve.dolarapi.com` o `pydolarve.org`; si falla la conexión se usa la última tasa guardada.
- Los formularios incluyen token CSRF y todas las acciones sensibles se validan en el servidor.
- `assets/js/app.js` es solo una mejora progresiva: sin él, la aplicación sigue funcionando (los filtros, variantes y carrito usan formularios y enlaces PHP).
