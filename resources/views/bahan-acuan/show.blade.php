@extends('layouts.app')

@section('title', 'Form Bahan Acuan')

@section('content')
<style>
    .ba-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06); }
    .ba-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: #64748b; margin-bottom: 2px; }
    .ba-value { font-size: 0.92rem; color: #1e293b; margin-bottom: 14px; white-space: pre-line; }
    .ba-table th { background: #f1f5f9; font-size: 0.76rem; text-transform: uppercase; color: #475569; vertical-align: middle; text-align: center; }
    .ba-table td { vertical-align: middle; font-size: 0.85rem; }
    .ba-table .form-control, .ba-table .form-select { font-size: 0.82rem; }
    .ba-sep { border-left: 3px solid #cbd5e1 !important; }
    .ba-stok { background: #eff6ff; color: #1d4ed8; border-radius: 10px; padding: 6px 14px; font-size: 0.85rem; font-weight: 600; }
</style>

@php
    $fmtTgl = fn ($d) => $d ? $d->format('d/m/Y') : '-';
    $fmtAngka = fn ($n) => rtrim(rtrim(number_format((float) $n, 4, ',', '.'), '0'), ',');
@endphp

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <a href="{{ route('bahan-acuan.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Kembali ke daftar</a>
            <h4 class="fw-bold mb-0 mt-1">Historical Penggunaan Bahan Acuan</h4>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="ba-stok"><i class="bi bi-box-seam me-1"></i> Sisa stok di Data Barang: <span class="stok-sekarang">{{ $fmtAngka($stok) }} {{ $barang->satuan ?? '' }}</span></span>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-printer me-1"></i> Cetak
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#" id="cetakPdf"><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Cetak PDF</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" id="cetakWord"><i class="bi bi-file-earmark-word text-primary me-2"></i>Cetak Word</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    @unless($bisaKelola)
        <div class="alert alert-info py-2">
            <i class="bi bi-eye me-1"></i> Akun Anda hanya dapat melihat data. Perubahan hanya dapat dilakukan oleh Admin Aplikasi, Koordinator Laboratorium, dan Analis Lab.
        </div>
    @endunless

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card ba-card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Informasi Bahan Acuan</h6>
                @if($bisaKelola)
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditInfo">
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

    <ul class="nav nav-tabs mb-3" role="tablist">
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
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered ba-table mb-3">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No.</th>
                                    <th style="width: 140px;">Tanggal Pemeriksaan</th>
                                    <th>Kondisi Aktual</th>
                                    <th style="width: 170px;">Status Kesesuaian</th>
                                    <th>Tindak Lanjut (bila Tidak Sesuai)</th>
                                    <th style="width: 160px;">Petugas (Nama/Paraf)</th>
                                    @if($bisaKelola)
                                        <th style="width: 150px;">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="tbodyPem"></tbody>
                        </table>
                    </div>
                    @if($bisaKelola)
                        <button type="button" class="btn btn-sm btn-outline-primary" id="tambahPem">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="hapusPem">
                            <i class="bi bi-dash-lg me-1"></i> Hapus Baris
                        </button>
                        <span class="text-muted small ms-2">Hapus Baris menghapus baris kosong paling bawah.</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tabPenggunaan" role="tabpanel">
            <div class="card ba-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered ba-table mb-3">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">No.</th>
                                    <th style="width: 120px;">Tanggal</th>
                                    <th>Jumlah Bahan Acuan yang Digunakan</th>
                                    <th>Sisa Bahan Acuan</th>
                                    @if($bisaKelola)
                                        <th style="width: 85px;">Aksi</th>
                                    @endif
                                    <th class="ba-sep" style="width: 45px;">No.</th>
                                    <th style="width: 120px;">Tanggal</th>
                                    <th>Jumlah Bahan Acuan yang Digunakan</th>
                                    <th>Sisa Bahan Acuan</th>
                                    @if($bisaKelola)
                                        <th style="width: 85px;">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="tbodyUse"></tbody>
                        </table>
                    </div>
                    @if($bisaKelola)
                        <button type="button" class="btn btn-sm btn-outline-primary" id="tambahUse">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="hapusUse">
                            <i class="bi bi-dash-lg me-1"></i> Hapus Baris
                        </button>
                        <span class="text-muted small ms-2">Jumlah yang disimpan otomatis dicatat sebagai pengeluaran di Data Barang. Hapus Baris hanya menghapus baris kosong paling bawah.</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($bisaKelola)
<div class="modal fade" id="modalEditInfo" tabindex="-1" aria-hidden="true">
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
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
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
    const URL_WORD = @json(route('bahan-acuan.cetak.word', $form->bahan_acuan_id));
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
    const pesanError = function (xhr) {
        const j = xhr.responseJSON || {};
        if (j.errors) { return Object.values(j.errors)[0][0]; }
        return j.message || 'Terjadi kesalahan, silakan coba lagi.';
    };
    const gagal = function (xhr) { Swal.fire({ icon: 'error', title: 'Gagal', text: pesanError(xhr) }); };
    const sukses = function () {
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Tersimpan', showConfirmButton: false, timer: 1400 });
    };
    const peringatan = function (teks) {
        Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: teks, showConfirmButton: false, timer: 3500 });
    };
    const lengkapi = function (teks) { Swal.fire({ icon: 'warning', title: 'Data belum lengkap', text: teks }); };

    function updateStok() {
        $('.stok-sekarang').text(num(stok) + ' ' + SATUAN);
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
            aksi = '<button type="button" class="btn btn-primary btn-sm pem-simpan"><i class="bi bi-check-lg"></i> Simpan</button> '
                + (r.id
                    ? '<button type="button" class="btn btn-outline-secondary btn-sm pem-batal" title="Batal"><i class="bi bi-x-lg"></i></button>'
                    : '<button type="button" class="btn btn-outline-danger btn-sm pem-hapus" title="Hapus baris"><i class="bi bi-trash"></i></button>');
        } else {
            if (r.status === 'sesuai') { status = '<span class="badge bg-success">Sesuai</span>'; }
            if (r.status === 'tidak_sesuai') { status = '<span class="badge bg-danger">Tidak Sesuai</span>'; }
            if (CAN && r.id) {
                aksi = '<button type="button" class="btn btn-outline-primary btn-sm pem-edit"><i class="bi bi-pencil"></i> Edit</button> '
                    + '<button type="button" class="btn btn-outline-danger btn-sm pem-hapus" title="Hapus"><i class="bi bi-trash"></i></button>';
            }
        }

        const tanggal = r.tanggal ? tgl(r.tanggal) : (ed ? '<span class="text-muted small">Otomatis saat disimpan</span>' : '');
        const petugas = r.petugas ? esc(r.petugas) : (ed ? '<span class="text-muted small">' + esc(NAMA_PETUGAS) + '</span>' : '');

        return '<tr data-i="' + i + '">'
            + '<td class="text-center">' + (i + 1) + '</td>'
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
            title: 'Hapus baris pemeriksaan?',
            text: 'Data pemeriksaan ini akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, Hapus'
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
                    + '<td><input type="date" id="editTgl" class="form-control form-control-sm" value="' + e.tanggal + '"></td>'
                    + '<td><input type="number" id="editJumlah" step="any" min="0" class="form-control form-control-sm in-jumlah" data-base="' + base + '" value="' + e.jumlah + '"></td>'
                    + '<td class="text-end sisa-prev">' + num(e.sisa) + '</td>'
                    + '<td class="text-center text-nowrap">'
                    + '<button type="button" class="btn btn-primary btn-sm use-simpan" data-k="' + k + '" title="Simpan"><i class="bi bi-check-lg"></i></button> '
                    + '<button type="button" class="btn btn-outline-secondary btn-sm use-batal" title="Batal"><i class="bi bi-x-lg"></i></button>'
                    + '</td>';
            }

            return no
                + '<td class="text-center">' + tgl(e.tanggal) + '</td>'
                + '<td class="text-end">' + num(e.jumlah) + '</td>'
                + '<td class="text-end">' + num(e.sisa) + '</td>'
                + (CAN
                    ? '<td class="text-center text-nowrap">'
                        + '<button type="button" class="btn btn-outline-primary btn-sm use-edit" data-k="' + k + '" title="Edit"><i class="bi bi-pencil"></i></button> '
                        + '<button type="button" class="btn btn-outline-danger btn-sm use-hapus" data-k="' + k + '" title="Hapus"><i class="bi bi-trash"></i></button>'
                        + '</td>'
                    : '');
        }

        if (CAN && k === penggunaan.length) {
            return no
                + '<td><input type="date" id="draftTgl" class="form-control form-control-sm" value="' + draft.tanggal + '"></td>'
                + '<td><input type="number" id="draftJumlah" step="any" min="0" class="form-control form-control-sm in-jumlah" data-base="' + stok + '" value="' + draft.jumlah + '" placeholder="Jumlah"></td>'
                + '<td class="text-end sisa-prev">' + num(stok) + '</td>'
                + '<td class="text-center"><button type="button" class="btn btn-primary btn-sm use-simpan" data-k="' + k + '" title="Simpan"><i class="bi bi-check-lg"></i></button></td>';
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
            cell.removeClass('text-danger fw-bold').text(num(base));
            return;
        }

        const sisa = +(base - v).toFixed(4);
        cell.toggleClass('text-danger fw-bold', sisa < 0).text(num(sisa));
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
            title: 'Hapus catatan penggunaan?',
            text: 'Stok sebanyak ' + num(e.jumlah) + ' ' + SATUAN + ' akan dikembalikan ke Data Barang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, Hapus'
        }).then(function (result) {
            if (!result.isConfirmed) { return; }
            $.ajax({ url: URL_USE + '/' + e.id, type: 'DELETE' }).done(terapkanUse).fail(gagal);
        });
    });

    function urlCetak(dasar) {
        return dasar + '?pem=' + rowsPem.length + '&use=' + jumlahBarisUse();
    }

    $('#cetakPdf').on('click', function (e) {
        e.preventDefault();
        window.open(urlCetak(URL_PDF), '_blank');
    });

    $('#cetakWord').on('click', function (e) {
        e.preventDefault();
        window.location.href = urlCetak(URL_WORD);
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