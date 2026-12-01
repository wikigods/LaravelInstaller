---
title: Actualizador
weight: 4
---

El actualizador (`/update`) ejecuta las migraciones pendientes de una aplicación ya instalada. Sirve, por ejemplo, para que un cliente aplique una nueva versión subiendo los archivos.

## Activarlo

Está desactivado por defecto:

```dotenv
INSTALLER_UPDATER_ENABLED=true
```

Exige un usuario autenticado que cumpla el Gate de `installer.updaterPermission` (por defecto `p_admin.installer-updates.index`). Defínelo en tu aplicación, por ejemplo en `AppServiceProvider`:

```php
use Illuminate\Support\Facades\Gate;

public function boot(): void
{
    Gate::define('p_admin.installer-updates.index', fn ($user) => $user->is_admin);
}
```

`is_admin` es solo un ejemplo: usa un campo o una regla que exista en tu aplicación. El paquete no incluye un sistema de roles. La aplicación necesita una ruta `login` para redirigir a los invitados.

## Pasos

| Ruta | Nombre | |
|---|---|---|
| `GET /update` | `LaravelUpdater::welcome` | Bienvenida |
| `GET /update/overview` | `LaravelUpdater::overview` | Número de migraciones pendientes |
| `GET /update/database` | `LaravelUpdater::database` | Confirmación |
| `POST /update/database` | `LaravelUpdater::databaseRun` | Ejecuta `migrate` y muestra el resultado |

Si no hay migraciones pendientes, las páginas responden 404. Si la aplicación no está instalada, redirigen al instalador.

Los seeders no se ejecutan al actualizar. Actívalos con `installer.database.seed.update = true` solo si son idempotentes.

> [!TIP]
> Haz una copia de seguridad de la base de datos antes de actualizar.
