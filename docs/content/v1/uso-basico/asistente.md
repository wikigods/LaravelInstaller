---
title: Pasos del asistente
weight: 1
---

El instalador está en `/install`. Cada paso enlaza con el siguiente; los iconos de la parte superior permiten volver a los pasos anteriores.

## 1. Bienvenida

`/install` — ruta `LaravelInstaller::welcome`.

## 2. Requisitos

`/install/requirements` — ruta `LaravelInstaller::requirements`.

Comprueba la versión de PHP (`installer.core.minPhpVersion`), las extensiones y los módulos de Apache de `installer.requirements`. El botón para continuar solo aparece si se cumple todo.

## 3. Permisos

`/install/permissions` — ruta `LaravelInstaller::permissions`.

Comprueba que cada carpeta de `installer.permissions` exista y tenga al menos el permiso indicado.

## 4. Entorno

`/install/environment` — ruta `LaravelInstaller::environment`.

Elige entre el [asistente con formulario](entorno.md) o el editor de texto del `.env`.

## 5. Base de datos

`/install/database` — ruta `LaravelInstaller::database`.

Página de confirmación. Al enviar el formulario se ejecutan las [migraciones](base-de-datos.md).

## 6. Final

La respuesta del paso anterior muestra:

- La salida de las migraciones y los seeders.
- La salida de `key:generate` y de `vendor:publish` (si están activados en `installer.final`).
- La línea escrita en `storage/installed`.

Desde ese momento `/install` deja de estar disponible.
