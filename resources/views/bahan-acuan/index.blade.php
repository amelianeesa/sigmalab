@extends('layouts.app')

@section('title', 'Historical Penggunaan Bahan Acuan')

@section('content')
<style>
    .ba-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06); }
    .ba-table th { background: #f1f5f9; font-size: 0.78rem; text-transform: uppercase; color: #475569; vertical-align: middle; }
    .ba-table td { vertical-align: middle; font-size: 0.86rem; }
</style>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-0">Historical Penggunaan Bahan Acuan</h4>
            <small class="text-muted">Pemantauan kondisi penyimpanan dan riwayat pemakaian bahan acuan</small>
        </div>
        @if($bisaKelola)
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg me-1"></i> Tambah
            </button>
        @endif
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

    <div class="card ba-card">
        <div class="card-body">
            <form method="GET" action="{{ route('bahan-acuan.index') }}" class="row g-2 mb-3">
                <div class="col-md-6 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama bahan, nomor lot, lokasi...">
                        <button class="btn btn-outline-primary" type="submit">Cari</button>
                        @if($search)
                            <a href="{{ route('bahan-acuan.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover ba-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No.</th>
                            <th>Nama Bahan Acuan</th>
                            <th>Nomor Lot/Batch</th>
                            <th>Tgl Pemakaian</th>
                            <th>Tgl Kedaluwarsa</th>
                            <th>Lokasi Penyimpanan</th>
                            <th class="text-end">Sisa Stok</th>
                            <th class="text-center">Pemeriksaan</th>
                            <th class="text-center">Pemakaian</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td class="text-center">{{ $items->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $item->barang->nama_barang ?? '-' }}</td>
                                <td>{{ $item->nomor_lot }}</td>
                                <td>{{ $item->tgl_pemakaian?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $item->tgl_kedaluwarsa?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $item->lokasi_penyimpanan ?: '-' }}</td>
                                <td class="text-end">{{ $item->stok_tampil }}</td>
                                <td class="text-center"><span class="badge bg-secondary">{{ $item->pemeriksaan_count }}</span></td>
                                <td class="text-center"><span class="badge bg-secondary">{{ $item->penggunaan_count }}</span></td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('bahan-acuan.show', $item->bahan_acuan_id) }}" class="btn btn-sm btn-outline-primary" title="Buka form">
                                        <i class="bi bi-folder2-open"></i>
                                    </a>
                                    @if($bisaKelola)
                                        <form action="{{ route('bahan-acuan.destroy', $item->bahan_acuan_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" data-confirm-delete="Form bahan acuan ini akan dihapus.">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">Belum ada data bahan acuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@if($bisaKelola)
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form action="{{ route('bahan-acuan.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Bahan Acuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Nama Bahan Acuan <span class="text-danger">*</span></label>
                        <select name="barang_id" id="barangId" class="form-select" required>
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
                        <input type="text" id="infoKode" class="form-control bg-light" readonly placeholder="Otomatis">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kuantitas Bahan Acuan</label>
                        <input type="text" id="infoStok" class="form-control bg-light" readonly placeholder="Otomatis">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Kedaluwarsa</label>
                        <input type="text" id="infoExp" class="form-control bg-light" readonly placeholder="Otomatis">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Pemakaian</label>
                        <input type="date" name="tgl_pemakaian" class="form-control" value="{{ old('tgl_pemakaian', $hariIni) }}">
                        <div class="form-text">Tanggal awal pakai atau tanggal terkini.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                        <input type="text" name="lokasi_penyimpanan" class="form-control" maxlength="150" value="{{ old('lokasi_penyimpanan') }}" placeholder="Contoh: Lemari B, Rak 2">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Persyaratan Penyimpanan</label>
                        <textarea name="persyaratan_penyimpanan" class="form-control" rows="3" maxlength="2000" placeholder="Isi sesuai sertifikat CRM atau informasi produsen. Bila kosong akan ditulis: Tidak dinyatakan">{{ old('persyaratan_penyimpanan') }}</textarea>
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
@if($bisaKelola)
<script>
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