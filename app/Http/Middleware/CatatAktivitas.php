<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CatatAktivitas
{
    private const KATA = [
        'created' => 'Menambahkan data',
        'updated' => 'Mengubah data',
        'deleted' => 'Menghapus data',
        'unduh' => 'Mengunduh berkas',
    ];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $route = (string) $request->route()?->getName();
        $unduh = $request->isMethod('get') && Str::contains($route, ['pdf', 'excel', 'word', 'export', 'cetak', 'download', 'print']);
        $aksi = in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE']);
        $berhasil = ($response->isSuccessful() || $response->isRedirection()) && empty($response->exception);
        $dilewati = Str::is(['login*', 'logout', 'notifikasi.*', 'password.*'], $route);

        if (!$request->user() || !($aksi || $unduh) || !$berhasil || $dilewati) {
            return $response;
        }

        $gagal = $aksi && $request->hasSession() && $request->session()->has('error');

        if ($request->attributes->get('log_tercatat') || $gagal) {
            return $response;
        }

        try {
            $input = collect($request->input())
                ->reject(fn($nilai, $kunci) => Str::contains(Str::lower((string) $kunci), ['password', 'token', '_method']))
                ->all();

            $event = $unduh ? 'unduh' : $this->tentukanEvent($request, Str::lower($route));

            activity('default')
                ->event($event)
                ->withProperties([
                    'route' => $route,
                    'method' => $request->method(),
                    'url' => $request->path(),
                    'ip' => $request->ip(),
                    'input' => $input,
                    'pesan' => $request->hasSession() ? $request->session()->get('success') : null,
                ])
                ->log(self::KATA[$event] . ' melalui ' . ($route ?: $request->path()));
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    private function tentukanEvent(Request $request, string $route): string
    {
        if ($request->isMethod('delete') || Str::contains($route, ['destroy', 'hapus'])) {
            return 'deleted';
        }

        $ubah = ['update', 'approve', 'reject', 'terima', 'arsip', 'tampilkan', 'aktifkan', 'batal', 'kembali', 'restore', 'unlock', 'override', 'switch'];

        if ($request->isMethod('put') || $request->isMethod('patch') || Str::contains($route, $ubah)) {
            return 'updated';
        }

        return 'created';
    }
}