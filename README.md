# Coffee factory — Menú Digital & Calculadora USD / BCV

Aplicación web ligera y responsiva para explorar el menú de **Coffee factory** y calcular el consumo total en **Dólares (USD)** y **Bolívares (Bs.)** utilizando la tasa oficial del BCV o una tasa manual configurable.

## Características principales

* **Catálogo interactivo por categorías:** Café, Café Frío, Infusiones, Bebidas Frías, Bubble Tea (con sus nombres en chino), Desayunos, Entradas y Comida China.
* **Soporte para variantes:** Selección rápida de presentaciones y rellenos (por ejemplo: Arepas, Empanadas, Sandwich Deli, Ensalada César, Raviolis y Pollo broster).
* **Búsqueda en tiempo real:** Filtra platillos por nombre, descripción o variante al instante.
* **Conteo dinámico por sección:** Cada categoría muestra la cantidad de opciones disponibles según el filtro o la búsqueda activa.
* **Calculadora de consumo (USD / Bs.):**
  * Barra lateral fija (`sticky`) en escritorio y barra inferior desplegable con modal en móvil.
  * Conteo total de ítems (`1 ítem`, `2 ítems`, etc.) visible en el encabezado de la calculadora.
  * Desglose por producto, ajuste de cantidades (`+` / `−`) y botón para limpiar el pedido.
* **Tasa de cambio BCV:**
  * Consulta automática a APIs públicas (`ve.dolarapi.com` y respaldo en `pydolarve.org`).
  * **Configuración manual (`✎`):** Modal dedicado para ingresar una tasa personalizada, guardarla en `localStorage` (`cf_last_bcv_rate`) o volver a consultar la API.
* **Identidad visual adaptable:**
  * Paleta cálida original del local: `#F5F1E7` (crema), `#33261D` (espresso) y `#A67B5B` (terracota).
  * Ilustraciones vectoriales SVG de fondo que cambian dinámicamente según la categoría visible al hacer scroll o filtrar.

## Estructura del proyecto

```text
.
├── .nojekyll     # Configuración para despliegue directo en GitHub Pages
├── index.html    # Estructura HTML, estilos CSS y modales (sin estilos en línea)
├── app.js        # Datos del menú, SVG por categoría, lógica de carrito y tasa BCV
└── README.md     # Documentación del proyecto
```

## Mejoras aplicadas

1. **Detalles técnicos:**
   * Se activó el botón `✎` y el modal `#rateModal` para configurar y persistir la tasa BCV manual.
   * Se reemplazaron los estilos en línea (`style="..."`) de la barra móvil y los modales por clases CSS reutilizables (`.is-hidden`, `.modal-close-btn`, `.modal-header-actions`, etc.).
2. **Refinamientos estéticos:**
   * Mayor espaciado interno en las tarjetas (`.item-card`) y efectos `hover` sutiles.
   * Etiqueta estilizada en terracota suave para los nombres en chino de **Bubble Tea** (`.item-cn`).
   * Píldoras de categoría, variantes y botón `+ Agregar` con transiciones táctiles.
   * Encabezado optimizado en pantallas móviles para evitar compresión entre logo, badge BCV y buscador.
   * Contadores de opciones por categoría (`.section-count`) y de artículos totales en la calculadora (`.calc-count-pill`).
   * Caja de totales agrupada con mejor contraste en escritorio y móvil.

## Uso y despliegue

No requiere compilación ni dependencias externas (más allá de las fuentes de Google Fonts y las APIs de tasa BCV):

1. Abre `index.html` directamente en tu navegador o sírvelo con un servidor local (por ejemplo, Live Server).
2. Si publicas actualizaciones en **GitHub Pages**, actualiza el parámetro de versión del script en `index.html` (por ejemplo, de `./app.js?v=10` a `./app.js?v=11`) para evitar problemas de caché en los navegadores.