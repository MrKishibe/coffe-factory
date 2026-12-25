# Coffee factory — Menú Digital (PHP MVC)

Aplicación web en **PHP 8+ (MVC con Composer PSR-4)** y **MySQL (PDO)** para mostrar la carta de **Coffee factory** con imágenes, nombres, descripciones, variantes y precios referenciales en **USD** y **Bolívares (Bs.)** a tasa oficial del BCV consultada desde API.

## Características principales

- **Carta pública sin carrito:** Consulta rápida por categorías con nombres (incluyendo nombres en chino para Bubble Tea), descripciones, variantes y fotos. La base inicial incluye **90 platillos en 8 categorías** (con 14 variantes adicionales).
- **Imágenes de platillos:** Subida validada desde el panel de administración (JPG, PNG o WebP, máx. 2 MB; verificación de tipo MIME con `finfo` y respaldo con `getimagesize`) hacia `assets/img/productos/`. Cada tarjeta admite una imagen principal a nivel de platillo (para opciones con rellenos o tamaños se recomienda una foto representativa o grupal).
- **Tasa BCV solo por API (sin base de datos):** `TasaCambioModel` consulta `ve.dolarapi.com` (con respaldo en `pydolarve.org`) usando cURL o `file_get_contents`, y guarda un caché temporal en archivo del sistema (`sys_get_temp_dir()/coffee_factory_tasa_bcv.json`, 15 min) sin tabla en MySQL ni edición manual.
- **Panel interno bilingüe (Español / 中文):** El personal autenticado puede alternar el idioma de administración desde la barra superior (`ES` / `中文`). Al activar chino (`zh`), los platillos con `nombrechino` lo muestran como título principal en el listado administrativo.
- **Búsqueda en tiempo real:** Filtra por nombre, nombre en chino, descripción o variantes.
- **Diseño editorial responsive:** Paleta cálida crema/espresso/terracota con fuentes `Fraunces`, `Caveat` e `Inter`, cifras tabulares alineadas, líneas punteadas en variantes, fondos SVG por categoría (escritorio y móvil), botón de ingreso en píldora y soporte para `prefers-reduced-motion`.
- **Seguridad:** Sentencias preparadas PDO, validación CSRF con `hash_equals` en todas las acciones POST, regeneración de sesión al iniciar (`session_regenerate_id`), limpieza de archivos de imagen huérfanos y `.htaccess` tanto en la raíz como en `assets/img/productos/`.

## Requisitos

- **PHP 8.0+** con las extensiones `pdo_mysql` (obligatoria), `curl` (recomendada para consultar la API BCV) y `fileinfo` / `gd` (para validar imágenes).
- **MySQL / MariaDB** y **Apache** (probado en entorno local con **XAMPP**).
- **Composer** (opcional: la carpeta `vendor/` ya está incluida para el autoload PSR-4).

## Instalación local (XAMPP)

1. Coloca la carpeta del proyecto dentro de `htdocs` (por ejemplo: `C:\xampp\htdocs\coffe-factory\`).
2. Inicia **Apache** y **MySQL** en el panel de XAMPP.
3. Abre **phpMyAdmin**, crea o selecciona la base de datos **`coffe_factory`** (cotejamiento `utf8mb4`) e importa `config/coffe_factory.sql`.
   - Si ya tenías la base de datos creada sin roles, importa `config/migracion_roles.sql` una sola vez: crea la tabla `rol` (`admin`, `usuario`), agrega `usuario.idrol` y asigna el rol `admin` a `admin@coffefactory.local` y `admin@gmail.com`, dejando a las demás cuentas como `usuario`.
   - Para la base de datos publicada (`mseet_43772062_coffee` en `sql106.byetcluster.com`), importa `config/bdpag.sql`: hace lo mismo y garantiza que **`admin@gmail.com`** tenga el rol `admin`.
4. Revisa las credenciales de conexión MySQL en `config/Database.php` según tu entorno local.
5. Verifica que PHP tenga permisos de escritura sobre `assets/img/productos/` para permitir la subida de fotos.
6. Abre en el navegador `http://localhost/coffe-factory/`.

> **Nota sobre cambios desde el panel:** Editar descripciones, precios, variantes o fotos desde la página actualiza MySQL en vivo, pero no modifica `config/coffe_factory.sql`. Si quieres respaldar la carta actualizada en el repositorio, exporta la base de datos (o la tabla `producto`) desde phpMyAdmin y reemplaza ese archivo `.sql`.

## Roles y permisos

La tabla `rol` define dos roles y `usuario.idrol` asigna uno a cada cuenta:

| Rol (`clave`) | Permisos en `?r=usuario/listar` |
| :------------ | :-------------------------------- |
| `admin`       | Crear, **editar** (nombre, correo, contraseña y rol) e **inhabilitar/habilitar** cuentas. |
| `usuario`     | **Solo crear** cuentas nuevas (siempre con rol `usuario`). No puede editar ni cambiar el estatus de otras cuentas; los controles se ocultan y el servidor rechaza cualquier POST de edición/estatus. |

Cualquier usuario autenticado puede abrir **Mi cuenta** (`?r=usuario/mi-cuenta`) desde el botón de la barra superior o el menú lateral: la página muestra sus datos (nombre, correo, rol y último ingreso) y el botón **Editar mis credenciales** abre un **modal** para editar el nombre y cambiar la contraseña (verificando la actual). El **correo electrónico es de solo lectura** y no se puede modificar ni desde el modal ni por POST.

Se protege siempre la existencia de al menos un administrador activo, y al inhabilitar una cuenta su sesión queda revocada de inmediato.

## Acceso al panel de administración

- **Correo inicial:** `admin@coffefactory.local` (definido en `config/coffe_factory.sql`, con rol `admin`).
- **Contraseña:** Se almacena cifrada con **bcrypt** en la tabla `usuario` (no se guarda en texto plano en el repositorio).

Si necesitas definir o restablecer la contraseña en local:

1. Genera un hash nuevo desde la terminal (en Windows/XAMPP puedes usar `C:\xampp\php\php.exe` en lugar de `php`):

   ```bash
   php -r "echo password_hash('TuNuevaClave', PASSWORD_BCRYPT) . PHP_EOL;"
   ```

2. Ejecuta este comando en la pestaña **SQL** de phpMyAdmin sobre la base `coffe_factory`:

   ```sql
   UPDATE `usuario`
   SET `contraseña` = 'PEGA_AQUI_EL_HASH_GENERADO', `estatus` = 1
   WHERE `correo` = 'admin@coffe_factory.local';
   ```

## Rutas principales

El enrutador (`FrontController`) acepta `?r=`, `?url=` o `?controller=&action=`:

| Ruta                 | Acceso          | Descripción                                                                |
| :------------------- | :-------------- | :------------------------------------------------------------------------- |
| `?r=inicio`          | Público         | Carta completa filtrable por categoría y búsqueda (`?categoria=` y `?q=`)  |
| `?r=auth/ingresar`   | Público         | Inicio de sesión para el personal                                          |
| `?r=auth/idioma`     | Personal (POST) | Cambia el idioma del panel (`es` / `zh`)                                   |
| `?r=auth/salir`      | Personal (POST) | Cierra la sesión y restablece el idioma                                    |
| `?r=producto/listar` | Personal        | Alta, edición (incluyendo descripción e imagen) y eliminación de platillos |
| `?r=usuario/listar`  | Personal        | Gestión de cuentas: crear (todos), editar/inhabilitar (solo `admin`)      |
| `?r=usuario/mi-cuenta` | Personal      | Ver datos propios; modal para cambiar contraseña y editar nombre (sin correo) |

## Estructura del proyecto

```text
coffe-factory/
├── assets/
│   ├── css/                # style.css (paleta base) y app.css (layout MVC y acabado visual)
│   ├── img/productos/      # Imágenes subidas desde el admin (.htaccess bloquea PHP)
│   └── js/app.js           # Búsqueda automática con debounce
├── config/
│   ├── aplicacion.php      # Zona horaria, tiempo de caché temporal y timeout HTTP
│   ├── coffe_factory.sql   # Esquema e inserción inicial (incluye tabla `rol`)
│   ├── migracion_roles.sql # Migración idempotente para bases de datos existentes
│   └── Database.php        # Conexión PDO
├── src/
│   ├── controllers/        # FrontController, ControladorBase, Inicio, Auth, Producto, Usuario
│   ├── helpers/            # funciones.php (incluye t() ES/ZH), Sesion.php, Vista.php
│   ├── models/             # ModeloBase, Categoria, Producto, Fondo, TasaCambio, Usuario
│   └── view/               # layouts, inicio, auth, partials (menu, backgrounds), producto, usuario
├── vendor/                 # Autoload PSR-4 de Composer
├── .htaccess
├── .nojekyll
├── composer.json
├── index.php
├── menu.txt                # Referencia en texto plano del menú
└── README.md
```
