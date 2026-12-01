---
title: laravel-modules
weight: 4
---

Con [nwidart/laravel-modules](https://github.com/nWidart/laravel-modules) y el auto-descubrimiento de migraciones activado, los módulos activos registran sus carpetas de migraciones en el migrador de Laravel.

El instalador y el actualizador leen esas rutas:

- El resumen del actualizador cuenta las migraciones pendientes de la aplicación **y** de los módulos.
- Las migraciones se ejecutan con el comando `migrate` estándar, que ya incluye las rutas de los módulos.

Lo mismo vale para cualquier paquete que registre migraciones con `loadMigrationsFrom()`.
