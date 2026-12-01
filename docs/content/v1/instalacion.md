---
title: Instalación
weight: 3
---

```bash
composer require wikigods/laravel-installer
```

El service provider se registra solo (auto-discovery). Abre `/install` en el navegador.

## Publicar archivos (opcional)

Nada es obligatorio: la configuración, las vistas, las traducciones y los assets se cargan desde el paquete.

```bash
php artisan vendor:publish --tag=installer-config        # config/installer.php
php artisan vendor:publish --tag=installer-views         # resources/views/vendor/installer
php artisan vendor:publish --tag=installer-translations  # lang/vendor/installer
php artisan vendor:publish --tag=installer-assets        # public/vendor/installer
```

Cuando los assets están publicados se usan desde `public/vendor/installer`; si no, el paquete los sirve en `/installer-assets/...`.

## Distribuir la aplicación

Para que otra persona instale tu aplicación con el asistente:

1. Incluye la carpeta `vendor/` (o pide que ejecuten `composer install --no-dev`).
2. Incluye `.env.example`. El asistente crea el `.env` a partir de él y genera la `APP_KEY` si falta.
3. No incluyas `storage/installed`: es el archivo que marca la aplicación como instalada.
4. Define `INSTALLER_TOKEN`, o pide que lo definan, antes de publicar el sitio. Mira [Seguridad](seguridad.md).

> [!TIP]
> En servidores sin acceso a la consola: sube los archivos, apunta el dominio a `public/` y abre `/install`.
