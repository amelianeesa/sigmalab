<?php

namespace App\Providers;

use App\Http\Middleware\CatatAktivitas;
use App\Support\PencatatModel;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AktivitasServiceProvider extends ServiceProvider
{
    public function boot(Router $router): void
    {
        foreach (['created', 'updated', 'deleted', 'restored'] as $event) {
            Event::listen("eloquent.{$event}: *", function (string $nama, array $data) use ($event) {
                PencatatModel::catat($event, $data[0]);
            });
        }

        $router->pushMiddlewareToGroup('web', CatatAktivitas::class);
    }
}