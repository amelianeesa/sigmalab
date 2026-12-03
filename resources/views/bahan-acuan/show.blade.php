@extends('layouts.app')

@section('title', 'Form Bahan Acuan')

@section('content')
<style>
    :root {
        --sl-primary: #1c75bc;
        --sl-primary-dark: #155a93;
        --sl-primary-soft: #e8f3fc;
        --sl-primary-border: #cde4f7;
        --sl-text-dark: #1e3a5f;
    }

    .ba-wrapper { font-size: 0.85rem; }
    .ba-title { font-size: 1.15rem; color: var(--sl-text-dark); }

    .ba-card {
        border: 1px solid var(--sl-primary-border);
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(28, 117, 188, 0.06);
    }

    .ba-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        color: #64748b;
        margin-bottom: 2px;
    }
    .ba-value {
        font-size: 0.84rem;
        color: #1e293b;
        margin-bottom: 10px;
        white-space: pre-line;
    }

    .btn-sl-primary {
        background-color: var(--sl-primary);
        border-color: var(--sl-primary);
        color: #fff;
        font-size: 0.8rem;
        padding: 0.35rem 0.75rem;
    }
    .btn-sl-primary:hover {
        background-color: var(--sl-primary-dark);
        border-color: var(--sl-primary-dark);
        color: #fff;
    }
    .btn-sl-outline {
        color: var(--sl-primary);
        border-color: var(--sl-primary-border);
        background-color: #fff;
        font-size: 0.8rem;
        padding: 0.35rem 0.85rem;
    }
    .btn-sl-outline:hover {
        background-color: var(--sl-primary-soft);
        border-color: var(--sl-primary);
        color: var(--sl-primary-dark);
    }
    .btn-action-sm {
        padding: 0.2rem 0.45rem;
        font-size: 0.76rem;
        border-radius: 6px;
    }

    .ba-stok {
        background-color: var(--sl-primary-soft);
        color: var(--sl-primary);
        border: 1px solid var(--sl-primary-border);
        border-radius: 8px;
        padding: 0.34rem 0.75rem;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .ba-tabs {
        border-bottom: 1px solid var(--sl-primary-border);
    }
    .ba-tabs .nav-link {
        font-size: 0.82rem;
        font-weight: 600;
        color: #64748b;
        padding: 0.45rem 0.9rem;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
    }
    .ba-tabs .nav-link:hover {
        color: var(--sl-primary);
        border-color: transparent;
    }
    .ba-tabs .nav-link.active {
        color: var(--sl-primary);
        background-color: #fff;
        border-color: var(--sl-primary-border) var(--sl-primary-border) #fff;
    }

    .ba-table th {
        background-color: var(--sl-primary);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 0.5rem 0.55rem;
        border-color: var(--sl-primary-dark);
        vertical-align: middle;
        text-align: center;
    }
    .ba-table td {
        vertical-align: middle;
        font-size: 0.79rem;
        padding: 0.4rem 0.55rem;
        color: #334155;
        border-color: #e2e8f0;
    }
    .ba-table tbody tr:hover {
        background-color: #f8fbff;
    }
    .ba-table .form-control,
    .ba-table .form-select {
        font-size: 0.78rem;
        padding: 0.25rem 0.45rem;
        border-color: var(--sl-primary-border);
    }
    .ba-table .form-control:focus,
    .ba-table .form-select:focus {
        border-color: var(--sl-primary);
        box-shadow: 0 0 0 0.15rem rgba(28, 117, 188, 0.15);
    }
    .ba-table .input-group-text {
        font-size: 0.74rem;
        padding: 0.25rem 0.5rem;
        background-color: var(--sl-primary-soft);
        color: var(--sl-primary);
        border-color: var(--sl-primary-border);
    }
    .ba-use-table td {
        text-align: center;
    }
    .ba-use-table .form-control {
        text-align: center;
    }
    .ba-sep {
        border-left: 3px solid var(--sl-primary-border) !important;
    }

    .ba-modal .modal-header {
        background-color: var(--sl-primary);
        color: #fff;
        padding: 0.65rem 1rem;
    }
    .ba-modal .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
        font-size: 0.75rem;
    }
    .ba-modal .modal-title { font-size: 0.95rem; }
    .ba-modal .form-label { font-size: 0.78rem; margin-bottom: 0.25rem; color: var(--sl-text-dark); }
    .ba-modal .form-control,
    .ba-modal .form-select { font-size: 0.8rem; padding: 0.35rem 0.6rem; }

    .swal2-popup:not(.swal2-toast) {
        font-size: 0.85rem !important;
        padding: 1.5rem 1.25rem 1.75rem !important;
        border-radius: 1rem !important;
        width: 30em !important;
    }
    .swal2-popup:not(.swal2-toast) .swal2-title {
        font-size: 1.15rem !important;
        font-weight: 700 !important;
        padding: 0 !important;
        margin-bottom: 0.4rem !important;
        color: #212529 !important;
    }
    .swal2-popup:not(.swal2-toast) .swal2-html-container {
        font-size: 0.85rem !important;
        color: #6c757d !important;
        margin: 0.4rem 0.25rem 0 !important;
    }
    .swal2-popup:not(.swal2-toast) .swal2-icon {
        width: 3.6em !important;
        height: 3.6em !important;
        margin: 0.3em auto 0.7em !important;
    }
    .swal2-popup:not(.swal2-toast) .swal2-icon .swal2-icon-content {
        font-size: 2em !important;
    }
    .swal2-popup:not(.swal2-toast) .swal2-actions {
        margin-top: 1.35rem !important;
        gap: 0.75rem !important;
    }
    .swal2-popup:not(.swal2-toast) .swal2-styled {
        font-size: 0.8rem !important;
        padding: 0.45rem 1.15rem !important;
        border-radius: 0.5rem !important;
        font-weight: 600 !important;
    }
</style>

@php
    $fmtTgl = fn ($d) => $d ? $d->format('d/m/Y') : '-';
    $fmtAngka = fn ($n) => rtrim(rtrim(number_format((float) $n, 4, ',', '.'), '0'), ',');
@endphp

<div class="container-fluid ba-wrapper">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <a href="{{ route('bahan-acuan.index') }}" class="text-decoration-none small" style="color: var(--sl-primary);">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
            </a>
            <h4 class="fw-bold mb-0 mt-1 ba-title">Historical Penggunaan Bahan Acuan</h4>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="ba-stok">
                <i class="bi bi-box-seam me-1"></i> Sisa stok di Data Barang:
                <span class="stok-sekarang">{{ $fmtAngka($stok) }} {{ $barang->satuan ?? '' }}</span>
            </span>
            <button type="button" class="btn btn-sl-outline" id="cetakPdf">
                <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Cetak PDF
            </button>
        </div>
    </div>

    @unless($bisaKelola)
        <div class="alert alert-info py-2 px-3 small" style="background-color: var(--sl-primary-soft); border-color: var(--sl-primary-border); color: var(--sl-text-dark);">
            <i class="bi bi-eye me-1"></i> Akun Anda hanya dapat melihat data. Perubahan hanya dapat dilakukan oleh Admin Aplikasi, Koordinator Laboratorium, dan Analis Lab.
        </div>
    @endunless

    @if($errors->any())
        <div class="alert alert-danger py-2 px-3 small">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card ba-card mb-3">
        <div class="card-body py-3 px-3">
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom" style="border-color: var(--sl-primary-border) !important;">
                <h6 class="fw-bold mb-0" style="font-size: 0.9rem; color: var(--sl-text-dark);">
                    <i class="bi bi-info-circle me-1" style="color: var(--sl-primary);"></i> Informasi Bahan Acuan
                </h6>
                @if($bisaKelola)
                    <button type="button" class="btn btn-sl-outline btn-action-sm" data-bs-toggle="modal" data-bs-target="#modalEditInfo">
                        <i class="bi bi-pencil me-1"></i> Ubah
                    </button>
                @endif
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="ba-label">Nama Bahan Acuan</div>
                    <div class="ba-value fw-semibold">{{ $barang->nama_barang ?? '-' }}</div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="ba-label">Nomor Lot/Batch</div>
                    <div class="ba-value">{{ $form->nomor_lot }}</div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="ba-label">Kuantitas Bahan Acuan</div>
                    <div class="ba-value">{{ $fmtAngka($form->kuantitas_awal) }} {{ $barang->satuan ?? '' }}</div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="ba-label">Tanggal Pemakaian</div>
                    <div class="ba-value">{{ $fmtTgl($form->tgl_pemakaian) }}</div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="ba-label">Tanggal Kedaluwarsa</div>
                    <div class="ba-value">{{ $fmtTgl($form->tgl_kedaluwarsa) }}</div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="ba-label">Lokasi Penyimpanan</div>
                    <div class="ba-value">{{ $form->lokasi_penyimpanan ?: '-' }}</div>
                </div>
                <div class="col-12">
                    <div class="ba-label">Persyaratan Penyimpanan</div>
                    <div class="ba-value mb-0">{{ $form->persyaratan_penyimpanan ?: 'Tidak dinyatakan' }}</div>
                </div>
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs ba-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" type="button" data-bs-toggle="tab" data-bs-target="#tabPemeriksaan" role="tab">
                <i class="bi bi-clipboard-check me-1"></i> Kondisi Penyimpanan
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#tabPenggunaan" role="tab">
                <i class="bi bi-clock-history me-1"></i> Historical Penggunaan
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tabPemeriksaan" role="tabpanel">
            <div class="card ba-card">
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered ba-table mb-2">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">No.</th>
                                    <th style="width: 130px;">Tanggal Pemeriksaan</th>
                                    <th>Kondisi Aktual</th>
                                    <th style="width: 155px;">Status Kesesuaian</th>
                                    <th>Tindak Lanjut (bila Tidak Sesuai)</th>
                                    <th style="width: 150px;">Petugas</th>
                                    @if($bisaKelola)
                                        <th style="width: 130px;">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="tbodyPem"></tbody>
                        </table>
                    </div>
                    @if($bisaKelola)
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                            <button type="button" class="btn btn-sl-outline btn-action-sm" id="tambahPem">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-action-sm" id="hapusPem">
                                <i class="bi bi-dash-lg me-1"></i> Hapus Baris
                            </button>
                            <span class="text-muted" style="font-size: 0.74rem;">Hapus Baris menghapus baris kosong paling bawah.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tabPenggunaan" role="tabpanel">
            <div class="card ba-card">
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered ba-table ba-use-table mb-2">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">No.</th>
                                    <th style="width: 115px;">Tanggal</th>
                                    <th>Jumlah Bahan Acuan yang Digunakan</th>
                                    <th>Sisa Bahan Acuan</th>
                                    @if($bisaKelola)
                                        <th style="width: 80px;">Aksi</th>
                                    @endif
                                    <th class="ba-sep" style="width: 40px;">No.</th>
                                    <th style="width: 115px;">Tanggal</th>
                                    <th>Jumlah Bahan Acuan yang Digunakan</th>
                                    <th>Sisa Bahan Acuan</th>
                                    @if($bisaKelola)
                                        <th style="width: 80px;">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="tbodyUse"></tbody>
                        </table>
                    </div>
                    @if($bisaKelola)
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                            <button type="button" class="btn btn-sl-outline btn-action-sm" id="tambahUse">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-action-sm" id="hapusUse">
                                <i class="bi bi-dash-lg me-1"></i> Hapus Baris
                            </button>
                            <span class="text-muted" style="font-size: 0.74rem;">Jumlah yang disimpan otomatis dicatat sebagai pengeluaran di Data Barang. Hapus Baris hanya menghapus baris kosong paling bawah.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($bisaKelola)
<div class="modal fade ba-modal" id="modalEditInfo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('bahan-acuan.update', $form->bahan_acuan_id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah Informasi Bahan Acuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Pemakaian</label>
                        <input type="date" name="tgl_pemakaian" class="form-control" value="{{ old('tgl_pemakaian', $form->tgl_pemakaian?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                        <input type="text" name="lokasi_penyimpanan" class="form-control" maxlength="150" value="{{ old('lokasi_penyimpanan', $form->lokasi_penyimpanan) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Persyaratan Penyimpanan</label>
                        <textarea name="persyaratan_penyimpanan" class="form-control" rows="4" maxlength="2000">{{ old('persyaratan_penyimpanan', $form->persyaratan_penyimpanan) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sl-outline" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sl-primary"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
$(function () {
    const CAN = @json($bisaKelola);
    const HARI_INI = @json($hariIni);
    const NAMA_PETUGAS = @json($namaPetugas);
    const SATUAN = @json($barang->satuan ?? '');
    const URL_PEM = @json(route('bahan-acuan.pemeriksaan.store', $form->bahan_acuan_id));
    const URL_USE = @json(route('bahan-acuan.penggunaan.store', $form->bahan_acuan_id));
    const URL_PDF = @json(route('bahan-acuan.cetak.pdf', $form->bahan_acuan_id));
    const MIN_PEM = 5;
    const MIN_USE = 15;

    let stok = @json($stok);
    let rowsPem = @json($pemeriksaan).map(function (r) { return Object.assign({}, r, { editing: false }); });
    let penggunaan = @json($penggunaan);
    let barisUse = null;
    let editIdx = null;
    let draft = { tanggal: HARI_INI, jumlah: '' };

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' } });

    const esc = function (s) { return $('<div>').text(s == null ? '' : String(s)).html(); };
    const tgl = function (s) {
        if (!s) { return ''; }
        const p = s.split('-');
        return p[2] + '/' + p[1] + '/' + p[0];
    };
    const num = function (n) { return Number(n).toLocaleString('id-ID', { maximumFractionDigits: 4 }); };
    const numSatuan = function (n) { return num(n) + (SATUAN ? ' ' + SATUAN : ''); };
    const addonSatuan = function () {
        return SATUAN ? '<span class="input-group-text">' + esc(SATUAN) + '</span>' : '';
    };
    const pesanError = function (xhr) {
        const j = xhr.responseJSON || {};
        if (j.errors) { return Object.values(j.errors)[0][0]; }
        return j.message || 'Terjadi kesalahan, silakan coba lagi.';
    };
    const gagal = function (xhr) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: pesanError(xhr),
            confirmButtonColor: '#1c75bc',
            confirmButtonText: 'Tutup'
        });
    };
    const sukses = function () {
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Tersimpan', showConfirmButton: false, timer: 1400 });
    };
    const peringatan = function (teks) {
        Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: teks, showConfirmButton: false, timer: 3500 });
    };
    const lengkapi = function (teks) {
        Swal.fire({
            icon: 'warning',
            title: 'Data belum lengkap',
            text: teks,
            confirmButtonColor: '#1c75bc',
            confirmButtonText: 'Mengerti'
        });
    };

    function updateStok() {
        $('.stok-sekarang').text(numSatuan(stok));
    }

    function blankPem() {
        return { id: null, tanggal: '', kondisi: '', status: '', tindak_lanjut: '', petugas: '', editing: true };
    }

    function isiAwalPem() {
        while (rowsPem.length < MIN_PEM) {
            const kosong = blankPem();
            kosong.editing = CAN;
            rowsPem.push(kosong);
        }
    }

    function syncPem() {
        $('#tbodyPem tr').each(function () {
            const r = rowsPem[$(this).data('i')];
            if (!r || !r.editing) { return; }
            r.kondisi = $(this).find('.f-kondisi').val();
            r.status = $(this).find('.f-status').val();
            r.tindak_lanjut = $(this).find('.f-tindak').val();
        });
    }

    function barisPem(r, i) {
        const ed = CAN && r.editing;
        let kondisi = esc(r.kondisi);
        let status = '';
        let tindak = esc(r.tindak_lanjut);
        let aksi = '';

        if (ed) {
            kondisi = '<textarea class="form-control form-control-sm f-kondisi" rows="2">' + esc(r.kondisi) + '</textarea>';
            status = '<select class="form-select form-select-sm f-status">'
                + '<option value="">-- Pilih --</option>'
                + '<option value="sesuai"' + (r.status === 'sesuai' ? ' selected' : '') + '>Sesuai</option>'
                + '<option value="tidak_sesuai"' + (r.status === 'tidak_sesuai' ? ' selected' : '') + '>Tidak Sesuai</option>'
                + '</select>';
            tindak = '<textarea class="form-control form-control-sm f-tindak" rows="2" placeholder="Opsional">' + esc(r.tindak_lanjut) + '</textarea>';
            aksi = '<button type="button" class="btn btn-sl-primary btn-action-sm pem-simpan"><i class="bi bi-check-lg"></i> Simpan</button> '
                + (r.id
                    ? '<button type="button" class="btn btn-sl-outline btn-action-sm pem-batal" title="Batal"><i class="bi bi-x-lg"></i></button>'
                    : '<button type="button" class="btn btn-outline-danger btn-action-sm pem-hapus" title="Hapus baris"><i class="bi bi-trash"></i></button>');
        } else {
            if (r.status === 'sesuai') { status = '<span class="badge bg-success" style="font-size: 0.72rem;">Sesuai</span>'; }
            if (r.status === 'tidak_sesuai') { status = '<span class="badge bg-danger" style="font-size: 0.72rem;">Tidak Sesuai</span>'; }
            if (CAN && r.id) {
                aksi = '<button type="button" class="btn btn-sl-outline btn-action-sm pem-edit"><i class="bi bi-pencil"></i> Edit</button> '
                    + '<button type="button" class="btn btn-outline-danger btn-action-sm pem-hapus" title="Hapus"><i class="bi bi-trash"></i></button>';
            }
        }

        const tanggal = r.tanggal ? tgl(r.tanggal) : (ed ? '<span class="text-muted" style="font-size: 0.72rem;">Otomatis saat disimpan</span>' : '');
        const petugas = r.petugas ? esc(r.petugas) : (ed ? '<span class="text-muted" style="font-size: 0.72rem;">' + esc(NAMA_PETUGAS) + '</span>' : '');

        return '<tr data-i="' + i + '">'
            + '<td class="text-center text-muted">' + (i + 1) + '</td>'
            + '<td class="text-center">' + tanggal + '</td>'
            + '<td>' + kondisi + '</td>'
            + '<td class="text-center">' + status + '</td>'
            + '<td>' + tindak + '</td>'
            + '<td>' + petugas + '</td>'
            + (CAN ? '<td class="text-center text-nowrap">' + aksi + '</td>' : '')
            + '</tr>';
    }

    function renderPem() {
        $('#tbodyPem').html(rowsPem.map(barisPem).join(''));
    }

    $('#tambahPem').on('click', function () {
        syncPem();
        rowsPem.push(blankPem());
        renderPem();
    });

    $('#hapusPem').on('click', function () {
        syncPem();

        let i = rowsPem.length - 1;
        while (i >= 0 && rowsPem[i].id) { i -= 1; }

        if (i < 0) {
            peringatan('Tidak ada baris kosong. Baris yang sudah tersimpan dihapus lewat ikon tempat sampah pada barisnya.');
            return;
        }

        rowsPem.splice(i, 1);
        renderPem();
    });

    $('#tbodyPem').on('click', '.pem-edit', function () {
        syncPem();
        const r = rowsPem[$(this).closest('tr').data('i')];
        r.backup = Object.assign({}, r);
        r.editing = true;
        renderPem();
    });

    $('#tbodyPem').on('click', '.pem-batal', function () {
        syncPem();
        const i = $(this).closest('tr').data('i');
        const b = rowsPem[i].backup;
        rowsPem[i] = Object.assign({}, b, { editing: false });
        renderPem();
    });

    $('#tbodyPem').on('click', '.pem-simpan', function () {
        syncPem();
        const i = $(this).closest('tr').data('i');
        const r = rowsPem[i];

        if (!String(r.kondisi).trim() || !r.status) {
            lengkapi('Kondisi aktual dan status kesesuaian wajib diisi.');
            return;
        }

        const payload = { kondisi_aktual: r.kondisi, status_kesesuaian: r.status, tindak_lanjut: r.tindak_lanjut };
        const req = r.id
            ? $.ajax({ url: URL_PEM + '/' + r.id, type: 'PUT', data: payload })
            : $.post(URL_PEM, payload);

        req.done(function (res) {
            rowsPem[i] = Object.assign({}, res.row, { editing: false });
            renderPem();
            sukses();
        }).fail(gagal);
    });

    $('#tbodyPem').on('click', '.pem-hapus', function () {
        syncPem();
        const i = $(this).closest('tr').data('i');
        const r = rowsPem[i];

        if (!r.id) {
            rowsPem.splice(i, 1);
            renderPem();
            return;
        }

        Swal.fire({
            title: 'Hapus Pemeriksaan?',
            text: 'Data pemeriksaan tanggal ' + (r.tanggal ? tgl(r.tanggal) : '-') + ' akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function (result) {
            if (!result.isConfirmed) { return; }
            $.ajax({ url: URL_PEM + '/' + r.id, type: 'DELETE' }).done(function () {
                rowsPem.splice(i, 1);
                renderPem();
                sukses();
            }).fail(gagal);
        });
    });

    function syncDraft() {
        if ($('#draftJumlah').length) {
            draft.jumlah = $('#draftJumlah').val();
            draft.tanggal = $('#draftTgl').val();
        }
    }

    function minBarisUse() {
        return Math.max(1, Math.ceil((penggunaan.length + (CAN ? 1 : 0)) / 2));
    }

    function jumlahBarisUse() {
        if (barisUse === null) { barisUse = MIN_USE; }
        barisUse = Math.max(barisUse, minBarisUse());
        return barisUse;
    }

    function slot(k, kanan) {
        const sep = kanan ? ' ba-sep' : '';
        const no = '<td class="text-center text-muted' + sep + '">' + (k + 1) + '</td>';

        if (k < penggunaan.length) {
            const e = penggunaan[k];

            if (CAN && editIdx === k) {
                const base = +(e.sisa + e.jumlah).toFixed(4);
                return no
                    + '<td><input type="date" id="editTgl" class="form-control form-control-sm text-center" value="' + e.tanggal + '"></td>'
                    + '<td><div class="input-group input-group-sm"><input type="number" id="editJumlah" step="any" min="0" class="form-control form-control-sm text-center in-jumlah" data-base="' + base + '" value="' + e.jumlah + '">' + addonSatuan() + '</div></td>'
                    + '<td class="text-center sisa-prev">' + numSatuan(e.sisa) + '</td>'
                    + '<td class="text-center text-nowrap">'
                    + '<button type="button" class="btn btn-sl-primary btn-action-sm use-simpan" data-k="' + k + '" title="Simpan"><i class="bi bi-check-lg"></i></button> '
                    + '<button type="button" class="btn btn-sl-outline btn-action-sm use-batal" title="Batal"><i class="bi bi-x-lg"></i></button>'
                    + '</td>';
            }

            return no
                + '<td class="text-center">' + tgl(e.tanggal) + '</td>'
                + '<td class="text-center">' + numSatuan(e.jumlah) + '</td>'
                + '<td class="text-center">' + numSatuan(e.sisa) + '</td>'
                + (CAN
                    ? '<td class="text-center text-nowrap">'
                        + '<button type="button" class="btn btn-sl-outline btn-action-sm use-edit" data-k="' + k + '" title="Edit"><i class="bi bi-pencil"></i></button> '
                        + '<button type="button" class="btn btn-outline-danger btn-action-sm use-hapus" data-k="' + k + '" title="Hapus"><i class="bi bi-trash"></i></button>'
                        + '</td>'
                    : '');
        }

        if (CAN && k === penggunaan.length) {
            return no
                + '<td><input type="date" id="draftTgl" class="form-control form-control-sm text-center" value="' + draft.tanggal + '"></td>'
                + '<td><div class="input-group input-group-sm"><input type="number" id="draftJumlah" step="any" min="0" class="form-control form-control-sm text-center in-jumlah" data-base="' + stok + '" value="' + draft.jumlah + '" placeholder="Jumlah">' + addonSatuan() + '</div></td>'
                + '<td class="text-center sisa-prev">' + numSatuan(stok) + '</td>'
                + '<td class="text-center"><button type="button" class="btn btn-sl-primary btn-action-sm use-simpan" data-k="' + k + '" title="Simpan"><i class="bi bi-check-lg"></i></button></td>';
        }

        return no + '<td></td><td></td><td></td>' + (CAN ? '<td></td>' : '');
    }

    function renderUse() {
        const R = jumlahBarisUse();
        let html = '';

        for (let r = 0; r < R; r++) {
            html += '<tr>' + slot(r, false) + slot(r + R, true) + '</tr>';
        }

        $('#tbodyUse').html(html);
        $('#tbodyUse .in-jumlah').trigger('input');
        updateStok();
    }

    function terapkanUse(res) {
        penggunaan = res.penggunaan;
        stok = res.stok;
        editIdx = null;
        draft = { tanggal: HARI_INI, jumlah: '' };
        renderUse();
        sukses();
    }

    $('#tambahUse').on('click', function () {
        syncDraft();
        barisUse = jumlahBarisUse() + 1;
        renderUse();
    });

    $('#hapusUse').on('click', function () {
        syncDraft();

        if (jumlahBarisUse() <= minBarisUse()) {
            peringatan('Baris yang berisi catatan penggunaan tidak bisa dihapus. Hapus catatannya dahulu lewat ikon tempat sampah.');
            return;
        }

        barisUse = jumlahBarisUse() - 1;
        renderUse();
    });

    $('#tbodyUse').on('input', '.in-jumlah', function () {
        const base = parseFloat($(this).data('base'));
        const v = parseFloat($(this).val());
        const cell = $(this).closest('td').next('.sisa-prev');

        if (isNaN(v)) {
            cell.removeClass('text-danger fw-bold').text(numSatuan(base));
            return;
        }

        const sisa = +(base - v).toFixed(4);
        cell.toggleClass('text-danger fw-bold', sisa < 0).text(numSatuan(sisa));
    });

    $('#tbodyUse').on('click', '.use-edit', function () {
        syncDraft();
        editIdx = Number($(this).data('k'));
        renderUse();
    });

    $('#tbodyUse').on('click', '.use-batal', function () {
        syncDraft();
        editIdx = null;
        renderUse();
    });

    $('#tbodyUse').on('click', '.use-simpan', function () {
        const k = Number($(this).data('k'));
        const isEdit = k < penggunaan.length;
        const tanggal = isEdit ? $('#editTgl').val() : $('#draftTgl').val();
        const jumlah = isEdit ? $('#editJumlah').val() : $('#draftJumlah').val();

        if (!tanggal || !(parseFloat(jumlah) > 0)) {
            lengkapi('Tanggal dan jumlah bahan acuan yang digunakan wajib diisi dengan benar.');
            return;
        }

        const payload = { tanggal_pemakaian: tanggal, jumlah_digunakan: jumlah };
        const req = isEdit
            ? $.ajax({ url: URL_USE + '/' + penggunaan[k].id, type: 'PUT', data: payload })
            : $.post(URL_USE, payload);

        req.done(terapkanUse).fail(gagal);
    });

    $('#tbodyUse').on('click', '.use-hapus', function () {
        const k = Number($(this).data('k'));
        const e = penggunaan[k];

        Swal.fire({
            title: 'Hapus Catatan Penggunaan?',
            text: 'Penggunaan sejumlah ' + num(e.jumlah) + ' ' + SATUAN + ' akan dihapus dan stok dikembalikan ke Data Barang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function (result) {
            if (!result.isConfirmed) { return; }
            $.ajax({ url: URL_USE + '/' + e.id, type: 'DELETE' }).done(terapkanUse).fail(gagal);
        });
    });

    $('#cetakPdf').on('click', function () {
        window.open(URL_PDF + '?pem=' + rowsPem.length + '&use=' + jumlahBarisUse(), '_blank');
    });

    isiAwalPem();
    renderPem();
    renderUse();

    @if($errors->any() && $bisaKelola)
        new bootstrap.Modal(document.getElementById('modalEditInfo')).show();
    @endif
});
</script>
@endpush