@extends('layouts.app')
@section('title', 'Peminjaman Alat')

@section('content')
<style>
    .pj-card:hover { box-shadow: 0 .4rem .9rem rgba(26, 127, 196,.12) !important; }
    .pj-status { font-size: 0.7rem; font-weight: 600; padding: 3px 8px; border-radius: 999px; display: inline-block; }
    .pj-status.tersedia { background: #e6f4ea; color: #1e7a3c; border: 1px solid #b7e0c3; }
    .pj-status.dipinjam { background: #fff4d6; color: #8a6100; border: 1px solid #f3dd9a; }
    .pj-status.perbaikan { background: #fff4d6; color: #8a6100; border: 1px solid #f3dd9a; }
    .pj-status.rusak { background: #fdeaea; color: #b02a2a; border: 1px solid #f3bcbc; }
    .pj-status.kal-layak { background: #e6f4ea; color: #1e7a3c; border: 1px solid #b7e0c3; }
    .pj-status.kal-tidak { background: #fdeaea; color: #b02a2a; border: 1px solid #f3bcbc; }
    .pj-status.kal-belum { background: #eef1f4; color: #52606d; border: 1px solid #d3d9df; }
    .pj-info { font-size: 0.8rem; min-height: 70px; }
    .pagination .page-link { font-size: 0.72rem; padding: 0.2rem 0.55rem; }
    @media (max-width: 575.98px) {
        .pj-info { min-height: 0; }
        .pj-head-btn { width: 100%; }
    }
</style>

<x-maskot-banner nama="inspektorpria" judul="Peminjaman Alat"
    sub="Pilih alat untuk membuka logbook-nya, lalu isi catatan peminjaman." />

<div class="d-flex justify-content-end align-items-center mb-3 flex-wrap gap-2">
    <a href="{{ route('peminjaman.pdf-semua') }}" target="_blank" class="btn btn-sm btn-outline-secondary fw-semibold pj-head-btn">
        <i class="fas fa-file-pdf me-1"></i> Cetak Semua Logbook (PDF)
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group input-group-sm">
        <input type="text" name="search" value="{{ $cari }}" class="form-control" placeholder="Cari nama / kode alat...">
        @if($cari !== '')
            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
        <button type="submit" class="btn text-white fw-semibold px-4" style="background:var(--sl-primary);">
            <i class="fas fa-search me-1"></i> Cari
        </button>
    </div>
</form>

<div class="row g-3">
    @forelse($alatList as $a)
        @php
            $r = $ringkas[$a->alat_id] ?? null;
            $aktif = $sedangDipinjam[$a->alat_id] ?? null;
            $akhir = $terakhir[$a->alat_id] ?? null;
            $lewat = $aktif && $aktif->rencana_kembali && $aktif->rencana_kembali->lt(today());
            $kal = $a->kelayakanKalibrasi();
            $kalKelas = match ($kal['status']) {
                \App\Models\Alat::KELAYAKAN_TIDAK_LAYAK => 'kal-tidak',
                \App\Models\Alat::KELAYAKAN_BELUM => 'kal-belum',
                default => 'kal-layak',
            };
        @endphp
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <a href="{{ route('peminjaman.alat', $a->alat_id) }}" class="text-decoration-none d-block h-100">
                <div class="card border-0 shadow-sm h-100 pj-card">
                    <div class="card-body d-flex flex-column">
                        <div class="fw-bold" style="color:var(--sl-primary);">{{ $a->nama_alat }}</div>
                        <div class="small text-muted mb-2">{{ $a->kode_alat }}</div>

                        <div class="pj-info text-dark">
                            @if($a->kondisi_barang !== 'baik')
                                <span class="pj-status {{ $a->kondisi_barang === 'rusak' ? 'rusak' : 'perbaikan' }}">{{ $a->kondisi_barang === 'rusak' ? 'Rusak' : 'Dalam perbaikan' }}</span>
                                <div class="mt-1 text-muted">Tidak dapat dipinjam sampai kondisinya baik.</div>
                                @if($aktif)
                                    <div class="mt-1 text-muted">Masih tercatat dipinjam: {{ $aktif->petugas }}</div>
                                @endif
                            @elseif(!$kal['boleh_dipinjam'])
                                <span class="pj-status rusak">Tidak dapat dipinjam</span>
                                <div class="mt-1 text-muted">Hasil evaluasi kalibrasi {{ $kal['status'] === \App\Models\Alat::KELAYAKAN_TIDAK_LAYAK ? 'tidak layak' : 'belum tersedia' }}.</div>
                                @if($aktif)
                                    <div class="mt-1 text-muted">Masih tercatat dipinjam: {{ $aktif->petugas }}</div>
                                @endif
                            @elseif($aktif)
                                <span class="pj-status dipinjam">Sedang dipinjam</span>
                                <div class="mt-1">{{ $aktif->petugas }} &ndash; {{ $aktif->pekerjaan }}</div>
                                @if($aktif->rencana_kembali)
                                    <div class="{{ $lewat ? 'text-danger fw-semibold' : 'text-muted' }}">Rencana kembali: {{ $aktif->rencana_kembali->format('d M Y') }}{{ $lewat ? ' (lewat)' : '' }}</div>
                                @endif
                            @else
                                <span class="pj-status tersedia">Tersedia</span>
                                @if($akhir)
                                    <div class="mt-1 text-muted">Terakhir: {{ $akhir->petugas }}, {{ $akhir->tanggal->format('d M Y') }}</div>
                                @endif
                            @endif
                        </div>

                        <div class="mb-2"><span class="pj-status {{ $kalKelas }}" title="{{ $kal['pesan'] }}">{{ $kal['label'] }}</span></div>

                        <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-auto small">
                            <span class="text-dark">
                                <i class="fas fa-book me-1 text-muted"></i>{{ $r->total ?? 0 }} catatan
                                @if(($r->menunggu ?? 0) > 0)
                                    <span class="badge bg-warning text-dark ms-1">{{ $r->menunggu }} menunggu</span>
                                @endif
                                @if(($r->verifikasi ?? 0) > 0)
                                    <span class="badge bg-info text-dark ms-1">{{ $r->verifikasi }} perlu verifikasi</span>
                                @endif
                            </span>
                            <span class="fw-semibold" style="color:var(--sl-primary);">Buka &rarr;</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12 text-muted small">
            @if($cari !== '')
                Tidak ada alat yang cocok dengan pencarian "{{ $cari }}".
            @else
                Belum ada alat yang ditandai "Dapat dipinjam". Atur di menu Data Alat.
            @endif
        </div>
    @endforelse
</div>

@if($alatList->hasPages())
    <div class="mt-3">
        {{ $alatList->links('vendor.pagination.custom', ['size' => 'sm']) }}
    </div>
@endif
@endsection