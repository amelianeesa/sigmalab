@extends('layouts.app')
@section('title', 'Daftar - Monitoring Ruangan')

@push('styles')
<style>
    .dashboard-container {
        padding: 10px 20px !important;
    }
    .bg-sesi-pagi {
        background-color: #e3f2fd !important;
    }
    .bg-sesi-sore {
        background-color: #e8f5e9 !important;
    }
    .select2-results__options {
        max-height: 160px !important;
        overflow-y: auto !important;
    }
    .card-body {
        padding: 10px !important;
    }

    .table-responsive[style*="max-height"] {
        max-height: 110px !important;
    }
    .select2-container--bootstrap-5 .select2-dropdown {
        top: 100% !important;
        bottom: auto !important;
        margin-top: 2px !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown .select2-search {
        display: none !important;
    }
    .select2-container--bootstrap-5 .select2-search--dropdown {
        padding: 0 !important;
        display: none !important;
    }

    .filter-select-wrap {
        position: relative;
    }
    .filter-select-wrap > .select2-container:not(.select2) {
        top: 100% !important;
        bottom: auto !important;
        left: 0 !important;
        right: auto !important;
        margin-top: 2px;
        width: 100% !important;
    }
    #filterForm .select2-container--bootstrap-5 .select2-selection {
        min-height: 28px !important;
        padding: 0.15rem 1.75rem 0.15rem 0.5rem !important;
        font-size: 0.75rem !important;
    }
    #filterForm .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 1.5 !important;
        padding: 0 !important;
    }
    #filterForm .select2-container--bootstrap-5 .select2-results__option {
        display: flex;
        align-items: center;
        min-height: 1.6rem;
        padding: 0 0.6rem !important;
        font-size: 0.72rem !important;
        line-height: 1.2 !important;
    }
    .select2-bulan-dropdown .select2-results__options {
        max-height: 9.6rem !important;
        overflow-y: auto !important;
    }

    input[type="date"].form-control-sm {
        padding: 2px 6px !important;
        font-size: 0.72rem !important;
    }
    #tabelTemperature th, #tabelTemperature td,
    #tabelHumidity th, #tabelHumidity td {
        padding: 2px 4px !important;
        font-size: 0.68rem !important;
    }

    .dashboard-container input::placeholder,
    .dashboard-container input::-webkit-input-placeholder,
    .dashboard-container input::-moz-placeholder,
    .dashboard-container input:-ms-input-placeholder {
        color: #adb5bd !important;
        opacity: 0.12 !important;
    }
    .dashboard-container input:focus::placeholder {
        opacity: 0 !important;
    }

    .input-luar-batas {
        border: 1px solid #dc3545 !important;
        background-image: none !important;
    }
    .input-luar-batas:focus {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.15rem rgba(220, 53, 69, 0.25) !important;
    }

    .header-action-btns {
        display: flex !important;
        gap: 10px !important;
        align-items: center;
    }

    .dashboard-container .tabel-monitoring td.paraf-col {
        min-width: 130px;
        max-width: 160px;
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: anywhere;
        line-height: 1.25;
    }

    .dashboard-container .tabel-monitoring tr.baris-terkunci input.form-control {
        background-color: #e9ecef !important;
        cursor: not-allowed;
    }

    .label-syarat {
        width: 160px;
    }
    .group-syarat .input-syarat {
        width: 90px;
    }

    @media (max-width: 768px) {
        .label-syarat {
            width: 100%;
        }
        .group-syarat {
            width: 100%;
        }
        .group-syarat .input-syarat {
            flex: 1 1 0;
            width: auto !important;
            min-width: 0 !important;
        }
        .peringatan-syarat {
            width: 100%;
            display: block;
        }
        .btn-simpan-syarat {
            width: 100%;
            padding: 6px 10px !important;
        }

        .dashboard-container {
            padding: 4px 4px !important;
        }

        .dashboard-container .card-body {
            padding: 8px 6px !important;
        }
    }

    .dashboard-container .tabel-monitoring thead th,
    .dashboard-container .tabel-monitoring thead th:first-child {
        background-color: #1e88d6 !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.35) !important;
        font-weight: 600;
    }

    .dashboard-container .tabel-monitoring tbody td .btn-success {
        border-radius: 6px !important;
        min-width: 30px;
        min-height: 26px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    @media (max-width: 768px) {

        .btn-toggle-acuan {
            width: 100% !important;
            max-width: 100% !important;
            font-size: 0.75rem !important;
            padding: 6px 10px !important;
            text-align: center !important;
        }

        .card-body .d-flex.justify-content-between.align-items-center {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 10px;
        }

        .table th, .table td {
            padding: 2px 1px !important;
            font-size: 0.58rem !important;
        }
        .header-action-container {
            flex-direction: column !important;
            align-items: stretch !important;
        }
        .header-action-btns {
            width: 100% !important;
            display: flex !important;
            gap: 10px !important;
            margin-top: 8px !important;
        }
        .header-action-btns .btn {
            flex: 1 !important;
            font-size: 0.68rem !important;
            padding: 6px 4px !important;
            text-align: center;
        }

        .table-responsive {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }
        .tabel-monitoring td input[inputmode="decimal"],
        .tabel-monitoring td input[type="text"] {
            width: 100% !important;
            min-width: 65px !important;
            box-sizing: border-box !important;
            padding: 2px 4px !important;
            text-align: center;
        }
        .tabel-monitoring th:first-child,
        .tabel-monitoring td:first-child {
            position: sticky;
            left: 0;
            z-index: 2;
            background-color: #f8f9fa !important;
        }
        #tabelTemperature input, #tabelHumidity input {
            min-width: 55px;
        }
        #filterForm .col-md-3, #filterForm .col-md-2 {
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .dashboard-container .tabel-monitoring {
            min-width: 980px;
            table-layout: auto;
        }

        .dashboard-container .tabel-monitoring thead th.waktu-pagi-col,
        .dashboard-container .tabel-monitoring thead th.waktu-sore-col {
            width: 96px !important;
            min-width: 96px !important;
            max-width: none !important;
            padding: 2px 4px !important;
        }

        .dashboard-container .tabel-monitoring tbody td:nth-of-type(2),
        .dashboard-container .tabel-monitoring tbody td:nth-of-type(3) {
            width: 96px !important;
            min-width: 96px !important;
            padding: 2px 4px !important;
        }

        .dashboard-container .tabel-monitoring tbody td:nth-of-type(2) input,
        .dashboard-container .tabel-monitoring tbody td:nth-of-type(3) input {
            width: 100% !important;
            min-width: 80px !important;
            padding: 2px 4px !important;
            font-size: 0.75rem !important;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<style>
    html body .dashboard-container table.tabel-monitoring thead tr th,
    html body .dashboard-container table.tabel-monitoring thead tr th:first-child {
        background: #1e88d6 !important;
        background-color: #1e88d6 !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.35) !important;
        box-shadow: none !important;
        font-weight: 600;
    }

    html body .dashboard-container table.tabel-monitoring tbody tr td button.btn.btn-success {
        border-radius: 6px !important;
        min-width: 30px;
        min-height: 26px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
<div class="container-fluid dashboard-container">
    <div class="d-flex justify-content-between align-items-center mb-3 header-action-container flex-wrap">
        <div>
            <h4 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">
                 Pencatatan Monitoring Suhu dan Kelembaban Udara
            </h4>
        </div>
        <div class="header-action-btns d-flex" style="gap: 5px !important;">
            <a href="{{ route('inventori.monitoring.index') }}" class="btn text-white btn-sm py-1 px-2 shadow-sm" style="font-size: 0.72rem; background-color: var(--sl-primary);"><i class="fas fa-sync-alt me-1"></i> Refresh Data</a>
            @if(isset($alatId) && $alatId && isset($ruangan) && $ruangan)
                <a href="{{ route('inventori.monitoring.exportPdf', ['alat_id' => $alatId, 'nama_ruangan' => $ruangan, 'bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="btn btn-danger btn-sm py-1 px-2" style="font-size: 0.72rem;"><i class="fas fa-file-pdf me-1"></i> Unduh Rekapan PDF</a>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3 bg-light">
        <div class="card-body p-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 0.85rem;"><i class="fas fa-sliders-h text-primary me-2"></i>Manajemen Titik Acuan Kalibrasi & Dokumen Referensi</h6>
                    <p class="text-muted small mb-0" style="font-size: 0.7rem;">Klik tombol di sebelah kanan untuk membuka atau menyembunyikan detail titik acuan dan dokumen.</p>
                </div>
                <button class="btn btn-outline-secondary btn-sm fw-bold px-2 py-1 shadow-sm btn-toggle-acuan" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTitikAcuan" aria-expanded="false" aria-controls="collapseTitikAcuan" style="font-size: 0.7rem;">
                    <i class="fas fa-chevron-down me-1"></i> <span class="btn-text-label">Sembunyikan / Tampilkan</span>
                </button>
            </div>
            <div class="collapse show mt-2" id="collapseTitikAcuan">
                @if(isset($alatAktif) && $alatAktif)
                    @php
                        $idAlat = $alatAktif->alat_id ?? $alatAktif->id;
                        $hasAnyKalibrasi = isset($titikKalibrasiList) && count($titikKalibrasiList) > 0;

                        $tglKalibVal = $kalibrasiTerakhir?->tgl_kalibrasi ? \Carbon\Carbon::parse($kalibrasiTerakhir->tgl_kalibrasi)->format('Y-m-d') : '';
                        $tglExpVal   = $kalibrasiTerakhir?->tgl_akhir ? \Carbon\Carbon::parse($kalibrasiTerakhir->tgl_akhir)->format('Y-m-d') : '';

                        $isExpired        = $tglExpVal !== '' && $tglExpVal < date('Y-m-d');
                        $kalibrasiLengkap = $tglKalibVal !== '' && $tglExpVal !== '';
                    @endphp

                    @if($periodeBulan->count() > 1)
                        <div class="d-flex align-items-center flex-wrap gap-1 mb-2">
                            <small class="fw-bold text-secondary me-1" style="font-size: 10px;">PERIODE KALIBRASI BULAN INI:</small>
                            @foreach($periodeBulan as $periode)
                                <a href="{{ request()->fullUrlWithQuery(['periode' => $periode['kunci']]) }}" class="btn btn-sm py-0 px-2 {{ $periode['kunci'] === $periodeAktif['kunci'] ? 'btn-primary' : 'btn-outline-primary' }}" style="font-size: 0.68rem;">
                                    {{ \Carbon\Carbon::parse($periode['mulai'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($periode['akhir'])->format('d/m/Y') }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if($periodeAktif)
                    <form action="{{ route('inventori.monitoring.storeKalibrasi', $idAlat) }}" method="POST">
                        @csrf
                        <input type="hidden" name="periode" value="{{ $periodeAktif['kunci'] }}">
                        <div class="bg-white p-2 rounded border shadow-sm mb-2">
                            <div class="row align-items-center g-2">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary mb-1" style="font-size: 10px;"><i class="fas fa-calendar-alt text-primary me-1"></i> TANGGAL KALIBRASI ALAT</label>
                                    <input type="date" value="{{ $periodeAktif['mulai'] }}" class="form-control form-control-sm bg-light fw-bold text-dark py-1" style="font-size: 0.75rem;" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary mb-1" style="font-size: 10px;"><i class="fas fa-hourglass-end text-danger me-1"></i> MASA BERLAKU (EXPIRED DATE)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="date" value="{{ $periodeAktif['akhir'] }}" class="form-control form-control-sm bg-light fw-bold text-dark py-1" style="font-size: 0.75rem;" readonly>
                                        @if($periodeAktif['akhir'] < date('Y-m-d'))
                                            <span class="badge bg-danger d-flex align-items-center px-2" style="font-size: 9px;"><i class="fas fa-exclamation-triangle me-1"></i> EXPIRED</span>
                                        @else
                                            <span class="badge bg-success d-flex align-items-center px-2" style="font-size: 9px;"><i class="fas fa-check-circle me-1"></i> AKTIF</span>
                                        <input type="date" name="tanggal_expired" value="{{ $tglExpVal }}" class="form-control form-control-sm bg-light fw-bold text-dark py-1" style="font-size: 0.75rem;" readonly>
                                        @if($tglExpVal !== '')
                                            @if($isExpired)
                                                <span class="badge bg-danger d-flex align-items-center px-2" style="font-size: 9px;"><i class="fas fa-exclamation-triangle me-1"></i> EXPIRED</span>
                                            @else
                                                <span class="badge bg-success d-flex align-items-center px-2" style="font-size: 9px;"><i class="fas fa-check-circle me-1"></i> AKTIF</span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if($titikKalibrasiList->isEmpty())
                                <small class="text-danger d-block mt-1" style="font-size: 10px;">
                                    <i class="fas fa-exclamation-circle me-1"></i> Titik acuan untuk periode kalibrasi ini belum ada. Silakan input titik acuan baru.
                            @if(!$kalibrasiLengkap)
                                <small class="text-danger d-block mt-1" style="font-size: 10px;">
                                    <i class="fas fa-exclamation-circle me-1"></i> Data kalibrasi alat ini belum lengkap. <a href="{{ route('alat.input-kalibrasi', $idAlat) }}" class="fw-bold">Input data kalibrasi</a>
                                </small>
                            @endif
                        </div>

                        <div class="row g-2">
                            <div class="col-md-6">
                                <div class="card border shadow-sm">
                                    <div class="card-header bg-warning bg-opacity-10 py-1 fw-bold text-dark small text-center" style="font-size: 0.75rem;">
                                        TEMPERATURE (Suhu)
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="table-responsive bg-white rounded mb-2" style="max-height: 150px; overflow-y: auto;">
                                            <table class="table table-sm table-bordered text-center align-middle mb-0" id="tabelTemperature" style="font-size: 0.7rem;">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Equipment Reading</th>
                                                        <th>Standard Reading</th>
                                                        @if($canManage)
                                                        <th style="width: 35px;">Aksi</th>
                                                        @endif
                                                    </tr>
                                                </thead>
                                                <tbody class="align-middle">
                                                    @php $hasTemp = false; @endphp
                                                    @if(isset($titikKalibrasiList) && count($titikKalibrasiList) > 0)
                                                        @foreach($titikKalibrasiList as $titik)
                                                            @if(strtolower($titik->kategori) == 'temperature')
                                                                @php $hasTemp = true; @endphp
                                                                <tr>
                                                                    <td>{{ $titik->equipment_reading }}</td>
                                                                    <td>{{ $titik->standard_reading }}</td>
                                                                    @if($canManage)
                                                                    <td>
                                                                        <button type="button" class="btn btn-sm text-danger p-0 border-0 bg-transparent btn-hapus-titik" data-id="{{ $titik->titik_kalibrasi_id }}" title="Hapus"><i class="fas fa-trash"></i></button>
                                                                    </td>
                                                                    @endif
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @endif

                                                    @if(!$hasTemp && $canManage)
                                                    <tr>
                                                        <td><input type="text" inputmode="decimal" autocomplete="off" name="temperature_equipment[]" class="form-control form-control-sm text-center py-0" placeholder="0.00" style="font-size: 0.7rem;"></td>
                                                        <td><input type="text" inputmode="decimal" autocomplete="off" name="temperature_standard[]" class="form-control form-control-sm text-center py-0" placeholder="0.00" style="font-size: 0.7rem;"></td>
                                                        <td><button type="button" class="btn btn-sm text-danger p-0 border-0 bg-transparent hapus-baris"><i class="fas fa-times"></i></button></td>
                                                    </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                        @if($canManage)
                                        <button type="button" id="tambahTemperature" class="btn btn-outline-warning btn-sm w-100 text-dark fw-bold py-1" style="font-size: 0.7rem;"><i class="fas fa-plus me-1"></i> Tambah Baris Temperature</button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card border shadow-sm">
                                    <div class="card-header bg-success bg-opacity-10 py-1 fw-bold text-dark small text-center" style="font-size: 0.75rem;">
                                        HUMIDITY (Kelembaban)
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="table-responsive bg-white rounded mb-2" style="max-height: 150px; overflow-y: auto;">
                                            <table class="table table-sm table-bordered text-center align-middle mb-0" id="tabelHumidity" style="font-size: 0.7rem;">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Equipment Reading</th>
                                                        <th>Standard Reading</th>
                                                        @if($canManage)
                                                        <th style="width: 35px;">Aksi</th>
                                                        @endif
                                                    </tr>
                                                </thead>
                                                <tbody class="align-middle">
                                                    @php $hasHumidity = false; @endphp
                                                    @if(isset($titikKalibrasiList) && count($titikKalibrasiList) > 0)
                                                        @foreach($titikKalibrasiList as $titik)
                                                            @if(strtolower($titik->kategori) == 'humidity')
                                                                @php $hasHumidity = true; @endphp
                                                                <tr>
                                                                    <td>{{ $titik->equipment_reading }}</td>
                                                                    <td>{{ $titik->standard_reading }}</td>
                                                                    @if($canManage)
                                                                    <td>
                                                                        <button type="button" class="btn btn-sm text-danger p-0 border-0 bg-transparent btn-hapus-titik" data-id="{{ $titik->titik_kalibrasi_id }}" title="Hapus"><i class="fas fa-trash"></i></button>
                                                                    </td>
                                                                    @endif
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @endif

                                                    @if(!$hasHumidity && $canManage)
                                                    <tr>
                                                        <td><input type="text" inputmode="decimal" autocomplete="off" name="humidity_equipment[]" class="form-control form-control-sm text-center py-0" placeholder="0.00" style="font-size: 0.7rem;"></td>
                                                        <td><input type="text" inputmode="decimal" autocomplete="off" name="humidity_standard[]" class="form-control form-control-sm text-center py-0" placeholder="0.00" style="font-size: 0.7rem;"></td>
                                                        <td><button type="button" class="btn btn-sm text-danger p-0 border-0 bg-transparent hapus-baris"><i class="fas fa-times"></i></button></td>
                                                    </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                        @if($canManage)
                                        <button type="button" id="tambahHumidity" class="btn btn-outline-success btn-sm w-100 fw-bold py-1" style="font-size: 0.7rem;"><i class="fas fa-plus me-1"></i> Tambah Baris Humidity</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($canManage)
                        <div class="mt-2 text-end">
                            <button type="submit" class="btn btn-success btn-sm px-3 py-1 fw-bold" style="font-size: 0.72rem;" {{ !$kalibrasiLengkap ? 'disabled' : '' }}><i class="fas fa-save me-1"></i> Simpan Titik Acuan</button>
                        </div>
                        @endif
                    </form>

                    @if($canManage && isset($titikKalibrasiList) && count($titikKalibrasiList) > 0)
                        @foreach($titikKalibrasiList as $titik)
                            <form id="delete-form-{{ $titik->titik_kalibrasi_id }}" action="{{ route('inventori.monitoring.destroyKalibrasi', $titik->titik_kalibrasi_id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endforeach
                    @endif
                    @else
                        <div class="alert alert-warning py-2 px-2 mb-0 small" style="font-size: 0.75rem;">
                            <i class="fas fa-exclamation-circle me-1"></i> Belum ada data kalibrasi alat ini yang berlaku pada <strong>{{ $bulan }} {{ $tahun }}</strong>.
                            <a href="{{ route('alat.input-kalibrasi', $idAlat) }}" class="fw-bold">Input data kalibrasi</a>, lalu isi titik acuan untuk periode tersebut.
                        </div>
                    @endif

                    <div class="card border bg-white shadow-sm mt-3">
                        <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark small" style="font-size: 0.75rem;"><i class="fas fa-file-alt text-primary me-1"></i> DOKUMEN REFERENSI RUANGAN</span>
                            <span class="badge bg-primary" style="font-size: 10px;">{{ isset($dokumenList) ? count($dokumenList) : 0 }} File</span>
                        </div>
                        <div class="card-body p-3">
                            <div class="row g-3">
                                @if($canManage)
                                <div class="col-md-5 border-end pe-md-3">
                                    <form action="{{ route('inventori.monitoring.uploadReferensi') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="nama_ruangan" value="{{ $ruangan }}">
                                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                                        <input type="hidden" name="alat_id" value="{{ $alatId }}">

                                        <label class="form-label fw-bold text-secondary mb-1" style="font-size: 11px;">UNGGAH DOKUMEN BARU</label>
                                        <div class="input-group input-group-sm mb-1">
                                            <input type="file" class="form-control form-control-sm" name="dokumen_referensi" required accept=".pdf,.doc,.docx,.jpg,.png" {{ empty($ruangan) ? 'disabled' : '' }} style="font-size: 0.72rem;">
                                            <button type="submit" class="btn text-white btn-sm fw-bold px-3 shadow-sm" {{ empty($ruangan) ? 'disabled' : '' }} style="font-size: 0.72rem; background-color: var(--sl-primary);">
                                                <i class="fas fa-upload me-1"></i> Unggah
                                            </button>
                                        </div>
                                        @if(empty($ruangan))
                                            <small class="text-danger" style="font-size: 10px;">Pilih nama ruangan terlebih dahulu pada filter di bawah.</small>
                                        @endif
                                    </form>
                                </div>
                                @endif

                                <div class="{{ $canManage ? 'col-md-7 ps-md-3' : 'col-md-12' }}">
                                    <label class="form-label fw-bold text-secondary mb-1" style="font-size: 11px;">DAFTAR DOKUMEN TERSEDIA</label>
                                    <div class="table-responsive rounded border" style="max-height: 120px; overflow-y: auto;">
                                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.72rem;">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-2">Nama File</th>
                                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(isset($dokumenList) && count($dokumenList) > 0)
                                                    @foreach($dokumenList as $doc)
                                                        <tr>
                                                            <td class="ps-2 text-truncate" style="max-width: 200px;" title="{{ $doc->nama_file_asli ?? basename($doc->file_path) }}">
                                                                <i class="fas fa-file-alt text-secondary me-1"></i> {{ $doc->nama_file_asli ?? basename($doc->file_path) }}
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm text-white px-1.5 py-0" style="font-size: 10px; background-color: var(--sl-primary);" title="Lihat">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                                @if($canManage)
                                                                <button type="button" class="btn btn-warning btn-sm text-dark px-1.5 py-0" style="font-size: 10px;" data-bs-toggle="modal" data-bs-target="#editDocModal-{{ $doc->dokumen_id }}" title="Ganti/Edit">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-danger btn-sm px-1.5 py-0 btn-hapus-doc" data-id="{{ $doc->dokumen_id }}" style="font-size: 10px;" title="Hapus">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="2" class="text-center text-muted py-2">Belum ada dokumen referensi.</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($canManage && isset($dokumenList))
                    @foreach($dokumenList as $doc)
                        <form id="delete-doc-{{ $doc->dokumen_id }}" action="{{ route('inventori.monitoring.destroyReferensi', $doc->dokumen_id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div class="modal fade" id="editDocModal-{{ $doc->dokumen_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('inventori.monitoring.updateReferensi', $doc->dokumen_id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header py-1 px-3 text-white" style="background-color: var(--sl-primary);">
                                            <h6 class="modal-title fw-bold" style="font-size: 0.85rem;">Edit / Ganti Dokumen Referensi</h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-start p-3">
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold">Nama / Keterangan File</label>
                                                <input type="text" class="form-control form-control-sm" name="nama_file_asli" value="{{ $doc->nama_file_asli ?? basename($doc->file_path) }}" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold">Ganti File Baru (Opsional)</label>
                                                <input type="file" class="form-control form-control-sm" name="dokumen_referensi" accept=".pdf,.doc,.docx,.jpg,.png">
                                                <small class="text-muted" style="font-size: 10px;">Biarkan kosong jika tidak ingin mengganti file fisiknya.</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-1 px-3">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn text-white btn-sm shadow-sm" style="background-color: var(--sl-primary);">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    @endif
                @else
                    <div class="alert alert-warning py-1 px-2 mb-0 small" style="font-size: 0.75rem;">
                        <i class="fas fa-exclamation-circle me-1"></i> Silakan pilih <strong>Pilih Alat</strong> terlebih dahulu pada filter di bawah untuk mengatur titik kalibrasi alat tersebut
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-2">
            <form method="GET" action="{{ route('inventori.monitoring.index') }}" id="filterForm" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="fw-bold text-muted small" style="font-size: 0.7rem;">PILIH ALAT</label>
                    <div id="wrapAlat" class="filter-select-wrap">
                        <select name="alat_id" id="selectAlat" class="form-select form-select-sm">
                            <option value="">-- Pilih Alat --</option>
                            @foreach($daftarAlat as $alat)
                                <option value="{{ $alat->alat_id ?? $alat->id }}" {{ $alatId == ($alat->alat_id ?? $alat->id) ? 'selected' : '' }}>
                                    {{ $alat->nama_alat }} ({{ $alat->kode_alat ?? '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="fw-bold text-muted small" style="font-size: 0.7rem;">NAMA RUANGAN</label>
                    <input type="text" name="nama_ruangan" value="{{ $ruangan }}" placeholder="Input Ruangan" class="form-control form-control-sm py-1" style="font-size: 0.75rem;">
                </div>

                <div class="col-md-2">
                    <label class="fw-bold text-muted small" style="font-size: 0.7rem;">BULAN</label>
                    <div id="wrapBulan" class="filter-select-wrap">
                        <select name="bulan" id="selectBulan" class="form-select form-select-sm">
                            @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $b)
                                <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <label class="fw-bold text-muted small" style="font-size: 0.7rem;">TAHUN</label>
                    <input type="text" inputmode="numeric" maxlength="4" autocomplete="off" name="tahun" value="{{ $tahun }}" class="form-control form-control-sm py-1" style="font-size: 0.75rem;">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn text-white btn-sm w-100 py-1 shadow-sm" style="font-size: 0.72rem; background-color: var(--sl-primary);"><i class="fas fa-search me-1"></i> Tampilkan</button>
                </div>
            </form>

            <hr class="my-2">
            @include('monitoring_ruangan.peralatan-ruangan')
            @if($ruangan && $periodeAktif)
            <form method="POST" action="{{ route('inventori.monitoring.updatePersyaratan') }}" class="text-secondary small" style="font-size: 0.72rem;">
                @csrf
                <input type="hidden" name="nama_ruangan" value="{{ $ruangan }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">

                <input type="hidden" name="alat_id" value="{{ $alatId }}">
                <input type="hidden" name="periode" value="{{ $periodeAktif['kunci'] }}">

                <div class="mb-2 fw-bold text-primary" style="font-size: 0.7rem;">
                    Berlaku untuk periode kalibrasi {{ \Carbon\Carbon::parse($periodeAktif['mulai'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($periodeAktif['akhir'])->format('d/m/Y') }}
            <div class="row text-secondary small align-items-center" style="font-size: 0.72rem;">
                <div class="col-md-12">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <strong style="width: 160px;">Persyaratan Suhu:</strong>
                        <input type="text" id="inputPersyaratanSuhu" value="{{ $persyaratanSuhu }}" class="form-control form-control-sm w-50 py-0.5" placeholder="Otomatis dari acuan suhu" style="font-size: 0.72rem;" {{ !$canManage ? 'readonly' : '' }}>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-0">
                        <strong style="width: 160px;">Persyaratan Kelembaban:</strong>
                        <input type="text" id="inputPersyaratanKelembaban" value="{{ $persyaratanKelembaban }}" class="form-control form-control-sm w-50 py-0.5" placeholder="Otomatis dari acuan humidity" style="font-size: 0.72rem;" {{ !$canManage ? 'readonly' : '' }}>
                    </div>
                </div>

                @foreach([
                    ['Persyaratan Suhu', 'suhu', '°C', $batasAcuan['suhuMin'], $batasAcuan['suhuMax']],
                    ['Persyaratan Kelembaban', 'kelembaban', '%', $batasAcuan['lembapMin'], $batasAcuan['lembapMax']],
                ] as [$judul, $nama, $satuan, $acuanMin, $acuanMax])
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap baris-syarat">
                        <strong class="label-syarat">{{ $judul }}:</strong>
                        <div class="d-flex align-items-center gap-2 group-syarat">
                            <input type="text" inputmode="decimal" autocomplete="off" name="{{ $nama }}_min" value="{{ old($nama . '_min', $persyaratan?->{$nama . '_min'}) }}" class="form-control form-control-sm text-center input-syarat" data-acuan-min="{{ $acuanMin }}" data-acuan-max="{{ $acuanMax }}" placeholder="Min" style="font-size: 0.72rem;" {{ !$canManage ? 'readonly' : '' }}>
                            <span>-</span>
                            <input type="text" inputmode="decimal" autocomplete="off" name="{{ $nama }}_max" value="{{ old($nama . '_max', $persyaratan?->{$nama . '_max'}) }}" class="form-control form-control-sm text-center input-syarat" data-acuan-min="{{ $acuanMin }}" data-acuan-max="{{ $acuanMax }}" placeholder="Max" style="font-size: 0.72rem;" {{ !$canManage ? 'readonly' : '' }}>
                            <span>{{ $satuan }}</span>
                        </div>
                        <small class="text-danger fw-bold peringatan-syarat d-none" style="font-size: 0.68rem;"></small>
            <div class="row text-secondary small align-items-center" style="font-size: 0.72rem;">
                <div class="col-md-12">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <strong style="width: 160px;">Persyaratan Suhu:</strong>
                        <input type="text" id="inputPersyaratanSuhu" value="{{ $persyaratanSuhu }}" class="form-control form-control-sm w-50 py-0.5" placeholder="Otomatis dari acuan suhu" style="font-size: 0.72rem;" {{ !$canManage ? 'readonly' : '' }}>
                    </div>
                @endforeach

                @if($canManage)
                    <button type="submit" class="btn text-white btn-sm py-1 px-3 mt-1 shadow-sm btn-simpan-syarat" style="font-size: 0.72rem; background-color: var(--sl-primary);">
                        <i class="fas fa-save me-1"></i> Simpan Persyaratan
                    </button>
                @endif
            </form>
            @elseif(!$alatAktif || !$ruangan)
                <small class="text-muted" style="font-size: 0.72rem;">Pilih alat, isi nama ruangan, lalu klik Tampilkan untuk melihat persyaratan ruangan.</small>
            @else
                <small class="text-danger" style="font-size: 0.72rem;">Persyaratan belum bisa diisi karena belum ada data kalibrasi alat untuk {{ $bulan }} {{ $tahun }}.</small>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body px-0 pt-0">
            @if($alatAktif && collect($periodeHarian)->contains(fn($kunci) => !$kunci || !$dataPeriode[$kunci]['siap']))
                <small class="d-block text-muted px-2 py-1" style="font-size: 0.7rem;">
                    <i class="fas fa-lock me-1"></i> Baris abu-abu tidak bisa diisi karena tanggalnya di luar masa kalibrasi atau titik acuan periodenya belum diinput.
                </small>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle small mb-0 tabel-monitoring" style="font-size: 0.68rem; table-layout: auto;">
                    <colgroup>
                        <col style="width: 45px; min-width: 45px;">
                        <col style="width: 96px; min-width: 96px;">
                        <col style="width: 96px; min-width: 96px;">
                    </colgroup>
                    <thead class="table-light align-middle">
                        <tr>
                            <th rowspan="2" style="width: 45px;" class="bg-light">Tanggal</th>
                            <th colspan="2" class="py-1 bg-light">Waktu Pencatatan</th>
                            <th colspan="4" class="py-1 bg-sesi-pagi">Suhu (°C)</th>
                            <th colspan="4" class="py-1 bg-sesi-pagi">Kelembaban (%)</th>
                            <th colspan="2" class="py-1 bg-white">Status</th>
                            <th colspan="2" class="py-1 bg-light">Paraf</th>
                            @if($canManage)
                            <th rowspan="2" style="width: 55px;" class="bg-light">Aksi</th>
                            @endif
                        </tr>
                        <tr>
                            <th class="py-1 bg-sesi-pagi waktu-pagi-col" style="width: 90px;">Pagi</th>
                            <th class="py-1 bg-sesi-sore waktu-sore-col" style="width: 90px;">Sore</th>

                            <th class="py-1 bg-sesi-pagi">Pembacaan 1</th>
                            <th class="py-1 bg-sesi-pagi">Koreksi 1</th>
                            <th class="py-1 bg-sesi-sore">Pembacaan 2</th>
                            <th class="py-1 bg-sesi-sore">Koreksi 2</th>

                            <th class="py-1 bg-sesi-pagi">Pembacaan 1</th>
                            <th class="py-1 bg-sesi-pagi">Koreksi 1</th>
                            <th class="py-1 bg-sesi-sore">Pembacaan 2</th>
                            <th class="py-1 bg-sesi-sore">Koreksi 2</th>

                            <th class="py-1 bg-white" style="width: 60px;">Diterima</th>
                            <th class="py-1 bg-white" style="width: 60px;">Ditolak</th>

                            <th class="py-1 bg-sesi-pagi" style="width: 130px; min-width: 130px;">1</th>
                            <th class="py-1 bg-sesi-sore" style="width: 130px; min-width: 130px;">2</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($tgl = 1; $tgl <= count($periodeHarian); $tgl++)
                        @php
                            $row = $monitoringData[$tgl] ?? null;
                            $sudahAdaData = $row ? true : false;

                            $periodeBaris = $periodeHarian[$tgl];
                            $alasanKunci = !$periodeBaris
                                ? 'Di luar masa kalibrasi alat'
                                : (!$dataPeriode[$periodeBaris]['siap'] ? 'Titik acuan periode ini belum diinput' : '');
                            $terkunci = !$canManage || $alasanKunci !== '';
                        @endphp
                        <tr class="align-middle {{ $alasanKunci ? 'baris-terkunci' : '' }}" title="{{ $alasanKunci }}">
                            <form action="{{ route('inventori.monitoring.updateBaris') }}" method="POST" id="form-tgl-{{ $tgl }}" class="m-0 p-0 form-monitoring" data-sudah-ada="{{ $sudahAdaData ? 'true' : 'false' }}">
                                @csrf
                                <input type="hidden" name="alat_id" value="{{ $alatId }}">
                                <input type="hidden" name="bulan" value="{{ $bulan }}">
                                <input type="hidden" name="tahun" value="{{ $tahun }}">
                                <input type="hidden" name="nama_ruangan" value="{{ $ruangan }}">
                                <input type="hidden" name="tanggal" value="{{ $tgl }}">

                                <td class="fw-bold bg-light">{{ $tgl }}</td>

                                <td class="bg-sesi-pagi">
                                    <input type="text" name="waktu_1" value="{{ $row?->waktu_1 }}" class="form-control form-control-sm text-center px-1 bg-white py-0" placeholder="08:00" style="font-size: 0.75rem; width: 100% !important; min-width: 80px !important;" {{ $terkunci ? 'readonly' : '' }}>
                                </td>
                                <td class="bg-sesi-sore">
                                    <input type="text" name="waktu_2" value="{{ $row?->waktu_2 }}" class="form-control form-control-sm text-center px-1 bg-white py-0" placeholder="13:00" style="font-size: 0.75rem; width: 100% !important; min-width: 80px !important;" {{ $terkunci ? 'readonly' : '' }}>
                                </td>

                                <td class="bg-sesi-pagi">
                                    <input type="text" inputmode="decimal" autocomplete="off" name="suhu_pembacaan_1" value="{{ $row?->suhu_pembacaan_1 }}" class="form-control form-control-sm text-center px-1 input-baca bg-white py-0" data-tgl="{{ $tgl }}" data-jenis="suhu" data-sesi="1" data-periode="{{ $periodeBaris }}" placeholder="0.00" style="font-size: 0.68rem;" {{ $terkunci ? 'readonly' : '' }}>
                                </td>
                                <td class="fw-bold text-primary bg-sesi-pagi">
                                    <span id="suhu-terkoreksi-1-text-{{ $tgl }}">{{ $row?->suhu_terkoreksi_1 ?? '-' }}</span>
                                    <input type="hidden" name="suhu_terkoreksi_1" id="suhu-terkoreksi-1-input-{{ $tgl }}" value="{{ $row?->suhu_terkoreksi_1 }}">
                                </td>

                                <td class="bg-sesi-sore">
                                    <input type="text" inputmode="decimal" autocomplete="off" name="suhu_pembacaan_2" value="{{ $row?->suhu_pembacaan_2 }}" class="form-control form-control-sm text-center px-1 input-baca bg-white py-0" data-tgl="{{ $tgl }}" data-jenis="suhu" data-sesi="2" data-periode="{{ $periodeBaris }}" placeholder="0.00" style="font-size: 0.68rem;" {{ $terkunci ? 'readonly' : '' }}>
                                </td>
                                <td class="fw-bold text-success bg-sesi-sore">
                                    <span id="suhu-terkoreksi-2-text-{{ $tgl }}">{{ $row?->suhu_terkoreksi_2 ?? '-' }}</span>
                                    <input type="hidden" name="suhu_terkoreksi_2" id="suhu-terkoreksi-2-input-{{ $tgl }}" value="{{ $row?->suhu_terkoreksi_2 }}">
                                </td>

                                <td class="bg-sesi-pagi">
                                    <input type="text" inputmode="decimal" autocomplete="off" name="kelembaban_pembacaan_1" value="{{ $row?->kelembaban_pembacaan_1 }}" class="form-control form-control-sm text-center px-1 input-baca bg-white py-0" data-tgl="{{ $tgl }}" data-jenis="lembap" data-sesi="1" data-periode="{{ $periodeBaris }}" placeholder="0.00" style="font-size: 0.68rem;" {{ $terkunci ? 'readonly' : '' }}>
                                </td>
                                <td class="fw-bold text-primary bg-sesi-pagi">
                                    <span id="lembap-terkoreksi-1-text-{{ $tgl }}">{{ $row?->kelembaban_terkoreksi_1 ?? '-' }}</span>
                                    <input type="hidden" name="kelembaban_terkoreksi_1" id="lembap-terkoreksi-1-input-{{ $tgl }}" value="{{ $row?->kelembaban_terkoreksi_1 }}">
                                </td>

                                <td class="bg-sesi-sore">
                                    <input type="text" inputmode="decimal" autocomplete="off" name="kelembaban_pembacaan_2" value="{{ $row?->kelembaban_pembacaan_2 }}" class="form-control form-control-sm text-center px-1 input-baca bg-white py-0" data-tgl="{{ $tgl }}" data-jenis="lembap" data-sesi="2" data-periode="{{ $periodeBaris }}" placeholder="0.00" style="font-size: 0.68rem;" {{ $terkunci ? 'readonly' : '' }}>
                                </td>
                                <td class="fw-bold text-success bg-sesi-sore">
                                    <span id="lembap-terkoreksi-2-text-{{ $tgl }}">{{ $row?->kelembaban_terkoreksi_2 ?? '-' }}</span>
                                    <input type="hidden" name="kelembaban_terkoreksi_2" id="lembap-terkoreksi-2-input-{{ $tgl }}" value="{{ $row?->kelembaban_terkoreksi_2 }}">
                                </td>

                                <td class="bg-white text-center align-middle">
                                    <input class="form-check-input" type="radio" name="status" value="Diterima" {{ ($row?->status == 'Diterima') ? 'checked' : '' }} {{ $terkunci ? 'disabled' : '' }}>
                                </td>

                                <td class="bg-white text-center align-middle">
                                    <input class="form-check-input" type="radio" name="status" value="Ditolak" {{ ($row?->status == 'Ditolak') ? 'checked' : '' }} {{ $terkunci ? 'disabled' : '' }}>
                                </td>

                                <td class="bg-sesi-pagi text-center small fw-bold text-dark paraf-col" title="{{ $row?->paraf_1 }}">
                                    {{ $row?->paraf_1 ?? '-' }}
                                </td>

                                <td class="bg-sesi-sore text-center small fw-bold text-dark paraf-col" title="{{ $row?->paraf_2 }}">
                                    {{ $row?->paraf_2 ?? '-' }}
                                </td>

                                @if($canManage)
                                <td class="bg-light text-center">
                                    <button type="submit" class="btn btn-sm btn-success px-1.5 py-0.5" style="font-size: 0.65rem;" title="Simpan Baris" {{ $terkunci ? 'disabled' : '' }}><i class="fas fa-save"></i></button>
                                </td>
                                @endif
                            </form>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.btn-hapus-titik').forEach(button => {
            button.addEventListener('click', function() {
                let id = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: "Hapus titik acuan ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let form = document.getElementById('delete-form-' + id);
                        if (form) form.submit();
                    }
                });
            });
        });

        document.querySelectorAll('.btn-hapus-doc').forEach(button => {
            button.addEventListener('click', function() {
                let id = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: "Yakin ingin menghapus dokumen ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let form = document.getElementById('delete-doc-' + id);
                        if (form) form.submit();
                    }
                });
            });
        });
    });

    $(document).ready(function() {
        $(document).on('input', 'input[inputmode="decimal"]', function() {
            let v = this.value.replace(/,/g, '.').replace(/[^0-9.\-]/g, '');
            let neg = v.charAt(0) === '-';
            v = v.replace(/-/g, '');
            let parts = v.split('.');
            if (parts.length > 1) v = parts[0] + '.' + parts.slice(1).join('');
            if (neg) v = '-' + v;
            if (v !== this.value) this.value = v;
        });

        $(document).on('input', 'input[inputmode="numeric"]', function() {
            let v = this.value.replace(/\D/g, '');
            if (v !== this.value) this.value = v;
        });

        if ($.fn.select2) {
            $('#selectAlat').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: '-- Pilih Alat --',
                allowClear: false,
                dropdownParent: $('#wrapAlat'),
                dropdownCssClass: 'select2-alat-dropdown'
            });

            $('#selectBulan').select2({
                theme: 'bootstrap-5',
                width: '100%',
                minimumResultsForSearch: Infinity,
                dropdownParent: $('#wrapBulan'),
                dropdownCssClass: 'select2-bulan-dropdown'
            });

            $('#selectAlat, #selectBulan').on('select2:open', function() {
                let wrap = $(this).closest('.filter-select-wrap');
                wrap.find('.select2-dropdown--above').removeClass('select2-dropdown--above').addClass('select2-dropdown--below');
                wrap.find('.select2-container--above').removeClass('select2-container--above').addClass('select2-container--below');
            });
        }

        function hitungInterpolasi(nilaiInput, points) {
            if (isNaN(nilaiInput) || points.length === 0) return '';

            if (points.length === 1) {
                return points[0].y.toFixed(2);
            }

            if (nilaiInput <= points[0].x) return points[0].y.toFixed(2);
            if (nilaiInput >= points[points.length - 1].x) return points[points.length - 1].y.toFixed(2);

            let p1 = points[0];
            let p2 = points[1];

            for (let i = 0; i < points.length - 1; i++) {
                if (nilaiInput >= points[i].x && nilaiInput <= points[i + 1].x) {
                    p1 = points[i];
                    p2 = points[i + 1];
                    break;
                }
            }

            let x = nilaiInput;
            let x1 = p1.x, y1 = p1.y;
            let x2 = p2.x, y2 = p2.y;

            if (x2 === x1) return y1.toFixed(2);

            let hasil = y1 + ((x - x1) / (x2 - x1)) * (y2 - y1);
            return hasil.toFixed(2);
        }

        const dataPeriode = @json($dataPeriode);

        function periksaInput(input, hitungUlang) {
            const data = dataPeriode[input.attr('data-periode')];
            if (!data) return;

            const jenis = input.attr('data-jenis');
            const kode = input.attr('data-sesi') + '-';
            const tgl = input.attr('data-tgl');
            const acuan = data[jenis];
            const teks = $('#' + jenis + '-terkoreksi-' + kode + 'text-' + tgl);
            const hidden = $('#' + jenis + '-terkoreksi-' + kode + 'input-' + tgl);
            const nilai = parseFloat(input.val());
            const ada = !isNaN(nilai);
            const titik = acuan.titik;
            const luarAcuan = ada && titik.length > 0 && (nilai < titik[0].x || nilai > titik[titik.length - 1].x);
            const luarSyarat = ada && ((acuan.min !== null && nilai < acuan.min) || (acuan.max !== null && nilai > acuan.max));

            input.toggleClass('input-luar-batas text-danger fw-bold', luarAcuan || luarSyarat);
            input.attr('title', luarAcuan ? 'Di luar titik acuan' : (luarSyarat ? 'Di luar persyaratan ruangan' : ''));
            teks.toggleClass('text-danger fw-bold', luarAcuan);

            if (hitungUlang) {
                const hasil = hitungInterpolasi(nilai, titik);
                teks.text(hasil !== '' ? hasil : '-');
                hidden.val(hasil);
            }

            if (luarAcuan) {
                teks.text('-');
                hidden.val('');
            }
        }

        $('.input-baca').each(function() {
            periksaInput($(this), false);
        });

        function cekSyarat(baris) {
            const inputs = baris.find('.input-syarat');
            const acuanMin = parseFloat(inputs.first().attr('data-acuan-min'));
            const acuanMax = parseFloat(inputs.first().attr('data-acuan-max'));
            const peringatan = baris.find('.peringatan-syarat');
            let adaLuar = false;

            inputs.each(function() {
                const nilai = parseFloat($(this).val());
                const luar = !isNaN(nilai) && !isNaN(acuanMin) && !isNaN(acuanMax) && (nilai < acuanMin || nilai > acuanMax);
                $(this).toggleClass('input-luar-batas text-danger fw-bold', luar);
                if (luar) adaLuar = true;
            });

            if (adaLuar) {
                peringatan.text('Di luar titik acuan kalibrasi (' + acuanMin + ' - ' + acuanMax + ')').removeClass('d-none');
            } else {
                peringatan.text('').addClass('d-none');
            }
        }

        $('.baris-syarat').each(function() {
            cekSyarat($(this));
        });

        $(document).on('input', '.input-syarat', function() {
            cekSyarat($(this).closest('.baris-syarat'));
        });

        $(document).on('input', '.input-baca', function() {
            periksaInput($(this), true);
        });

        $(document).on('submit', '.form-monitoring', function(e) {
            let sudahAda = $(this).data('sudah-ada');
            if (sudahAda === true || sudahAda === 'true') {
                e.preventDefault();
                let form = this;
                Swal.fire({
                    title: 'Konfirmasi Perubahan',
                    text: "Yakin ingin mengubah data?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Ubah!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });

        $(document).off('click', '#tambahHumidity').on('click', '#tambahHumidity', function(e) {
            e.preventDefault();
            let row = `<tr>
                <td><input type="text" inputmode="decimal" autocomplete="off" name="humidity_equipment[]" class="form-control form-control-sm text-center py-0" placeholder="0.00" style="font-size: 0.7rem;"></td>
                <td><input type="text" inputmode="decimal" autocomplete="off" name="humidity_standard[]" class="form-control form-control-sm text-center py-0" placeholder="0.00" style="font-size: 0.7rem;"></td>
                <td><button type="button" class="btn btn-sm text-danger p-0 border-0 bg-transparent hapus-baris"><i class="fas fa-times"></i></button></td>
            </tr>`;
            $('#tabelHumidity tbody').append(row);
        });

        $(document).off('click', '#tambahTemperature').on('click', '#tambahTemperature', function(e) {
            e.preventDefault();
            let row = `<tr>
                <td><input type="text" inputmode="decimal" autocomplete="off" name="temperature_equipment[]" class="form-control form-control-sm text-center py-0" placeholder="0.00" style="font-size: 0.7rem;"></td>
                <td><input type="text" inputmode="decimal" autocomplete="off" name="temperature_standard[]" class="form-control form-control-sm text-center py-0" placeholder="0.00" style="font-size: 0.7rem;"></td>
                <td><button type="button" class="btn btn-sm text-danger p-0 border-0 bg-transparent hapus-baris"><i class="fas fa-times"></i></button></td>
            </tr>`;
            $('#tabelTemperature tbody').append(row);
        });

        $(document).on('click', '.hapus-baris', function() {
            $(this).closest('tr').remove();
        });

        $('#inputPersyaratanSuhu').on('input', function() {
            let val = $(this).val();
            $('#hiddenPersyaratanSuhu').val(val);
            $('.row-persyaratan-suhu').val(val);
        });

        $('#inputPersyaratanKelembaban').on('input', function() {
            let val = $(this).val();
            $('#hiddenPersyaratanKelembaban').val(val);
            $('.row-persyaratan-kelembaban').val(val);
        });

        $('#selectAlat').on('change', function() {
            let sekarang = new Date();

            $('#filterForm input[name="nama_ruangan"]').val('');
            $('#inputPersyaratanSuhu').val('');
            $('#hiddenPersyaratanSuhu').val('');
            $('#inputPersyaratanKelembaban').val('');
            $('#hiddenPersyaratanKelembaban').val('');

            $('#selectBulan').val(namaBulan[sekarang.getMonth()]).trigger('change');
            $('#filterForm input[name="tahun"]').val(sekarang.getFullYear());
        });
    });
</script>
@endpush