---
title: Changelog
weight: 6
---

Los cambios de cada versión están en el [CHANGELOG](https://github.com/wikigods/LaravelInstaller/blob/master/CHANGELOG.md) del repositorio.

## 1.0.0 - 2026-12-01

Primera versión de `wikigods/laravel-installer`: reescritura del paquete original para Laravel 10–13 con PHP 8.3+.

- Estructura de `spatie/laravel-package-tools`: vistas, traducciones y assets funcionan sin publicar nada.
- Corregidos los fallos que impedían terminar la instalación: vistas `database-confirm` inexistentes, página final con variables indefinidas y sesión perdida tras `key:generate`.
- Correcciones de [seguridad](seguridad.md): instalador reabierto tras un despliegue, errores de base de datos visibles, contraseñas guardadas en la sesión, sondeo de red y ejecuciones simultáneas.
- Nuevas opciones: `token`, `detectExisting`, `classicEditor`, `database.drivers` y `database.seed`.
- Traducción completa al español y tests para Laravel 10, 11, 12 y 13.
