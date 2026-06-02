# Raw Vibes - Tienda Urbana Chilena

Tienda de e-commerce personalizada con WordPress + WooCommerce para venta de ropa urbana premium en Chile.

## ✅ Estado Actual

- ✅ Tema WordPress personalizado con diseño urbano
- ✅ WooCommerce integrado y completamente configurado
- ✅ Páginas de políticas, términos, cambios y devoluciones
- ✅ Métodos de pago configurados (Transferencia bancaria)
- ✅ Zonas de envío: Chile exprés ($9.990, gratis >$100k)
- ✅ SEO meta tags, OpenGraph y Canonical URLs
- ✅ Productos de ejemplo con categorías
- ✅ Carrito AJAX y checkout funcional
- ✅ Menús principal y footer asignados

## 🎯 Próximos Pasos Principales

1. **Integrar Plataforma de Pago Real**
   - Ver `PLATAFORMAS_PAGO.md` para recomendaciones
   - **Recomendación:** Transbank (pasarela oficial chilena)
   - Instalar plugin WooCommerce Transbank Plus

2. **Agregar Imágenes Reales**
   - Subir imágenes de productos en WordPress admin
   - Optimizar para web (JPG/WebP)

3. **Configurar SSL/HTTPS en Producción**
   - Necesario antes de procesar pagos
   - Let's Encrypt recomendado

## 🛠️ Setup Rápido

```bash
# 1. Levantar contenedores
docker compose up -d

# 2. Instalar y compilar Sass
npm install
npm run build

# 3. Configurar tienda (crea productos, categorías, menus)
docker compose exec wordpress php /var/www/html/wp-content/themes/raw-apparel-store/tools/setup-store.php

# 4. Configurar backend (payment, shipping, policies)
docker compose exec wordpress php /var/www/html/wp-content/themes/raw-apparel-store/tools/setup-backend.php

# 5. Acceder
# WordPress: http://localhost:8080
# Admin: http://localhost:8080/wp-admin
```

## 📁 Estructura Proyecto

```
raw-apparel-store/
├── header.php              # Encabezado + menú principal
├── footer.php              # Pie + menú footer
├── front-page.php          # Página de inicio (hero + destacados)
├── page.php                # Páginas genéricas
├── single-product.php      # Página individual producto
├── archive-product.php     # Listado de productos/categorías
├── functions.php           # Hooks, SEO meta tags, utilidades
├── style.css               # Meta tema (importa main.css)
├── woocommerce.php         # Fallback WooCommerce
├── assets/
│   ├── css/main.css        # CSS compilado (no editar)
│   ├── js/main.js          # JS tema (menú mobile, AJAX)
│   └── scss/               # Fuentes Sass
│       ├── abstract/       # Variables y mixins
│       ├── base/           # Reset, tipografía, utilities
│       ├── components/     # Header, footer, botones, producto
│       ├── layout/         # Hero, secciones, grid
│       └── pages/          # Estilos específicos página
├── tools/
│   ├── setup-store.php     # Crea productos, categorías, menús
│   └── setup-backend.php   # Configura pagos, envíos, políticas
├── docker-compose.yml      # WordPress + MySQL
├── package.json            # Build script Sass
├── PLATAFORMAS_PAGO.md     # Guía integración pagos
└── README.md               # Este archivo
```

## 🎨 Personalización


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
