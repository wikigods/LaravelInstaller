---
title: Preguntas y problemas
weight: 8
---

## `/install` responde 404

La aplicación ya está instalada: existe `storage/installed`, o tiene `APP_KEY` y migraciones ejecutadas (`installer.detectExisting`). Para volver a instalar en un entorno de pruebas, borra `storage/installed` y la base de datos, o desactiva `detectExisting`.

## `/install` responde 403

Hay un `INSTALLER_TOKEN` configurado. Abre `/install?token=<valor>`.

## El instalador se ve sin estilos

Las hojas de estilo se sirven desde `/installer-assets/...`. Comprueba que esa ruta no la bloquee el servidor web. También puedes publicarlas: `php artisan vendor:publish --tag=installer-assets`.

## «No se pudo conectar a la base de datos»

El asistente prueba la conexión con los datos del formulario antes de guardar el `.env`. Revisa host, puerto, usuario y contraseña, y que la base de datos exista. Con SQLite, el nombre es la ruta del archivo; la carpeta debe existir y el archivo se crea en el paso de base de datos.

## El paso de base de datos falla

Con `APP_DEBUG=false` solo se muestra un mensaje genérico. El detalle está en `storage/logs/laravel.log`. Un caso habitual: el `DatabaseSeeder` usa factories y Faker no está instalado en producción (`composer install --no-dev`). Desactiva los seeders con `installer.database.seed.install = false` o no uses factories en ellos.

## «Ya hay una instalación o actualización en curso»

Otra petición está ejecutando las migraciones. Espera a que termine. Si el proceso murió, el bloqueo se libera solo.

## Los permisos fallan en Windows

En Windows `fileperms()` devuelve `0777` para las carpetas con permiso de escritura, así que el paso de permisos solo falla si la carpeta no existe.

## El asistente cambió valores de mi `.env`

El asistente escribe las claves que pregunta y conserva el resto: la `APP_KEY`, los valores que no aparecen en el formulario (`SESSION_LIFETIME`, `MAIL_FROM_ADDRESS`…) y cualquier variable propia de tu aplicación.
