<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Activitylog\Models\Activity;

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

function cek(string $label, bool $ok): void
{
    echo ($ok ? '[OK]    ' : '[GAGAL] ') . $label . PHP_EOL;
}

cek('File PencatatModel terbaca', class_exists(App\Support\PencatatModel::class));
cek('File CatatAktivitas terbaca', class_exists(App\Http\Middleware\CatatAktivitas::class));
cek('AktivitasServiceProvider terdaftar', $app->providerIsLoaded('App\Providers\AktivitasServiceProvider'));
cek('Middleware aktif di grup web', in_array('App\Http\Middleware\CatatAktivitas', $app['router']->getMiddlewareGroups()['web'] ?? []));
cek('Activity log aktif', (bool) config('activitylog.enabled', true));
cek('Buffer mati', !config('activitylog.buffer.enabled', false));

$model = new Activity;

foreach (['log_name', 'description', 'subject_type', 'subject_id', 'event', 'causer_type', 'causer_id', 'attribute_changes', 'properties'] as $kolom) {
    cek("Kolom {$kolom}", Schema::connection($model->getConnectionName())->hasColumn($model->getTable(), $kolom));
}

$koneksi = DB::connection($model->getConnectionName());
$koneksi->beginTransaction();

try {
    $hasil = activity('default')->event('tes')->withChanges(['attributes' => ['tes' => 1]])->log('Tes pencatatan');
    cek('Tes simpan log', (bool) $hasil?->exists);
} catch (\Throwable $e) {
    cek('Tes simpan log: ' . $e->getMessage(), false);
} finally {
    $koneksi->rollBack();
}

echo PHP_EOL . 'Jumlah log: ' . Activity::count() . PHP_EOL;

foreach (Activity::latest('id')->take(5)->get() as $log) {
    echo "{$log->created_at} | {$log->event} | {$log->description}" . PHP_EOL;
}

$berkas = storage_path('logs/laravel.log');

if (is_file($berkas)) {
    $galat = preg_grep('/\.ERROR:/', file($berkas));
    echo PHP_EOL . 'Error terakhir:' . PHP_EOL;

    foreach (array_slice($galat, -5) as $baris) {
        echo substr(trim($baris), 0, 300) . PHP_EOL;
    }
}