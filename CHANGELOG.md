# Changelog

Todos los cambios importantes del paquete se documentan en este archivo.

El formato sigue [Keep a Changelog](https://keepachangelog.com/es-ES/1.0.0/)
y el proyecto usa [Versionado Semántico](https://semver.org/lang/es/).

## Next

## 1.0.0 - 2026-12-01

Primera versión de `wikigods/laravel-installer`, reescrita a partir de
[LaravelInstaller](https://github.com/rashidlaasri/LaravelInstaller) de Rachid Laasri y
Jeremy Kenedy. Mantiene el mismo flujo del instalador y del actualizador, las rutas, los
nombres de ruta, los eventos y las claves de configuración.

### Añadido

- Soporte para Laravel 10, 11, 12 y 13 con PHP 8.3 o superior.
- Estructura de carpetas de `spatie/laravel-package-tools` (`config/`, `resources/`, `routes/`, `src/`).
- Vistas, traducciones y assets se cargan desde el paquete: no hay que publicar nada para abrir el instalador.
- Páginas de confirmación de base de datos del instalador y del actualizador (`database-confirm`).
- `INSTALLER_TOKEN` (`installer.token`) para exigir `?token=` antes de usar `/install`.
- `installer.detectExisting`: una aplicación con `APP_KEY` y migraciones ejecutadas cuenta como instalada aunque falte `storage/installed`.
- `installer.classicEditor` para desactivar el editor de texto del `.env`.
- `installer.database.drivers` para limitar los drivers que ofrece el asistente.
- `installer.database.seed.install` y `installer.database.seed.update` para decidir cuándo se ejecuta `db:seed`.
- Si el `.env` no tiene `APP_KEY`, se genera una para que el instalador pueda abrirse en una copia nueva.
- Las rutas de migraciones de `nwidart/laravel-modules` se tienen en cuenta en el actualizador.
- Variables de entorno propias en el asistente (`installer.environment.custom_variables`).
- Traducción completa al español.
- Tests (PHPUnit + Testbench) y matriz de GitHub Actions para Laravel 10–13.
- Sitio de documentación: https://wikigods.github.io/LaravelInstaller/

### Cambiado

- Namespace del service provider: `Wikigods\LaravelInstaller\LaravelInstallerServiceProvider`.
- Controladores y middleware pasan a `Http\`; los helpers a `Support\`. Los middleware se llaman `CanInstall` y `CanUpdate`.
- Las vistas usan el namespace `installer::` y las traducciones la clave `installer::installer_messages`.
- Carpetas de idioma con los nombres de Laravel: `gr` → `el`, `pt-br` → `pt_BR`, `zh-CN` → `zh_CN`, `zh-TW` → `zh_TW`.
- Tags de publicación: `installer-config`, `installer-views`, `installer-translations` e `installer-assets`.
- Los assets publicados van a `public/vendor/installer`.
- Las páginas finales las devuelve el POST que ejecuta las migraciones; ya no existen `GET /install/final` ni `GET /update/final`.
- El asistente conserva la `APP_KEY` existente y el valor actual de las claves que no pregunta (`SESSION_LIFETIME`, `MAIL_FROM_ADDRESS`…).
- Los requisitos de PHP por defecto son los del servidor de Laravel; la versión mínima por defecto es 8.3.
- Los campos de Redis, correo y Pusher son opcionales. `APP_DEBUG` es `false` por defecto.
- El actualizador ya no ejecuta `db:seed` por defecto.

### Corregido

- `/install/database` y `/update/database` daban error 500: sus vistas no existían.
- La página final usaba la variable `$finalEnvFile`, que no existía, y fallaba.
- La página final del actualizador leía un valor de sesión que nunca se guardaba.
- La página final devolvía 404 después de `key:generate`: la clave nueva no podía descifrar la cookie de sesión.
- El asistente perdía todos los valores tras un error de validación y mostraba el error de `app_name` bajo el campo del entorno.
- La prueba de conexión lanzaba un `TypeError` con una conexión que no existe en `config/database.php` y reemplazaba toda la configuración `database`.
- Los errores de `key:generate` y `vendor:publish` se perdían sin avisar.
- `installedAlreadyAction = route` leía la clave `message`, que no existe en la configuración.
- Deprecación de PHP 8.4: parámetro nullable implícito en `RequirementsChecker::checkPHPversion()`.
- Warning de `fileperms()` cuando una carpeta revisada no existe.
- Error de JavaScript en todas las páginas sin errores de validación (`close_alert` era null).
- El actualizador fallaba si la tabla de migraciones se configura como array (Laravel 11+) o todavía no existe.
- El editor clásico quitaba el salto de línea final del `.env`.

### Seguridad

- **Actualizador sin autenticación** (corregido en el último commit de 4.x, documentado aquí): `/update` ejecutaba migraciones y seeders para cualquier visitante. Ahora exige `auth` y el Gate `updaterPermission`.
- **Migraciones por GET** (corregido en el último commit de 4.x): un enlace o una imagen podía ejecutar las migraciones sin protección CSRF. Ahora solo se ejecutan con un formulario POST.
- **El `.env` aparecía en la página final** (corregido en el último commit de 4.x): se mostraba completo, con contraseñas.
- **Instalador reabierto tras un despliegue**: `storage/installed` está en `.gitignore`, así que un despliegue nuevo volvía a abrir `/install` y su editor del `.env` al público. Se corrige con `detectExisting` y el `INSTALLER_TOKEN` opcional.
- **Errores de base de datos visibles**: los mensajes de excepción y la salida de Artisan solo se muestran con `APP_DEBUG=true`; siempre se guardan en el log.
- **Sondeo de red desde el asistente**: solo se aceptan drivers permitidos y configurados, la prueba de conexión tiene un tiempo máximo de 5 s y las rutas POST tienen límite de peticiones.
- **Contraseñas guardadas en la sesión** tras un error de validación: los campos secretos ya no se guardan.
- **Instalaciones simultáneas**: un bloqueo de archivo impide que dos instalaciones o actualizaciones se ejecuten a la vez.
- `installedAlreadyAction = dump` solo hace el volcado con `APP_DEBUG=true`.

Más detalle en [SECURITY.md](SECURITY.md) y en la [página de seguridad](https://wikigods.github.io/LaravelInstaller/v1/seguridad.html) de la documentación.
