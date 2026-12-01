---
title: Seguridad
weight: 5
---

Un instalador web puede escribir el `.env` y ejecutar migraciones. Mientras la aplicación no está instalada, cualquiera que abra `/install` puede usarlo. Esta página explica cómo desplegarlo sin riesgos y qué fallos de seguridad del paquete original se corrigieron.

Para reportar una vulnerabilidad, mira [SECURITY.md](https://github.com/wikigods/LaravelInstaller/blob/master/SECURITY.md). No abras un issue público.

## Recomendaciones

1. **Usa un token en servidores públicos.** Con `INSTALLER_TOKEN` en el `.env`, cada página de `/install` responde 403 hasta que se abra `/install?token=<valor>` (una vez por sesión):

   ```dotenv
   INSTALLER_TOKEN=un-valor-largo-y-aleatorio
   ```

2. **Conserva `storage/installed` entre despliegues** y deja `installer.detectExisting` en `true`.
3. **Desactiva el editor clásico** (`installer.classicEditor = false`) si no lo necesitas: muestra y escribe el `.env` completo.
4. **Mantén el actualizador desactivado** si no lo usas (`INSTALLER_UPDATER_ENABLED=false`) y protégelo con un Gate que solo cumplan los administradores.
5. **Instala con `APP_DEBUG=false` en producción.** Con `APP_DEBUG=true` el instalador muestra el detalle de los errores de base de datos.
6. Si no vas a usar el actualizador, **quita el paquete** cuando la aplicación esté instalada: `composer remove wikigods/laravel-installer`.

> [!WARNING]
> Laravel 10 y 11 ya no reciben parches de seguridad. Actualiza la aplicación a Laravel 12 o 13.

## Fallos corregidos

### Corregidos en el último commit de 4.x

Estos fallos existían en `rachidlaasri/laravel-installer`. Si sigues usando el paquete original, te afectan.

| | Fallo | Impacto | Corrección |
|---|---|---|---|
| S1 | `/update` no exigía autenticación | Cualquier visitante podía ejecutar migraciones y seeders | `auth` + Gate `updaterPermission` |
| S2 | Las migraciones se ejecutaban con un GET | Un enlace o una imagen en otra web podía ejecutarlas (CSRF) | Página de confirmación y formulario POST con token CSRF |
| S3 | La página final mostraba el `.env` completo | Contraseñas de base de datos, correo y claves visibles | Eliminado de la página |

### Corregidos en 1.0.0

| | Fallo | Impacto | Corrección |
|---|---|---|---|
| S4 | El editor clásico muestra y escribe el `.env` mientras la aplicación no está instalada | Fuga de credenciales y toma de control de la aplicación | Se combina con S5; opción `classicEditor` para desactivarlo |
| S5 | «Instalado» dependía solo de `storage/installed`, que está en `.gitignore` | Un despliegue nuevo (git clone) volvía a abrir el instalador al público, con un `.env` real | `detectExisting`: con `APP_KEY` y migraciones ejecutadas, la aplicación cuenta como instalada; `INSTALLER_TOKEN` opcional |
| S6 | La prueba de conexión aceptaba cualquier host, puerto y driver | Escaneo de la red interna del servidor (SSRF) | Solo drivers permitidos y configurados, tiempo máximo de 5 s y límite de peticiones en las rutas POST |
| S7 | Los mensajes de excepción y la salida de Artisan se mostraban al visitante | Revela rutas, usuarios y estructura de la base de datos | Solo con `APP_DEBUG=true`; siempre se guardan en el log |
| S8 | Las contraseñas del formulario se guardaban en la sesión tras un error de validación | Contraseñas en los archivos de sesión del servidor | Los campos secretos no se guardan |
| S9 | `installedAlreadyAction = dump` usaba `dd()` también en producción | Volcado de datos internos | Solo con `APP_DEBUG=true`; si no, 404 |
| S10 | Dos instalaciones o actualizaciones podían ejecutarse a la vez | Migraciones duplicadas o a medias | Bloqueo de archivo en `storage/framework/installer.lock` |

### A tener en cuenta

- El evento `EnvironmentSaved` recibe la petición completa, contraseñas incluidas. No la guardes en logs desde tus listeners.
- La hoja de estilos del instalador carga la fuente Roboto desde Google Fonts. Si eso es un problema de privacidad, [publica las vistas y los assets](avanzado/vistas-y-traducciones.md) y quita la importación.
