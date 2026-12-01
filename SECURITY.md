# Política de seguridad

## Versiones con soporte

| Versión | Laravel | PHP | Parches de seguridad |
|---|---|---|---|
| 1.x | 10, 11, 12, 13 | 8.3+ | :white_check_mark: |
| 4.x y anteriores (`rachidlaasri/laravel-installer`) | 5.5 – 9 | 7.0+ | :x: |

Laravel 10 y 11 ya no reciben parches de seguridad del equipo de Laravel. El paquete los
sigue soportando, pero actualiza la aplicación a Laravel 12 o 13.

## Reportar una vulnerabilidad

**No abras un issue público.** Usa el
[reporte privado de vulnerabilidades de GitHub](https://github.com/wikigods/LaravelInstaller/security/advisories/new)
o escribe a wikigods@gmail.com con los pasos para reproducirla.

Recibirás respuesta en un máximo de 7 días. Las vulnerabilidades corregidas se listan en la
sección `Seguridad` del [CHANGELOG](CHANGELOG.md).

## Usar el instalador de forma segura

Un instalador web puede escribir el `.env` y ejecutar migraciones, así que:

- En servidores públicos, define `INSTALLER_TOKEN` en el `.env` y abre `/install?token=...`.
- Deja activado `installer.detectExisting` y conserva `storage/installed` entre despliegues.
- Desactiva el editor clásico (`installer.classicEditor = false`) si no lo necesitas.
- Mantén el actualizador desactivado (`INSTALLER_UPDATER_ENABLED=false`) si no lo usas, y protégelo con un Gate.
- Si no necesitas el actualizador, quita el paquete (`composer remove wikigods/laravel-installer`) cuando la aplicación esté instalada.

Detalle: https://wikigods.github.io/LaravelInstaller/v1/seguridad.html
