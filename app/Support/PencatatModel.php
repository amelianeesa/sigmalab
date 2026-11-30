<?php

namespace App\Support;

use App\Models\AuditlogArchive;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class PencatatModel
{
    private const KATA = [
        'created' => 'Menambahkan',
        'updated' => 'Mengubah',
        'deleted' => 'Menghapus',
        'restored' => 'Memulihkan',
    ];

    private const TRAIT_LOG = [
        'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
        'Spatie\\Activitylog\\Traits\\LogsActivity',
    ];

    public static function catat(string $event, Model $model): void
    {
        if ($event === 'created' && $model instanceof Activity) {
            request()->attributes->set('log_tercatat', true);
        }

        if (app()->runningInConsole() || self::dilewati($model)) {
            return;
        }

        try {
            $rahasia = array_merge($model->getHidden(), ['password', 'remember_token', 'created_at', 'updated_at']);
            $data = Arr::except($event === 'updated' ? $model->getChanges() : $model->getAttributes(), $rahasia);

            if (!$data) {
                return;
            }

            $properti = match ($event) {
                'updated' => [
                    'attributes' => $data,
                    'old' => collect($data)->map(fn($nilai, $kolom) => $model->getRawOriginal($kolom))->all(),
                ],
                'deleted' => ['old' => $data],
                default => ['attributes' => $data],
            };

            $log = activity('default')->event($event);

            if (method_exists($log, 'withChanges')) {
                $log->withChanges($properti);
            } else {
                $log->withProperties($properti);
            }

            if (is_numeric($model->getKey())) {
                $log->performedOn($model);
            }

            $log->log(self::KATA[$event] . ' data ' . class_basename($model));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private static function dilewati(Model $model): bool
    {
        return $model instanceof Activity
            || $model instanceof AuditlogArchive
            || $model instanceof DatabaseNotification
            || Str::contains($model->getTable(), ['activity_log', 'audit_log'])
            || array_intersect(self::TRAIT_LOG, class_uses_recursive($model)) !== [];
    }
}