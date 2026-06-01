# Raw Apparel Store

Base inicial para una tienda de ropa construida con WordPress y WooCommerce.

## Que vamos a construir

- Frontend personalizado para la marca.
- Integracion con WooCommerce para productos, carrito, checkout y pedidos.
- Panel administrativo usando WordPress.
- Estructura lista para conectar pagos, envios y analitica.

## Primeros pasos

1. Crear el tema personalizado.
2. Instalar WordPress y WooCommerce.
3. Activar el tema.
4. Configurar productos, tallas, colores, pagos y envios.
5. Pulir diseno, experiencia movil y checkout.

## Entorno local con Docker

Este proyecto incluye `docker-compose.yml` para levantar WordPress en tu computador.

```bash
docker compose up -d
```

Luego abre:

```txt
http://localhost:8080
```

En el instalador de WordPress crea tu usuario administrador. Despues entra al panel:

```txt
http://localhost:8080/wp-admin
```

Pasos dentro de WordPress:

1. Instalar el plugin WooCommerce.
2. Activar el tema `Raw Apparel Store`.
3. Crear paginas de Tienda, Carrito, Finalizar compra y Mi cuenta.
4. Crear productos con tallas, colores, precios y stock.

## Estilos con Sass

El archivo fuente de estilos esta en:

```txt
assets/scss/main.scss
```

WordPress carga el CSS compilado desde:

```txt
assets/css/main.css
```

Para compilar Sass:

```bash
npm install
npm run sass
```

Para trabajar viendo cambios automaticamente:

```bash
npm run sass:watch
```

## Configurar la tienda demo

Con Docker corriendo, puedes activar el tema, WooCommerce y datos iniciales con:

```bash
docker exec raw_store_wordpress php /var/www/html/wp-content/themes/raw-apparel-store/tools/setup-store.php
```
