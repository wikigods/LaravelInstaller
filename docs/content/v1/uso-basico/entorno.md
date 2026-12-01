---
title: Configurar el entorno
weight: 2
---

El paso de entorno escribe el `.env`. Si no existe, se crea a partir de `.env.example`.

## Asistente con formulario

`/install/environment/wizard`. El formulario tiene tres pestañas:

| Pestaña | Campos |
|---|---|
| Entorno | Nombre, entorno (`local`, `development`, `qa`, `production` u otro), depuración, nivel de log y URL |
| Base de datos | Driver, host, puerto, base de datos, usuario y contraseña |
| Aplicación | Broadcast, caché, sesión, colas, Redis, correo, Pusher y tus [variables propias](../avanzado/variables-personalizadas.md) |

Al enviarlo:

1. Se validan los campos con `installer.environment.form.rules`. Si hay errores, el formulario vuelve con los valores escritos (salvo las contraseñas) y abre la pestaña del primer error.
2. Se prueba la conexión a la base de datos con los datos del formulario, en una conexión temporal.
3. Se escribe el `.env` y se lanza el evento `EnvironmentSaved`.
4. Se pasa a la confirmación de base de datos.

El asistente usa los nombres de variable de cada versión de Laravel: `CACHE_STORE`, `BROADCAST_CONNECTION` y `MAIL_SCHEME` en Laravel 11+; `CACHE_DRIVER`, `BROADCAST_DRIVER` y `MAIL_ENCRYPTION` en Laravel 10.

Se conservan la `APP_KEY` existente, el valor actual de las claves que el formulario no pregunta y cualquier otra variable del `.env`.

## Editor clásico

`/install/environment/classic`. Un área de texto con el `.env` completo. Se desactiva con `installer.classicEditor = false`.

> [!CAUTION]
> El editor clásico muestra el `.env` a quien abra el instalador. Úsalo solo con un `INSTALLER_TOKEN` o en un entorno controlado. Mira [Seguridad](../seguridad.md).
