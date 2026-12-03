@extends('layouts.app')
@section('title', 'Logbook ' . $alat->nama_alat)

@section('content')
@php
    // Bisa meminjam = punya hak mengisi, kondisi baik, dan hasil evaluasi kalibrasi terbaru mengizinkan.
    $bisaPinjam = $bisaMengisi && $alat->kondisi_barang === 'baik' && $kelayakan['boleh_dipinjam'];
@endphp
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 lb-title" style="color:var(--sl-primary);">Log Book Peminjaman {{ $alat->nama_alat }}</h4>
        <small class="text-muted">No. Alat: {{ $alat->kode_alat }}</small>
    </div>
    <div class="d-flex gap-2 flex-wrap lb-actions">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Daftar Alat</a>
        <a href="{{ route('peminjaman.alat.pdf', $alat->alat_id) }}" target="_blank" class="btn btn-sm btn-outline-secondary fw-semibold">
            <i class="fas fa-file-pdf me-1"></i> Cetak PDF
        </a>
        @if($bisaPinjam)
            <button type="button" class="btn btn-sm text-white fw-semibold lb-primary-act" style="background:var(--sl-primary);" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-1"></i> Tambah Peminjaman
            </button>
        @elseif($bisaMengisi)
            <button type="button" class="btn btn-sm btn-secondary fw-semibold lb-primary-act" disabled title="{{ $alat->kondisi_barang !== 'baik' ? 'Alat sedang rusak/perbaikan' : $kelayakan['pesan'] }}">
                <i class="fas fa-ban me-1"></i> Tidak dapat dipinjam
            </button>
        @endif
    </div>
</div>

@if($alat->kondisi_barang !== 'baik')
    <div class="alert alert-warning py-2 small">
        <i class="fas fa-exclamation-triangle me-1"></i>
        Alat ini sedang <strong>{{ $alat->kondisi_barang === 'rusak' ? 'rusak' : 'dalam perbaikan' }}</strong> sehingga tidak dapat dipinjam sampai kondisinya kembali baik (lewat alur perbaikan alat).
    </div>
@endif
@if($kelayakan['status'] === \App\Models\Alat::KELAYAKAN_TIDAK_LAYAK)
    <div class="alert alert-danger py-2 small">
        <i class="fas fa-times-circle me-1"></i>
        {{ $kelayakan['pesan'] }} Alat baru dapat dipinjam kembali setelah ada hasil evaluasi kalibrasi terbaru yang menyatakan layak.
    </div>
@elseif($alat->kondisi_barang === 'baik')
    <div class="alert {{ $kelayakan['status'] === \App\Models\Alat::KELAYAKAN_BELUM ? 'alert-secondary' : ($kelayakan['status'] === \App\Models\Alat::KELAYAKAN_LAYAK ? 'alert-success' : 'alert-info') }} py-2 small">
        <i class="fas {{ $kelayakan['status'] === \App\Models\Alat::KELAYAKAN_BELUM ? 'fa-info-circle' : 'fa-check-circle' }} me-1"></i>
        {{ $kelayakan['pesan'] }}
    </div>
@endif
@if($errors->kembali->any())
    <div class="alert alert-danger py-2 small"><ul class="mb-0">@foreach($errors->kembali->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
@if($errors->any() && !$bisaPinjam)
    <div class="alert alert-danger py-2 small"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<style>
    .lb-btn { width: 26px; height: 26px; display: inline-flex; align-items: center; justify-content: center;
              padding: 0 !important; border-radius: 6px; font-size: 0.7rem; }
    .lb-table thead th { background: var(--sl-primary); color: #fff; font-weight: 600; font-size: 0.72rem; vertical-align: middle; border-color: #2a456f; padding: .35rem .4rem; }
    .lb-table td { vertical-align: middle; }
    @media (min-width: 768px) {
        .lb-table td { padding: .3rem .45rem; line-height: 1.25; }
        .lb-table .small, .lb-table small { font-size: 0.68rem; }
    }
    .lb-status { font-size: 0.65rem; font-weight: 600; padding: 2px 7px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px; }
    .lb-status.ok { background: #e6f4ea; color: #1e7a3c; border: 1px solid #b7e0c3; }
    .lb-status.wait { background: #fff4d6; color: #8a6100; border: 1px solid #f3dd9a; }
    .lb-status.done { background: #e7f1fb; color: #1b5fa8; border: 1px solid #b9d4f1; }
    .lb-status.no { background: #fdeaea; color: #b02a2a; border: 1px solid #f3bcbc; }
    .lb-kembali-form { display: inline-flex; flex-wrap: wrap; justify-content: center; gap: 4px; align-items: center; max-width: 100%; }
    .lb-kembali-form input[type=date] { width: 108px; font-size: 0.7rem; height: 26px; padding: 0 .35rem; }
    .lb-kembali-btn { height: 26px; padding: 0 9px; display: inline-flex; align-items: center; gap: 6px;
                      background: var(--sl-primary); border: 1px solid var(--sl-primary); color: #fff; border-radius: 6px;
                      font-size: 0.7rem; font-weight: 600; white-space: nowrap; transition: background .15s ease; }
    .lb-kembali-btn:hover, .lb-kembali-btn:focus { background: #14253e; color: #fff; }
    .lb-kondisi { font-size: 0.63rem; font-weight: 600; padding: 1px 6px; border-radius: 999px; display: inline-block; }
    .lb-kondisi.baik { background: #e6f4ea; color: #1e7a3c; }
    .lb-kondisi.rusak { background: #fdeaea; color: #b02a2a; }
    .lb-kondisi.perbaikan { background: #fff4d6; color: #8a6100; }
    .lb-catatan { font-size: 0.68rem; color: #495057; background: #f6f7f9; border-left: 3px solid #adb5bd; padding: 3px 6px; border-radius: 4px; text-align: left; margin-top: 4px; }

    .pagination .page-link { font-size: 0.72rem; padding: 0.2rem 0.55rem; }

    /* <form> membungkus header/body/footer modal, jadi harus ikut jadi kolom flex setinggi modal;
       kalau tidak, isi modal meluber dan footer (tombol Simpan) terpotong tanpa bisa di-scroll. */
    .modal-dialog-scrollable .modal-content > form { display: flex; flex-direction: column; min-height: 0; max-height: 100%; overflow: hidden; }
    .modal-dialog-scrollable .modal-content > form > .modal-body { overflow-y: auto; }

    /* Desktop/tablet: lebar kolom dikunci supaya kolom Pekerjaan (tanpa lebar tetap) mendapat sisa ruang terbesar.
       Jika layar lebih sempit dari min-width, tabel bisa digeser kiri-kanan, bukan menghimpit Pekerjaan. */
    @media (min-width: 768px) {
        .lb-table { table-layout: fixed; min-width: 980px; }
        .lb-table td { overflow-wrap: anywhere; }
    }

    /* HP / layar kecil: tiap baris tabel jadi satu kartu (label di kiri, isi di kanan), tanpa geser kiri-kanan */
    @media (max-width: 767.98px) {
        .lb-title { font-size: 1.15rem; }
        .lb-actions { width: 100%; }
        .lb-actions .btn { flex: 1 1 auto; }
        .lb-actions .lb-primary-act { flex: 1 1 100%; }

        .lb-card-wrap { background: transparent !important; box-shadow: none !important; }
        .lb-card-wrap > .border-top { background: #fff; border-radius: 10px; margin-top: .75rem; border: 0 !important; box-shadow: 0 .125rem .25rem rgba(0,0,0,.075); }

        .lb-table thead { display: none; }
        .lb-table, .lb-table tbody, .lb-table tr, .lb-table td { display: block; width: 100%; }
        .lb-table tr { background: #fff; border: 1px solid #dee2e6; border-radius: 10px; margin: 0 0 .75rem; overflow: hidden; box-shadow: 0 .125rem .25rem rgba(0,0,0,.05); }
        .lb-table tr.table-danger { background: #f8d7da; }
        .lb-table td { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
                       text-align: right !important; border: 0 !important; border-bottom: 1px solid #eef1f5 !important; padding: .45rem .75rem; background: transparent; }
        .lb-table td:last-child { border-bottom: 0 !important; }
        .lb-table td::before { content: attr(data-label); flex: 0 0 34%; max-width: 34%; text-align: left; font-size: .68rem; font-weight: 700;
                               text-transform: uppercase; letter-spacing: .03em; color: #6c757d; padding-top: 2px; }
        .lb-table .lb-cell { flex: 1 1 auto; min-width: 0; }
        .lb-table td[data-label="No"] { background: #f4f6fa; }
        .lb-table td[data-label="Aksi"] .lb-cell > * { margin-left: auto; }
        .lb-table td.lb-empty { display: block; text-align: center !important; border: 0 !important; }
        .lb-table td.lb-empty::before { display: none; }
        .lb-kembali-form { display: flex; width: 100%; justify-content: flex-end; }
        .lb-kembali-form input[type=date] { width: auto; flex: 1 1 auto; min-width: 0; height: 36px; font-size: .85rem; }
        .lb-kembali-btn { height: 36px; }
        .lb-btn { width: 36px; height: 36px; }
    }
</style>

<form method="GET" class="mb-3">
    <div class="input-group input-group-sm">
        <input type="text" name="search" value="{{ $cari }}" class="form-control" placeholder="Cari pekerjaan / petugas...">
        @if($cari !== '')
            <a href="{{ route('peminjaman.alat', $alat->alat_id) }}" class="btn btn-outline-secondary">Reset</a>
        @endif
        <button type="submit" class="btn text-white fw-semibold px-4" style="background:var(--sl-primary);">
            <i class="fas fa-search me-1"></i> Cari
        </button>
    </div>
</form>

<div class="card border-0 shadow-sm mb-3 lb-card-wrap">
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0 lb-table" style="font-size:0.78rem;">
            <thead class="text-center">
                <tr>
                    <th style="width:36px;">No</th>
                    <th style="width:100px;">Tanggal</th>
                    <th style="width:225px;">Dikembalikan</th>
                    <th>Pekerjaan</th>
                    <th style="width:110px;">Petugas</th>
                    <th style="width:64px;">Paraf</th>
                    <th style="width:150px;">Status</th>
                    <th style="width:112px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($baris as $i => $b)
                <tr class="{{ $b->status === 'ditolak' ? 'table-danger' : '' }}">
                    <td class="text-center" data-label="No"><div class="lb-cell">{{ $baris->firstItem() + $i }}</div></td>
                    <td class="text-center" data-label="Tanggal"><div class="lb-cell">{{ $b->tanggal->format('d M Y') }}</div></td>
                    <td class="text-center" data-label="Dikembalikan"><div class="lb-cell">
                        @php
                            $punyaAkses = $pengelola || $b->dibuat_oleh === auth()->id();
                            $bisaCatat = $b->status === 'disetujui' && !$pengelola && $punyaAkses;
                            $lewatJadwal = $b->status === 'disetujui' && $b->rencana_kembali && $b->rencana_kembali->lt(today());
                        @endphp
                        @if($bisaCatat)
                            @if($b->rencana_kembali)
                                <div class="small {{ $lewatJadwal ? 'text-danger fw-semibold' : 'text-muted' }} mb-1">Rencana: {{ $b->rencana_kembali->format('d M Y') }}{{ $lewatJadwal ? ' (lewat)' : '' }}</div>
                            @endif
                            <form method="POST" action="{{ route('peminjaman.kembali', $b->logbook_peminjaman_id) }}" class="lb-kembali-form">
                                @csrf
                                <input type="date" name="tanggal_kembali" min="{{ $b->tanggal->toDateString() }}" max="{{ date('Y-m-d') }}"
                                       value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required>
                                <button type="submit" class="lb-kembali-btn shadow-sm" title="Laporkan alat sudah dikembalikan"
                                        data-swal-confirm="Laporkan alat ini sudah dikembalikan? Koordinator akan memeriksa dan memverifikasinya."
                                        data-swal-title="Alat Sudah Dikembalikan?" data-swal-ok="Ya, Laporkan">
                                    <i class="fas fa-check"></i>Kembali
                                </button>
                            </form>
                        @elseif($b->status === 'dikembalikan')
                            {{ $b->tanggal_kembali->format('d M Y') }}
                            @if($b->rencana_kembali && $b->tanggal_kembali->gt($b->rencana_kembali))
                                <div class="small text-danger">Terlambat (rencana {{ $b->rencana_kembali->format('d M Y') }})</div>
                            @endif
                        @elseif($b->rencana_kembali)
                            <span class="{{ $lewatJadwal ? 'text-danger fw-semibold' : 'text-muted' }} small">Rencana: {{ $b->rencana_kembali->format('d M Y') }}{{ $lewatJadwal ? ' (lewat)' : '' }}</span>
                        @else
                            <span class="text-muted">&ndash;</span>
                        @endif
                    </div></td>
                    <td data-label="Pekerjaan"><div class="lb-cell">{{ $b->pekerjaan }}</div></td>
                    <td data-label="Petugas"><div class="lb-cell">{{ $b->petugas }}</div></td>
                    <td class="text-center" data-label="Paraf"><div class="lb-cell">@if($b->paraf)<img src="{{ $b->paraf }}" alt="paraf" style="max-height:28px; max-width:100%;">@else<span class="text-muted">&ndash;</span>@endif</div></td>
                    <td class="text-center" data-label="Status"><div class="lb-cell">
                        @if($b->sudahDiverifikasi())
                            <span class="lb-status done"><i class="fas fa-clipboard-check"></i> Terverifikasi</span>
                            @if($b->kondisi_kembali)
                                <div class="mt-1"><span class="lb-kondisi {{ $b->kondisi_kembali }}">{{ ['baik' => 'Kondisi baik', 'rusak' => 'Rusak', 'perbaikan' => 'Perlu perbaikan'][$b->kondisi_kembali] ?? $b->kondisi_kembali }}</span></div>
                            @endif
                            @if($b->catatan_kembali)<div class="lb-catatan">{{ $b->catatan_kembali }}</div>@endif
                            <div class="small text-muted mt-1">Diverifikasi: {{ $b->verifikator->personil->nama ?? $b->verifikator->username ?? 'Koordinator' }}</div>
                        @elseif($b->status === 'dikembalikan')
                            <span class="lb-status wait"><i class="fas fa-box-open"></i> Dikembalikan</span>
                            <div class="small text-muted mt-1">Menunggu verifikasi Koordinator</div>
                        @elseif($b->status === 'disetujui')
                            <span class="lb-status ok"><i class="fas fa-check-circle"></i> Disetujui</span>
                            <div class="small text-muted mt-1">{{ $b->penyetuju->personil->nama ?? $b->penyetuju->username ?? '' }}</div>
                        @elseif($b->status === 'ditolak')
                            <span class="lb-status no"><i class="fas fa-times-circle"></i> Ditolak</span>
                            @if($b->catatan_approval)<div class="small text-muted mt-1">{{ $b->catatan_approval }}</div>@endif
                        @else
                            <span class="lb-status wait"><i class="fas fa-clock"></i> Menunggu</span>
                        @endif
                    </div></td>
                    <td class="text-center text-nowrap" data-label="Aksi"><div class="lb-cell">
                        @if($pengelola && ($b->status === 'disetujui' || $b->menungguVerifikasi()))
                            <div class="d-inline-flex gap-1 align-items-center">
                            <button type="button" class="btn btn-primary btn-sm shadow-sm js-verifikasi"
                                    style="font-size:0.68rem; font-weight:600; padding:.15rem .45rem;"
                                    data-action="{{ route('peminjaman.verifikasi', $b->logbook_peminjaman_id) }}"
                                    data-id="{{ $b->logbook_peminjaman_id }}"
                                    data-pekerjaan="{{ $b->pekerjaan }}" data-petugas="{{ $b->petugas }}"
                                    data-min="{{ $b->tanggal->toDateString() }}"
                                    data-tanggal="{{ ($b->tanggal_kembali ?? today())->toDateString() }}"
                                    data-kondisi="{{ $b->kondisi_kembali ?? 'baik' }}"
                                    data-catatan="{{ $b->catatan_kembali }}"
                                    title="Verifikasi pengembalian" aria-label="Verifikasi pengembalian">
                                <i class="fas fa-clipboard-check me-1"></i>Verifikasi
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm lb-btn shadow-sm js-hapus"
                                    data-action="{{ route('peminjaman.hapus', $b->logbook_peminjaman_id) }}"
                                    data-ket="{{ $b->pekerjaan }} · {{ $b->petugas }}"
                                    title="Hapus catatan" aria-label="Hapus catatan"><i class="fas fa-trash"></i></button>
                            </div>
                        @elseif($b->status === 'diajukan' && $pengelola)
                            <div class="d-inline-flex gap-1">
                                <form method="POST" action="{{ route('peminjaman.approve', $b->logbook_peminjaman_id) }}">@csrf
                                    <button class="btn btn-success btn-sm lb-btn shadow-sm" title="Setujui" aria-label="Setujui"><i class="fas fa-check"></i></button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm lb-btn shadow-sm js-tolak"
                                        data-action="{{ route('peminjaman.reject', $b->logbook_peminjaman_id) }}"
                                        title="Tolak" aria-label="Tolak"><i class="fas fa-times"></i></button>
                            </div>
                        @elseif($b->status === 'diajukan' && $b->dibuat_oleh === auth()->id())
                            <form method="POST" action="{{ route('peminjaman.batal', $b->logbook_peminjaman_id) }}">@csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm lb-btn shadow-sm"
                                        data-swal-confirm="Tarik catatan ini?" data-swal-title="Tarik Catatan?" data-swal-ok="Ya, Tarik" title="Batalkan catatan" aria-label="Batalkan catatan"><i class="fas fa-undo"></i></button>
                            </form>
                        @elseif($b->status === 'ditolak' && $pengelola)
                            <button type="button" class="btn btn-outline-danger btn-sm lb-btn shadow-sm js-hapus"
                                    data-action="{{ route('peminjaman.hapus', $b->logbook_peminjaman_id) }}"
                                    data-ket="{{ $b->pekerjaan }} · {{ $b->petugas }}"
                                    title="Hapus catatan" aria-label="Hapus catatan"><i class="fas fa-trash"></i></button>
                        @else
                            <span class="text-muted">&ndash;</span>
                        @endif
                    </div></td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4 lb-empty">
                        @if($cari !== '')
                            Tidak ada catatan yang cocok dengan pencarian "{{ $cari }}".
                        @else
                            Belum ada catatan peminjaman untuk alat ini.
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($baris->hasPages())
        <div class="px-3 py-2 border-top">
            {{ $baris->withQueryString()->links('vendor.pagination.custom', ['size' => 'sm']) }}
        </div>
    @endif
</div>

@if($bisaPinjam)
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" action="{{ route('peminjaman.store', $alat->alat_id) }}" id="formLogbook">
                @csrf
                <div class="modal-header" style="background:var(--sl-primary); color:#fff;">
                    <h6 class="modal-title fw-bold mb-0"><i class="fas fa-plus me-1"></i> Tambah Peminjaman: {{ $alat->nama_alat }}</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Tanggal Pinjam</label>
                            <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Rencana Dikembalikan</label>
                            <input type="date" name="rencana_kembali" class="form-control form-control-sm" value="{{ old('rencana_kembali') }}">
                            <div class="form-text" style="font-size:0.7rem;">Opsional. Tanggal sebenarnya dicatat nanti lewat tombol "Kembali".</div>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold mb-1">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control form-control-sm" value="{{ old('pekerjaan') }}" maxlength="255" placeholder="Contoh: DS Final Bunn Sagara" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold mb-1">Petugas</label>
                            <input type="text" name="petugas" class="form-control form-control-sm" value="{{ old('petugas', $namaDefault) }}" maxlength="100" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Paraf <span class="text-muted fw-normal">(gambar di kotak dengan mouse / jari)</span></label>
                            <div>
                                <canvas id="canvasParaf" width="480" height="140" style="display:block; width:480px; max-width:100%; height:auto; aspect-ratio:480/140; border:1px solid #adb5bd; border-radius:6px; background:#fff; touch-action:none;"></canvas>
                            </div>
                            <button type="button" id="hapusParaf" class="btn btn-outline-secondary btn-sm mt-1">Hapus paraf</button>
                            <input type="hidden" name="paraf" id="inputParaf">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm text-white fw-semibold px-4" style="background:var(--sl-primary);">Simpan Catatan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@if($pengelola)
<div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" id="formTolak" action="">
                @csrf
                <div class="modal-header" style="background:var(--sl-primary); color:#fff;">
                    <h6 class="modal-title fw-bold mb-0"><i class="fas fa-times-circle me-1"></i> Tolak Peminjaman</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label small fw-bold mb-1">Alasan penolakan</label>
                    <textarea name="catatan_approval" class="form-control form-control-sm" rows="3" maxlength="500" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger fw-semibold px-4">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" id="formHapus" action="">
                @csrf
                <div class="modal-header" style="background:#b02a2a; color:#fff;">
                    <h6 class="modal-title fw-bold mb-0"><i class="fas fa-trash me-1"></i> Hapus Catatan</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="small text-muted mb-2" id="hapusKet"></div>
                    <label class="form-label small fw-bold mb-1">Alasan penghapusan <span class="text-danger">*</span></label>
                    <textarea name="alasan_hapus" id="hapusAlasan" class="form-control form-control-sm" rows="3" maxlength="255" placeholder="Contoh: salah input / data dobel" required></textarea>
                    <div class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i> Catatan dihapus dari logbook, tetapi alasan dan pelakunya tercatat di Audit Trail. Kondisi alat tidak ikut berubah.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger fw-semibold px-4">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalVerifikasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" id="formVerifikasi" action="">
                @csrf
                <div class="modal-header" style="background:var(--sl-primary); color:#fff;">
                    <h6 class="modal-title fw-bold mb-0"><i class="fas fa-clipboard-check me-1"></i> Verifikasi Pengembalian</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @if($errors->verifikasi->any())
                        <div class="alert alert-danger py-2 small"><ul class="mb-0">@foreach($errors->verifikasi->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif
                    <div class="small text-muted mb-3" id="verInfo"></div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold mb-1">Tanggal Dikembalikan</label>
                        <input type="date" name="tanggal_kembali" id="verTanggal" class="form-control form-control-sm" max="{{ date('Y-m-d') }}" required>
                        <div class="form-text" style="font-size:0.7rem;">Boleh dikoreksi bila tanggal yang dilaporkan peminjam kurang tepat.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold mb-1">Kondisi Alat Saat Dikembalikan</label>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="form-check"><input class="form-check-input" type="radio" name="kondisi_kembali" id="kBaik" value="baik" required><label class="form-check-label small" for="kBaik">Baik</label></div>
                            <div class="form-check"><input class="form-check-input" type="radio" name="kondisi_kembali" id="kPerbaikan" value="perbaikan"><label class="form-check-label small" for="kPerbaikan">Perlu perbaikan</label></div>
                            <div class="form-check"><input class="form-check-input" type="radio" name="kondisi_kembali" id="kRusak" value="rusak"><label class="form-check-label small" for="kRusak">Rusak</label></div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold mb-1">Catatan <span class="text-danger" id="verWajib" style="display:none;">*</span></label>
                        <textarea name="catatan_kembali" id="verCatatan" class="form-control form-control-sm" rows="3" maxlength="500" placeholder="Contoh: layar retak di pojok kanan, kabel charger hilang"></textarea>
                        <div class="form-text" style="font-size:0.7rem;" id="verHint">Opsional bila kondisi baik.</div>
                    </div>
                    <div class="alert alert-warning py-2 small mb-0" id="verPeringatan" style="display:none;">
                        <i class="fas fa-exclamation-triangle me-1"></i> Kondisi alat akan diubah dan alat tidak bisa dipinjam lagi sampai diperbaiki. Laporan juga dibuat di menu perbaikan alat.
                    </div>
                    <div class="small text-muted mt-3"><i class="fas fa-lock me-1"></i> Setelah disimpan, data verifikasi terkunci. Semua perubahan tercatat di Audit Trail.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm text-white fw-semibold px-4" style="background:var(--sl-primary);">Simpan Verifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection


@push('scripts')
@include('partials.swal-confirm')
@if($bisaPinjam)
<script>
(function () {
    var c = document.getElementById('canvasParaf'); if (!c) return;
    var ctx = c.getContext('2d'), gambar = false, adaIsi = false;
    ctx.lineWidth = 2.2; ctx.lineCap = 'round'; ctx.strokeStyle = '#000';

    function pos(e) {
        var r = c.getBoundingClientRect(), t = e.touches ? e.touches[0] : e;
        return { x: (t.clientX - r.left) * (c.width / r.width), y: (t.clientY - r.top) * (c.height / r.height) };
    }
    function mulai(e) { e.preventDefault(); gambar = true; var p = pos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); }
    function gerak(e) { if (!gambar) return; e.preventDefault(); var p = pos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); adaIsi = true; }
    function selesai() { gambar = false; }

    c.addEventListener('mousedown', mulai); c.addEventListener('mousemove', gerak);
    window.addEventListener('mouseup', selesai);
    c.addEventListener('touchstart', mulai, { passive: false });
    c.addEventListener('touchmove', gerak, { passive: false });
    c.addEventListener('touchend', selesai);

    document.getElementById('hapusParaf').addEventListener('click', function () {
        ctx.clearRect(0, 0, c.width, c.height); adaIsi = false;
    });

    document.getElementById('formLogbook').addEventListener('submit', function (e) {
        if (!adaIsi) { e.preventDefault(); Swal.fire({ title: 'Paraf Belum Diisi', text: 'Gambar paraf di kotak yang tersedia sebelum menyimpan.', icon: 'warning', confirmButtonColor: '#1a7fc4', confirmButtonText: 'Mengerti' }); return; }
        document.getElementById('inputParaf').value = c.toDataURL('image/png');
    });

    @if($errors->any())
        // Ada error validasi: buka lagi jendela form agar isiannya terlihat.
        window.addEventListener('load', function () {
            new bootstrap.Modal(document.getElementById('modalTambah')).show();
        });
    @endif
})();
</script>
@endif
@endpush

@push('scripts')
@if($pengelola)
<script>
    document.querySelectorAll('.js-tolak').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formTolak').action = btn.dataset.action;
            document.getElementById('formTolak').catatan_approval.value = '';
            new bootstrap.Modal(document.getElementById('modalTolak')).show();
        });
    });

    document.querySelectorAll('.js-hapus').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formHapus').action = btn.dataset.action;
            document.getElementById('hapusKet').textContent = btn.dataset.ket;
            document.getElementById('hapusAlasan').value = '';
            new bootstrap.Modal(document.getElementById('modalHapus')).show();
        });
    });

    (function () {
        var form = document.getElementById('formVerifikasi'); if (!form) return;
        var modal = new bootstrap.Modal(document.getElementById('modalVerifikasi'));
        var catatan = document.getElementById('verCatatan');

        function sinkron() {
            var k = form.querySelector('input[name=kondisi_kembali]:checked');
            var bukanBaik = k && k.value !== 'baik';
            catatan.required = !!bukanBaik;
            document.getElementById('verWajib').style.display = bukanBaik ? 'inline' : 'none';
            document.getElementById('verHint').textContent = bukanBaik ? 'Wajib diisi: jelaskan kerusakan atau yang perlu diperbaiki.' : 'Opsional bila kondisi baik.';
            document.getElementById('verPeringatan').style.display = bukanBaik ? 'block' : 'none';
        }
        form.querySelectorAll('input[name=kondisi_kembali]').forEach(function (r) { r.addEventListener('change', sinkron); });

        function buka(btn, pakaiOld) {
            form.action = btn.dataset.action;
            document.getElementById('verInfo').textContent = btn.dataset.pekerjaan + ' · ' + btn.dataset.petugas;
            var t = document.getElementById('verTanggal');
            t.min = btn.dataset.min;
            if (!pakaiOld) {
                t.value = btn.dataset.tanggal;
                form.querySelector('input[name=kondisi_kembali][value="' + btn.dataset.kondisi + '"]').checked = true;
                catatan.value = btn.dataset.catatan || '';
            }
            sinkron();
            modal.show();
        }

        document.querySelectorAll('.js-verifikasi').forEach(function (btn) {
            btn.addEventListener('click', function () { buka(btn, false); });
        });

        @if(session('buka_verifikasi'))
            // Validasi server gagal: buka lagi jendela dengan isian sebelumnya.
            var target = document.querySelector('.js-verifikasi[data-id="{{ (int) session('buka_verifikasi') }}"]');
            if (target) {
                form.querySelectorAll('input[name=kondisi_kembali]').forEach(function (r) { r.checked = r.value === @json(old('kondisi_kembali')); });
                document.getElementById('verTanggal').value = @json(old('tanggal_kembali'));
                catatan.value = @json(old('catatan_kembali'));
                buka(target, true);
            }
        @endif
    })();
</script>
@endif
@endpush