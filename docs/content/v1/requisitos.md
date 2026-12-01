---
title: Requisitos
weight: 2
---

| | Versión |
|---|---|
| PHP | 8.3 o superior |
| Laravel | 10.x, 11.x, 12.x o 13.x |

> [!WARNING]
> Laravel 10 y 11 ya no reciben parches de seguridad. El paquete los soporta para facilitar la transición, pero actualiza la aplicación a Laravel 12 o 13. Composer 2.9+ se niega por defecto a instalar versiones con avisos de seguridad abiertos, así que en un proyecto Laravel 10 u 11 `composer require` puede fallar hasta que actualices el framework.

El servidor donde se instala la aplicación necesita lo que pide Laravel. El paso de **requisitos** del asistente lo comprueba con la lista de `installer.requirements`:

```php
'requirements' => [
    'php' => ['ctype', 'curl', 'dom', 'fileinfo', 'filter', 'hash', 'mbstring',
              'openssl', 'pcre', 'pdo', 'session', 'tokenizer', 'xml'],
    'apache' => ['mod_rewrite'],
],
```

Los módulos de Apache solo se comprueban cuando PHP se ejecuta como módulo de Apache (`apache_get_modules()` existe). La versión mínima de PHP que se exige a la aplicación se cambia en `installer.core.minPhpVersion`.

Añade la extensión PDO de tu base de datos (`pdo_mysql`, `pdo_pgsql`, `pdo_sqlite`…) si quieres que también se compruebe.
