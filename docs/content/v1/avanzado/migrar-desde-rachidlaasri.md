---
title: Migrar desde rachidlaasri
weight: 5
---

Guía para pasar de `rachidlaasri/laravel-installer` (o de `wikigods/laravel-installer` 4.x) a la 1.x.

## 1. Cambiar el paquete

```bash
composer remove rachidlaasri/laravel-installer
composer require wikigods/laravel-installer
```

## 2. Namespaces

| Antes | Ahora |
|---|---|
| `RachidLaasri\LaravelInstaller\Providers\LaravelInstallerServiceProvider` | `Wikigods\LaravelInstaller\LaravelInstallerServiceProvider` |
| `...\Middleware\canInstall` / `canUpdate` | `...\Http\Middleware\CanInstall` / `CanUpdate` |
| `...\Controllers\*` | `...\Http\Controllers\*` |
| `...\Helpers\*` | `...\Support\*` (y `Support\Concerns\MigrationsHelper`) |
| `...\Events\*` | `Wikigods\LaravelInstaller\Events\*` (sin cambios de nombre) |

Si registraste el service provider a mano en `config/app.php` o `bootstrap/providers.php`, quítalo: se registra solo.

## 3. Archivos publicados

| Antes | Ahora |
|---|---|
| `config/installer.php` | Sigue funcionando. Compara con el nuevo para añadir `token`, `detectExisting`, `classicEditor` y `database` |
| `resources/views/vendor/installer` | Siguen sobrescribiendo las del paquete. Republica (`--tag=installer-views`) o borra las que no hayas cambiado: las antiguas usan variables que ya no existen (`$finalEnvFile`) |
| `lang/{locale}/installer_messages.php` | Muévelos a `lang/vendor/installer/{locale}/` y usa `trans('installer::installer_messages...')` |
| `public/installer` | Bórrala. Los assets ahora se sirven desde el paquete o desde `public/vendor/installer` |

## 4. Cambios de comportamiento

- Las páginas finales las devuelve el POST de base de datos. Ya no existen `GET /install/final` ni `GET /update/final`.
- El actualizador ya no ejecuta `db:seed` (actívalo con `database.seed.update`).
- `installedAlreadyAction = route` usa `installed.redirectOptions.route.data` para el mensaje.
- Los grupos de middleware `install` y `update` siguen registrados para compatibilidad.
- Carpetas de idioma renombradas: `gr` → `el`, `pt-br` → `pt_BR`, `zh-CN` → `zh_CN`, `zh-TW` → `zh_TW`.

## 5. Revisar la seguridad

Lee [Seguridad](../seguridad.md): el paquete original tenía fallos que afectan a aplicaciones en producción.
