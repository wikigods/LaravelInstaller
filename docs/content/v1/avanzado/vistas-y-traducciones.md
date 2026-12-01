---
title: Vistas, traducciones y assets
weight: 3
---

## Vistas

Las vistas usan el namespace `installer::` (`installer::welcome`, `installer::layouts.master`…). Para modificarlas:

```bash
php artisan vendor:publish --tag=installer-views
```

Se copian a `resources/views/vendor/installer` y Laravel las usa en lugar de las del paquete. Copia solo las que cambies: las demás siguen viniendo del paquete y recibirán las correcciones de futuras versiones.

| Vista | Página |
|---|---|
| `welcome` | Bienvenida |
| `requirements` | Requisitos |
| `permissions` | Permisos |
| `environment`, `environment-wizard`, `environment-classic` | Entorno |
| `database-confirm` | Confirmación de base de datos |
| `finished` | Final |
| `update/*` | Actualizador |
| `layouts/master`, `layouts/master-update` | Plantillas |
| `partials/*` | Mensajes, campos del formulario y script de alertas |

## Traducciones

El instalador usa el idioma de la aplicación (`APP_LOCALE`). Incluye árabe, alemán, griego, inglés, español, estonio, persa, francés, indonesio, italiano, neerlandés, polaco, portugués, portugués de Brasil, rumano, ruso, tailandés, turco y chino simplificado y tradicional. Las frases que falten en un idioma se muestran en inglés.

```bash
php artisan vendor:publish --tag=installer-translations
```

Se copian a `lang/vendor/installer/{locale}/installer_messages.php`. En las vistas: `trans('installer::installer_messages.welcome.title')`.

## Assets

CSS, fuentes e imágenes. Sin publicar, el paquete los sirve en `/installer-assets/{ruta}`. Para servirlos desde `public/`:

```bash
php artisan vendor:publish --tag=installer-assets
```

Se copian a `public/vendor/installer` y el helper `installer_asset()` los usa automáticamente. Los archivos Sass originales están en `resources/sass` del paquete.
