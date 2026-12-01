---
title: Introducción
weight: 1
---

`wikigods/laravel-installer` es un instalador web para aplicaciones Laravel 10, 11, 12 y 13. Quien recibe tu aplicación la instala desde el navegador, sin usar la consola: comprueba el servidor, configura el `.env`, ejecuta las migraciones y deja la aplicación lista.

```bash
composer require wikigods/laravel-installer
```

Después abre `https://tu-app.test/install`.

> [!NOTE]
> Este paquete es un fork reescrito de [LaravelInstaller](https://github.com/rashidlaasri/LaravelInstaller), creado por **Rachid Laasri** y **Jeremy Kenedy**. La idea, el flujo del asistente, el diseño y las traducciones son de su proyecto y de [sus colaboradores](https://github.com/rashidlaasri/LaravelInstaller/graphs/contributors). Mira la página de [créditos](creditos.md).

## Qué hace

| Paso | Ruta | |
|---|---|---|
| Bienvenida | `/install` | Portada del asistente |
| Requisitos | `/install/requirements` | Versión de PHP, extensiones y módulos de Apache |
| Permisos | `/install/permissions` | Permisos de `storage/` y `bootstrap/cache/` |
| Entorno | `/install/environment` | El `.env`, con un [formulario](uso-basico/entorno.md) o con un editor de texto |
| Base de datos | `/install/database` | [Migraciones y seeders](uso-basico/base-de-datos.md), tras confirmar |
| Final | (respuesta del paso anterior) | `key:generate` y marca la aplicación como instalada |

Y un [actualizador](uso-basico/actualizador.md) en `/update` que ejecuta las migraciones pendientes de una aplicación ya instalada.

## Por qué un fork

El paquete original dejó de recibir cambios en 2020. Esta versión:

- Soporta Laravel 10–13 con PHP 8.3+.
- Sigue la estructura de [spatie/laravel-package-tools](https://github.com/spatie/laravel-package-tools): funciona sin publicar nada.
- Corrige los fallos que impedían terminar la instalación.
- Corrige varios problemas de seguridad, documentados en [Seguridad](seguridad.md).

Mantiene el mismo flujo, las rutas, los nombres de ruta, los eventos y la configuración, así que [migrar](avanzado/migrar-desde-rachidlaasri.md) es sencillo.
