# Laravel Installer

[![Latest Version on Packagist](https://img.shields.io/packagist/v/wikigods/laravel-installer.svg?style=flat-square)](https://packagist.org/packages/wikigods/laravel-installer)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)
[![Tests](https://img.shields.io/github/actions/workflow/status/wikigods/LaravelInstaller/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/wikigods/LaravelInstaller/actions/workflows/tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/wikigods/laravel-installer.svg?style=flat-square)](https://packagist.org/packages/wikigods/laravel-installer)

> **Créditos.** Este paquete es un fork reescrito de
> [LaravelInstaller](https://github.com/rashidlaasri/LaravelInstaller), creado por
> **[Rachid Laasri](https://github.com/rashidlaasri)** y **[Jeremy Kenedy](https://github.com/jeremykenedy)**,
> con el trabajo de [sus colaboradores](https://github.com/rashidlaasri/LaravelInstaller/graphs/contributors).
> La idea, el flujo del asistente, el diseño y las traducciones vienen de su proyecto.
> Esta versión lo actualiza a Laravel 10–13 y corrige sus fallos y problemas de seguridad.

| **Laravel** | **PHP** | **laravel-installer** |
|---|---|---|
| 10.x – 13.x | 8.3+ | ^1.0 |

> Laravel 10 y 11 ya no reciben parches de seguridad: se soportan para facilitar la
> transición, pero se recomienda Laravel 12 o 13.

[![Laravel Web Installer](https://github.com/rashidlaasri/LaravelInstaller/assets/36804104/5fea5ade-7c97-43bb-b6a9-89cd8d2a0bdf)](https://wikigods.github.io/LaravelInstaller/)

Instalador web para aplicaciones Laravel. Guía a quien instala la aplicación paso a paso,
sin consola:

1. Bienvenida
2. Requisitos del servidor (versión de PHP, extensiones, módulos de Apache)
3. Permisos de carpetas
4. Configuración del `.env` (asistente con formulario o editor de texto)
5. Migraciones y seeders
6. Final: genera la `APP_KEY` y marca la aplicación como instalada

Incluye también un **actualizador** web (`/update`) que ejecuta las migraciones pendientes.

## Instalación

```bash
composer require wikigods/laravel-installer
```

El service provider se registra solo. Abre `https://tu-app.test/install`.

No hace falta publicar nada. Si quieres modificar la configuración, las vistas, las
traducciones o los assets:

```bash
php artisan vendor:publish --tag=installer-config
php artisan vendor:publish --tag=installer-views
php artisan vendor:publish --tag=installer-translations
php artisan vendor:publish --tag=installer-assets
```

## Seguridad

En un servidor público, protege el instalador con un token:

```dotenv
INSTALLER_TOKEN=un-valor-largo-y-aleatorio
```

y abre `https://tu-app.test/install?token=un-valor-largo-y-aleatorio`.

Lee la [página de seguridad](https://wikigods.github.io/LaravelInstaller/v1/seguridad.html):
lista los fallos de seguridad corregidos respecto al paquete original y cómo desplegar el
instalador sin riesgos. Para reportar una vulnerabilidad, mira [SECURITY.md](SECURITY.md).

## Actualizador

Desactivado por defecto. Actívalo en el `.env`:

```dotenv
INSTALLER_UPDATER_ENABLED=true
```

Exige un usuario autenticado con el Gate configurado en `installer.updaterPermission`
(por defecto `p_admin.installer-updates.index`):

```php
use Illuminate\Support\Facades\Gate;

Gate::define('p_admin.installer-updates.index', fn ($user) => $user->is_admin);
```

## Documentación

Toda la documentación está en **https://wikigods.github.io/LaravelInstaller/**:
configuración, variables de entorno propias, eventos, vistas y traducciones,
`nwidart/laravel-modules` y cómo migrar desde `rachidlaasri/laravel-installer`.

## Migrar desde `rachidlaasri/laravel-installer`

```bash
composer remove rachidlaasri/laravel-installer
composer require wikigods/laravel-installer
```

Cambia los `use RachidLaasri\LaravelInstaller\...` por `Wikigods\LaravelInstaller\...` y
revisa la [guía de migración](https://wikigods.github.io/LaravelInstaller/v1/avanzado/migrar-desde-rachidlaasri.html).

## Tests

```bash
composer test
```

## Changelog

Los cambios de cada versión están en el [CHANGELOG](CHANGELOG.md).

## Créditos

- [Rachid Laasri](https://github.com/rashidlaasri): autor original
- [Jeremy Kenedy](https://github.com/jeremykenedy): autor original
- [Colaboradores del proyecto original](https://github.com/rashidlaasri/LaravelInstaller/graphs/contributors)
- [Wikigods](https://github.com/wikigods): mantenimiento y reescritura 1.x
- [Todos los colaboradores](https://github.com/wikigods/LaravelInstaller/graphs/contributors)

## Licencia

Licencia MIT. Se mantiene el aviso de copyright de los autores originales. Mira [LICENSE.md](LICENSE.md).
