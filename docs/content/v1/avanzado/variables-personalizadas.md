---
title: Variables propias
weight: 1
---

Añade variables de tu aplicación al asistente en `installer.environment.custom_variables`. Aparecen al final de la pestaña **Aplicación** y se escriben en el `.env`.

```php
'environment' => [
    'custom_variables' => [
        'ALLOW_SUBSCRIBE' => [
            'label' => 'Permitir suscripciones',
            'type' => 'boolean',
            'default' => 'false',
        ],
        'STRIPE_SECRET' => [
            'label' => 'Clave secreta de Stripe',
            'type' => 'password',
            'rules' => 'nullable|string|starts_with:sk_',
        ],
        'MAX_UPLOAD_MB' => [
            'label' => 'Tamaño máximo de subida (MB)',
            'type' => 'number',
            'default' => 10,
        ],
    ],
],
```

| Opción | |
|---|---|
| `label` | Texto del campo. Por defecto, la clave |
| `type` | `text`, `password`, `number` o `boolean`. Otro valor se trata como `text` |
| `default` | Valor inicial si la variable no está en el `.env` |
| `rules` | Reglas de validación. Por defecto: `required\|in:true,false` (boolean), `nullable\|numeric` (number) y `nullable\|string\|max:4096` (resto) |

Reglas de las claves:

- Mayúsculas, números y guion bajo, empezando por letra o guion bajo (`/^[A-Z_][A-Z0-9_]*$/`).
- No pueden ser claves que ya escribe el asistente (`APP_NAME`, `DB_HOST`…). Esas definiciones se ignoran.

El formulario muestra el valor actual del `.env`. Los campos `password` nunca se rellenan: si se dejan vacíos, se conserva el valor guardado.
