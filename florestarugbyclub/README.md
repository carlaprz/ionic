# Floresta Rugby Club — tema hijo Astra

Código desplegable del sitio [florestarugbyclub.com.ar](https://florestarugbyclub.com.ar/).

## Stack (producción)

- WordPress + WooCommerce
- Tema padre [Astra](https://wpastra.com/), tema hijo `astra-child` (nombre admin: **Rugby**)
- Maquetación de la portada con Elementor y widgets Royal Elementor Addons

El HTML de la home (`page_id = 14`) está en la base de datos; los cambios en `functions.php` actúan sobre el contenido al renderizar.

## Despliegue

Copiar el contenido de `wp-content/themes/astra-child/` sobre el mismo path en el servidor:

```text
wp-content/themes/astra-child/style.css
wp-content/themes/astra-child/functions.php
```

Activar el tema hijo **Rugby** si no lo está. Vaciar caché (plugin/CDN) tras subir archivos.

## Cambios incluidos

1. Sección **TESTIMONIOS** deshabilitada (sin render ni espacio).
2. Bloque **NOS APOYAN** al final de la portada.
3. Texto **FIXTURE 2026** → **FIXTURE 2027** en la portada.