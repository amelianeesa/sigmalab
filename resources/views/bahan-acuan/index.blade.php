@extends('layouts.app')

@section('title', 'Historical Penggunaan Bahan Acuan')

@section('content')
<style>
    :root {
        --sl-primary: #1c75bc;
        --sl-primary-dark: #155a93;
        --sl-primary-soft: #e8f3fc;
        --sl-primary-border: #cde4f7;
        --sl-text-dark: #1e3a5f;
    }

    /* Perkecil skala & jarak */
    .ba-wrapper { font-size: 0.85rem; }
    .ba-title { font-size: 1.15rem; color: var(--sl-text-dark); }
    .ba-subtitle { font-size: 0.78rem; }

    /* Card seragam */
    .ba-card {
        border: 1px solid var(--sl-primary-border);
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(28, 117, 188, 0.06);
    }

    /* Tombol & Input seragam SIGMA-LAB */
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

    /* Search box lebih panjang & ramping */
    .ba-search .input-group-text,
    .ba-search .form-control,
    .ba-search .btn {
        font-size: 0.8rem;
        padding-top: 0.34rem;
        padding-bottom: 0.34rem;
        border-color: var(--sl-primary-border);
    }
    .ba-search .form-control:focus {
        border-color: var(--sl-primary);
        box-shadow: 0 0 0 0.15rem rgba(28, 117, 188, 0.15);
    }

    /* Tabel compact & warna header seragam */
    .ba-table th {
        background-color: var(--sl-primary-soft);
        color: var(--sl-text-dark);
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 0.5rem 0.6rem;
        border-bottom: 1px solid var(--sl-primary-border);
        vertical-align: middle;
        white-space: nowrap;
    }
    .ba-table td {
        vertical-align: middle;
        font-size: 0.8rem;
        padding: 0.45rem 0.6rem;
        color: #334155;
        border-bottom-color: #f1f5f9;
    }
    .ba-table tbody tr:hover {
        background-color: #f8fbff;
    }

    /* Badge jumlah seragam biru lembut */
    .badge-sl-count {
        background-color: var(--sl-primary-soft);
        color: var(--sl-primary);
        border: 1px solid var(--sl-primary-border);
        font-weight: 600;
        font-size: 0.72rem;
        padding: 0.25em 0.55em;
    }

    /* Tombol aksi kecil */
    .btn-action-sm {
        padding: 0.2rem 0.45rem;
        font-size: 0.78rem;
        border-radius: 6px;
    }

    /* Modal compact & header seragam */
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
    .ba-modal .form-text { font-size: 0.72rem; }

    /* SweetAlert2 seragam seperti halaman barang */
    .swal2-popup {
        font-size: 0.85rem !important;
        padding: 1.5rem 1.25rem 1.75rem !important;
        border-radius: 1rem !important;
        width: 30em !important;
    }
    .swal2-title {
        font-size: 1.15rem !important;
        font-weight: 700 !important;
        padding: 0 !important;
        margin-bottom: 0.4rem !important;
        color: #212529 !important;
    }
    .swal2-html-container {
        font-size: 0.85rem !important;
        color: #6c757d !important;
        margin: 0.4rem 0.25rem 0 !important;
    }
    .swal2-icon {
        width: 3.6em !important;
        height: 3.6em !important;
        margin: 0.3em auto 0.7em !important;
    }
    .swal2-icon .swal2-icon-content {
        font-size: 2em !important;
    }
    .swal2-actions {
        margin-top: 1.35rem !important;
        gap: 0.75rem !important;
    }
    .swal2-styled {
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        padding: 0.55rem 1.3rem !important;
        border-radius: 0.4rem !important;
        white-space: nowrap !important;
        line-height: 1.3 !important;
    }
</style>

<div class="container-fluid ba-wrapper">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <div>
            <h5 class="fw-bold mb-0 ba-title">Historical Penggunaan Bahan Acuan</h5>
            <small class="text-muted ba-subtitle">Pemantauan kondisi penyimpanan dan riwayat pemakaian bahan acuan</small>
        </div>
        @if($bisaKelola)
            <button type="button" class="btn btn-sl-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg me-1"></i> Tambah
            </button>
        @endif
    </div>

    @unless($bisaKelola)
        <div class="alert py-2 px-3 mb-2" style="background: var(--sl-primary-soft); border-color: var(--sl-primary-border); color: var(--sl-text-dark); font-size: 0.78rem;">
            <i class="bi bi-eye me-1"></i> Akun Anda hanya dapat melihat data. Perubahan hanya dapat dilakukan oleh Admin Aplikasi, Koordinator Laboratorium, dan Analis Lab.
        </div>
    @endunless

    @if($errors->any())
        <div class="alert alert-danger py-2 px-3 mb-2" style="font-size: 0.78rem;">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card ba-card">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bahan-acuan.index') }}" class="row g-2 mb-2 ba-search">
                <div class="col-md-8 col-lg-6">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama bahan acuan, nomor lot/batch, atau lokasi penyimpanan...">
                        <button class="btn btn-sl-outline fw-semibold" type="submit">Cari</button>
                        @if($search)
                            <a href="{{ route('bahan-acuan.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-hover ba-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 42px;">No.</th>
                            <th>Nama Bahan Acuan</th>
                            <th>Nomor Lot/Batch</th>
                            <th>Tgl Pemakaian</th>
                            <th>Tgl Kedaluwarsa</th>
                            <th>Lokasi Penyimpanan</th>
                            <th class="text-end">Sisa Stok</th>
                            <th class="text-center">Pemeriksaan</th>
                            <th class="text-center">Pemakaian</th>
                            <th class="text-center" style="width: 95px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td class="text-center text-muted">{{ $items->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold" style="color: var(--sl-text-dark);">{{ $item->barang->nama_barang ?? '-' }}</td>
                                <td>{{ $item->nomor_lot }}</td>
                                <td>{{ $item->tgl_pemakaian?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $item->tgl_kedaluwarsa?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $item->lokasi_penyimpanan ?: '-' }}</td>
                                <td class="text-end text-nowrap">{{ $item->stok_tampil }}</td>
                                <td class="text-center"><span class="badge badge-sl-count">{{ $item->pemeriksaan_count }}</span></td>
                                <td class="text-center"><span class="badge badge-sl-count">{{ $item->penggunaan_count }}</span></td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('bahan-acuan.show', $item->bahan_acuan_id) }}" class="btn btn-sl-outline btn-action-sm" title="Buka form">
                                        <i class="bi bi-folder2-open"></i>
                                    </a>
                                    @if($bisaKelola)
                                        <form action="{{ route('bahan-acuan.destroy', $item->bahan_acuan_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-action-sm"
                                                    title="Hapus"
                                                    onclick="confirmDeleteBahanAcuan(this, '{{ addslashes($item->barang->nama_barang ?? 'bahan acuan ini') }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-3">Belum ada data bahan acuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($items->hasPages())
                <div class="mt-2 d-flex justify-content-end">
                    {{ $items->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

@if($bisaKelola)
<div class="modal fade ba-modal" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form action="{{ route('bahan-acuan.store') }}" method="POST" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold mb-0"><i class="bi bi-plus-circle me-1"></i> Tambah Bahan Acuan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-3">
                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Nama Bahan Acuan <span class="text-danger">*</span></label>
                        <select name="barang_id" id="barangId" class="form-select form-select-sm" required>
                            <option value=""></option>
                            @foreach($barangOptions as $b)
                                <option value="{{ $b['id'] }}"
                                        data-kode="{{ $b['kode'] }}"
                                        data-exp="{{ $b['exp'] }}"
                                        data-satuan="{{ $b['satuan'] }}"
                                        data-stok="{{ $b['stok'] }}"
                                        @selected(old('barang_id') == $b['id'])>
                                    {{ $b['nama'] }} ({{ $b['kode'] }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Pilih atau ketik untuk mencari dari Data Inventory Barang/Bahan.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nomor Lot/Batch</label>
                        <input type="text" id="infoKode" class="form-control form-control-sm bg-light" readonly placeholder="Otomatis">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kuantitas Bahan Acuan</label>
                        <input type="text" id="infoStok" class="form-control form-control-sm bg-light" readonly placeholder="Otomatis">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Kedaluwarsa</label>
                        <input type="text" id="infoExp" class="form-control form-control-sm bg-light" readonly placeholder="Otomatis">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Pemakaian</label>
                        <input type="date" name="tgl_pemakaian" class="form-control form-control-sm" value="{{ old('tgl_pemakaian', $hariIni) }}">
                        <div class="form-text">Tanggal awal pakai atau tanggal terkini.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                        <input type="text" name="lokasi_penyimpanan" class="form-control form-control-sm" maxlength="150" value="{{ old('lokasi_penyimpanan') }}" placeholder="Contoh: Lemari B, Rak 2">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Persyaratan Penyimpanan</label>
                        <textarea name="persyaratan_penyimpanan" class="form-control form-control-sm" rows="2" maxlength="2000" placeholder="Isi sesuai sertifikat CRM atau informasi produsen. Bila kosong akan ditulis: Tidak dinyatakan">{{ old('persyaratan_penyimpanan') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sl-primary btn-sm"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if($bisaKelola)
<script>
    function confirmDeleteBahanAcuan(button, namaBahan) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: `Form bahan acuan "${namaBahan}" beserta riwayat pemeriksaan/pemakaiannya akan dihapus permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }

    $(function () {
        $('#barangId').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: '-- Pilih atau cari bahan acuan --',
            allowClear: true,
            dropdownParent: $('#modalTambah')
        });

        function isiInfo() {
            const opt = $('#barangId option:selected');
            if (!opt.val()) {
                $('#infoKode, #infoStok, #infoExp').val('');
                return;
            }
            const stok = Number(opt.data('stok')).toLocaleString('id-ID', { maximumFractionDigits: 4 });
            $('#infoKode').val(opt.data('kode'));
            $('#infoStok').val(stok + ' ' + opt.data('satuan'));
            $('#infoExp').val(opt.data('exp'));
        }

        $('#barangId').on('change', isiInfo);
        isiInfo();

        @if($errors->any() && old('barang_id'))
            new bootstrap.Modal(document.getElementById('modalTambah')).show();
        @endif
    });
</script>
@endif
@endpush