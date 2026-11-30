<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

class AuditLogController extends Controller
{
    private function logAktif(): Builder
    {
        return Activity::query();
    }

    private function bolehHapus()
    {
        return (Auth::user()->role->nama_role ?? '') === 'Admin Aplikasi';
    }

    public function index(Request $request)
    {
        $query = $this->logAktif()->with('causer')->latest()->latest('id');

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        if ($request->filled('subject_type')) {
            $query->where('subject_type', 'like', '%' . $request->subject_type . '%');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('properties', 'like', "%{$search}%")
                  ->orWhere('attribute_changes', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(15)->withQueryString();

        return view('audit-log.index', compact('logs'));
    }

    public function show($id)
    {
        $log = Activity::with(['causer.personil', 'causer.role'])->findOrFail($id);

        $batchLogs = collect([$log]);

        return view('audit-log.show', compact('log', 'batchLogs'));
    }

    public function destroyBulk(Request $request)
    {
        abort_unless($this->bolehHapus(), 403);

        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:activity_log,id',
        ]);

        $jumlah = $this->logAktif()->whereIn('id', $request->ids)->delete();

        return redirect()->route('audit-log.index')->with('success', $jumlah . ' log audit yang dipilih berhasil dihapus.');
    }

    public function destroyAll()
    {
        abort_unless($this->bolehHapus(), 403);

        $jumlah = $this->logAktif()->delete();

        return redirect()->route('audit-log.index')->with('success', $jumlah . ' riwayat audit log aktif berhasil dihapus.');
    }
}