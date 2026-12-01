---
title: Eventos
weight: 2
---

| Evento | Cuándo |
|---|---|
| `Wikigods\LaravelInstaller\Events\EnvironmentSaved` | Después de guardar el `.env` (asistente o editor clásico) |
| `Wikigods\LaravelInstaller\Events\LaravelInstallerFinished` | Al terminar la instalación, antes de mostrar la página final |

```php
use Illuminate\Support\Facades\Event;
use Wikigods\LaravelInstaller\Events\EnvironmentSaved;
use Wikigods\LaravelInstaller\Events\LaravelInstallerFinished;

Event::listen(EnvironmentSaved::class, function (EnvironmentSaved $event) {
    $appName = $event->getRequest()->input('app_name');
});

Event::listen(LaravelInstallerFinished::class, function () {
    // Crear el primer usuario administrador, limpiar cachés…
});
```

> [!WARNING]
> `EnvironmentSaved::getRequest()` devuelve la petición completa, con las contraseñas del formulario. No la guardes en logs.
