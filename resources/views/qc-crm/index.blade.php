@extends('layouts.app')
@section('title', 'Dashboard - QC CRM')

@section('content')
@include('qc-crm._qc-compact')

@php
    $isLabOperator = in_array(Auth::user()->role->nama_role ?? '', ['Koordinator Laboratorium', 'Analis Lab']);
    $batasHariExpired = 90;

    $expState = [];
    $sisaHari = [];
    $expiredCount = 0;
    $segeraCount = 0;
    $menungguCount = 0;
    $outlierCount = 0;

    foreach ($katalogs as $r) {
        $state = 'none';
        $sisa = null;

        if ($r->tanggal_expired) {
            $sisa = (int) now()->startOfDay()->diffInDays($r->tanggal_expired->copy()->startOfDay(), false);
            if ($sisa < 0) {
                $state = 'kedaluwarsa';
                $expiredCount++;
            } elseif ($sisa <= $batasHariExpired) {
                $state = 'segera';
                $segeraCount++;
            } else {
                $state = 'aktif';
            }
        }

        $expState[$r->id] = $state;
        $sisaHari[$r->id] = $sisa;

        if (in_array($r->status, ['menunggu_verifikasi', 'menunggu_verifikasi_teknis'])) {
            $menungguCount++;
        }
        if ($r->verifikasiTeknis->where('status_evaluasi', 'outlier')->isNotEmpty()) {
            $outlierCount++;
        }
    }

    $outlierBelumInvestigasiCount = $kegiatanList->where('status_evaluasi', 'outlier')
        ->where('status_investigasi', 'menunggu_investigasi')
        ->count();
    $draftHarianCount = $kegiatanList->where('status_evaluasi', 'draft')->count();

    $statusOptions = $katalogs->groupBy('status')->map(fn ($g) => $g->first()->statusLabel());
@endphp

<style>
    .qc-page {
        padding: 0 20px !important;
        margin-top: -8px !important;
        font-size: 0.82rem;
    }

    .qc-page nav[aria-label="breadcrumb"],
    .qc-page > nav {
        margin: 0 !important;
        padding: 0 !important;
    }

    .qc-page .breadcrumb {
        margin: 0 0 6px 0 !important;
        padding: 0 !important;
        font-size: 0.75rem !important;
        line-height: 1.4;
        flex-wrap: wrap;
        align-items: center;
        background: transparent !important;
    }

    .qc-page .breadcrumb .breadcrumb-item,
    .qc-page .breadcrumb .breadcrumb-item a {
        font-size: 0.75rem !important;
        font-weight: 500 !important;
        color: #0d6efd !important;
        text-decoration: none;
    }

    .qc-page .breadcrumb .breadcrumb-item a:hover {
        color: #0a58ca !important;
        text-decoration: underline;
    }

    .qc-page .breadcrumb .breadcrumb-item.active {
        color: #000000 !important;
        font-weight: 700 !important;
    }

    .qc-page .breadcrumb .breadcrumb-item + .breadcrumb-item {
        padding-left: 0.4rem;
    }

    .qc-page .breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        color: #6c757d !important;
        padding-right: 0.4rem;
        font-weight: 400;
    }

    .qc-page .breadcrumb .breadcrumb-item .dropdown-menu {
        min-width: 190px;
        padding: 4px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    }

    .qc-page .breadcrumb .breadcrumb-item .dropdown-menu .dropdown-item {
        color: #000000 !important;
        font-size: 0.78rem !important;
        font-weight: 500 !important;
        text-decoration: none !important;
        background-color: transparent;
        padding: 7px 12px;
        border-radius: 5px;
    }

    .qc-page .breadcrumb .breadcrumb-item .dropdown-menu .dropdown-item:hover,
    .qc-page .breadcrumb .breadcrumb-item .dropdown-menu .dropdown-item:focus,
    .qc-page .breadcrumb .breadcrumb-item .dropdown-menu .dropdown-item:active,
    .qc-page .breadcrumb .breadcrumb-item .dropdown-menu .dropdown-item.active {
        background-color: rgba(26, 127, 196, 0.15) !important;
        color: #000000 !important;
        text-decoration: none !important;
    }

    .qc-page .breadcrumb .breadcrumb-item .dropdown-menu .dropdown-item.active {
        font-weight: 700 !important;
    }

    .qc-page .btn-corporate-blue {
        background-color: var(--sl-primary) !important; border-color: var(--sl-primary) !important; color: #fff !important;
    }
    .qc-page .btn-corporate-blue:hover,
    .qc-page .btn-corporate-blue:focus,
    .qc-page .btn-corporate-blue:active {
        background-color: #14253e !important; border-color: #14253e !important; color: #fff !important;
    }
    .qc-page .btn-outline-corporate {
        color: var(--sl-primary) !important; border: 1px solid var(--sl-primary) !important; background: #fff !important;
    }
    .qc-page .btn-outline-corporate:hover { background-color: var(--sl-primary) !important; color: #fff !important; }

    .qc-action-btn {
        width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.75rem; padding: 0 !important; border-radius: 6px;
    }

    .qc-page > .alert {
        padding-top: 0.35rem !important;
        padding-bottom: 0.35rem !important;
        margin-bottom: 0.4rem !important;
        font-size: 0.76rem !important;
        line-height: 1.35;
    }
    .qc-page > .alert .btn-close {
        top: 50% !important;
        transform: translateY(-50%);
        padding: 0.5rem !important;
    }

    #harian > .alert-info {
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
        color: #6c757d !important;
        font-size: 0.74rem !important;
        padding: 0 0.25rem !important;
        margin-bottom: 0.5rem !important;
    }
    #harian > .alert-info i { color: #0dcaf0; }
    #harian > .alert-info strong { color: #495057; }

    .qc-page .table-qc th,
    .qc-page .table-qc td {
        padding: 8px 10px !important; vertical-align: middle !important; font-size: 0.75rem !important;
    }
    .qc-page .table-qc thead th {
        background-color: var(--sl-primary) !important; color: #fff !important; border-color: #fff !important;
        font-size: 0.75rem !important; white-space: nowrap; text-align: center !important;
    }
    .qc-page .table-qc .badge { font-size: 0.68rem; }

    .qc-page .table-qc th.col-sertifikat,
    .qc-page .table-qc td.col-sertifikat {
        min-width: 170px;
        white-space: nowrap;
    }

    .qc-page .table-qc th.col-verifikasi,
    .qc-page .table-qc td.col-verifikasi {
        min-width: 110px;
    }

    .qc-compact .btn.btn-lihat-hasil {
        font-size: 0.66rem;
        padding: 0.15rem 0.45rem;
        white-space: nowrap;
        line-height: 1.3;
    }
    .qc-compact .btn.btn-lihat-hasil i {
        font-size: 0.62rem;
    }

    .qc-tabs { flex-wrap: nowrap; overflow-x: auto; overflow-y: hidden; white-space: nowrap; scrollbar-width: none; }
    .qc-tabs::-webkit-scrollbar { display: none; }
    .qc-tabs .nav-link { font-size: 0.82rem; padding: 0.5rem 1rem; color: #495057; }
    .qc-tabs .nav-link.active { color: var(--sl-primary); border-bottom: 2px solid var(--sl-primary); }

    .dataTables_wrapper .dataTables_info { font-size: 0.72rem; padding: 0 12px; }
    .dataTables_wrapper .dataTables_paginate { float: right; margin: 10px 12px; }
    .dataTables_wrapper .pagination { margin: 0; flex-wrap: wrap; }
    .dataTables_wrapper .page-link { font-size: 0.72rem; padding: 0.2rem 0.55rem; color: var(--sl-primary); }
    .dataTables_wrapper .page-item.active .page-link { background-color: var(--sl-primary); border-color: var(--sl-primary); color: #fff; }

    .dataTables_wrapper .dataTables_length {
        padding: 0 !important;
        margin-bottom: 10px;
        font-size: 0.75rem;
    }
    .dataTables_wrapper .dataTables_length label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 0;
        white-space: nowrap;
        font-size: 0.75rem;
        color: #495057;
    }
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_length .form-select {
        width: auto !important;
        min-width: 72px;
        display: inline-block;
        margin: 0 !important;
        padding: 0.25rem 2rem 0.25rem 0.6rem !important;
        font-size: 0.75rem;
        line-height: 1.4;
        height: auto;
        border-radius: 6px;
        background-position: right 0.6rem center;
        background-size: 12px 10px;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    .chart-wrap { height: 450px; width: 100%; position: relative; }

    .pulse-button { animation: pulse 1.5s infinite; }
    @keyframes pulse {
        0%   { box-shadow: 0 0 0 0 rgba(26, 127, 196, 0.6); }
        70%  { box-shadow: 0 0 0 8px rgba(26, 127, 196, 0); }
        100% { box-shadow: 0 0 0 0 rgba(26, 127, 196, 0); }
    }
    @media (prefers-reduced-motion: reduce) { .pulse-button { animation: none; } }

    @media (max-width: 767.98px) {
        .qc-page { padding: 0 10px !important; }

        .qc-page .breadcrumb,
        .qc-page .breadcrumb .breadcrumb-item,
        .qc-page .breadcrumb .breadcrumb-item a {
            font-size: 0.72rem !important;
        }

        .qc-page .breadcrumb .breadcrumb-item + .breadcrumb-item {
            padding-left: 0.3rem;
        }

        .qc-page .breadcrumb .breadcrumb-item + .breadcrumb-item::before {
            padding-right: 0.3rem;
        }

        .qc-page .breadcrumb .breadcrumb-item .dropdown-menu .dropdown-item {
            font-size: 0.85rem !important;
            padding: 10px 14px;
        }

        .qc-tabs .nav-link { padding: 0.45rem 0.75rem; font-size: 0.78rem; }
        .chart-wrap { height: 320px; }

        .dataTables_wrapper .dataTables_paginate { float: none; display: flex; justify-content: center; }
        .dataTables_wrapper .dataTables_info { text-align: center; }

        .dataTables_wrapper .dataTables_length { text-align: left; }
        .dataTables_wrapper .dataTables_length label { width: 100%; }
        .dataTables_wrapper .dataTables_length select { min-width: 80px; }
    }
</style>

<div class="container-fluid qc-page qc-compact pb-4">
    <x-qc-breadcrumb active="CRM" />

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mt-2 mb-3 gap-2">
        <h5 class="fw-bold mb-0" style="font-size: 1.1rem;">
            <i class="fas fa-certificate me-2" style="color: var(--sl-primary);"></i>QC CRM Dashboard
        </h5>

        @if($isLabOperator)
            <div class="d-grid d-md-flex gap-2">
                <a href="{{ route('crm-katalog.create') }}" class="btn btn-outline-corporate btn-sm shadow-sm fw-semibold px-3 py-1.5" style="font-size: 0.8rem;">
                    <i class="fas fa-plus me-1"></i> Botol CRM Baru
                </a>
                <a href="{{ route('qc-crm.create') }}" class="btn btn-corporate-blue btn-sm shadow-sm fw-semibold px-3 py-1.5" style="font-size: 0.8rem;">
                    <i class="fas fa-play me-1"></i> Mulai Pengujian CRM
                </a>
            </div>
        @endif
    </div>

    <ul class="nav nav-tabs qc-tabs mb-3 mt-3" id="qcCrmTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab') === 'harian' ? '' : 'active' }} fw-bold" id="katalog-tab" data-bs-toggle="tab" data-bs-target="#katalog" type="button" role="tab" aria-controls="katalog" aria-selected="true">
                <i class="fas fa-box me-1"></i>
                <span class="d-none d-md-inline">Master Botol & Verifikasi CRM</span>
                <span class="d-md-none">Master Botol</span>
                
                @php
                    $issueKatalog = $expiredCount + $menungguCount;
                @endphp
                @if($issueKatalog > 0)
                    <span class="badge bg-warning text-dark ms-1 rounded-pill" style="font-size: 0.68rem;">{{ $issueKatalog }}</span>
                @endif
            </button>
        </li>
        
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab') === 'harian' ? 'active' : '' }} fw-bold" id="harian-tab" data-bs-toggle="tab" data-bs-target="#harian" type="button" role="tab" aria-controls="harian" aria-selected="false">
                <i class="fas fa-vials me-1"></i>
                <span class="d-none d-md-inline">Riwayat Pengujian Harian CRM</span>
                <span class="d-md-none">Riwayat Harian</span>
                
                {{-- Badge Counter Tab 2: Outlier Belum Investigasi (Merah) atau Draft (Kuning) --}}
                @if($outlierBelumInvestigasiCount > 0)
                    <span class="badge bg-danger ms-1 rounded-pill" style="font-size: 0.68rem;">{{ $outlierBelumInvestigasiCount }}</span>
                @elseif($draftHarianCount > 0)
                    <span class="badge bg-warning text-dark ms-1 rounded-pill" style="font-size: 0.68rem;">{{ $draftHarianCount }}</span>
                @endif
            </button>
        </li>
        
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="chart-tab" data-bs-toggle="tab" data-bs-target="#chartCrm" type="button" role="tab" aria-controls="chartCrm" aria-selected="false">
                <i class="fas fa-chart-area me-1"></i> Control Chart
            </button>
        </li>
    </ul>

    <div class="tab-content" id="qcCrmTabsContent">

        <div class="tab-pane fade {{ request('tab') === 'harian' ? '' : 'show active' }}" id="katalog" role="tabpanel" aria-labelledby="katalog-tab">
            @if($expiredCount > 0 || $segeraCount > 0)
                <div class="alert alert-warning alert-dismissible fade show shadow-sm py-2 ps-3 pe-5 mb-2" role="alert" style="font-size: 0.8rem;">
                    <i class="fas fa-exclamation-triangle me-1"></i> <strong>Perhatian!</strong>
                    @if($expiredCount > 0)
                        Terdapat <strong>{{ $expiredCount }} botol CRM</strong> yang sudah kedaluwarsa.
                    @endif
                    @if($segeraCount > 0)
                        Terdapat <strong>{{ $segeraCount }} botol CRM</strong> yang akan kedaluwarsa dalam {{ $batasHariExpired }} hari ke depan.
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.65rem; padding: 0.9rem;"></button>
                </div>
            @endif

            @if($menungguCount > 0 || $outlierCount > 0)
                <div class="alert alert-info alert-dismissible fade show shadow-sm py-2 ps-3 pe-5 mb-2" role="alert" style="font-size: 0.8rem;">
                    <i class="fas fa-info-circle me-1"></i>
                    @if($menungguCount > 0)
                        <strong>{{ $menungguCount }} botol</strong> menunggu proses verifikasi.
                    @endif
                    @if($outlierCount > 0)
                        <strong>{{ $outlierCount }} botol</strong> memiliki parameter outlier pada verifikasi teknis dan perlu uji ulang.
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.65rem; padding: 0.9rem;"></button>
                </div>
            @endif
            <div class="card border-0 shadow-sm">
                <div class="card-body p-2 p-md-3">

                    <div class="row g-2 mb-3 align-items-center">
                        <div class="col-12 col-md-5">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" id="katalogSearch" class="form-control form-control-sm py-1.5" placeholder="Cari Nomor Lot, Produk, atau Sertifikat..." autocomplete="off" style="font-size: 0.82rem;">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <select id="filterStatusBotol" class="form-select form-select-sm select2-qc">
                                <option value="">-- Filter Status Botol --</option>
                                @foreach($statusOptions as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <select id="filterExpiry" class="form-select form-select-sm select2-qc">
                                <option value="">-- Filter Masa Berlaku --</option>
                                <option value="aktif">Aktif (&gt; {{ $batasHariExpired }} Hari)</option>
                                <option value="segera">Segera Berakhir (&le; {{ $batasHariExpired }} Hari)</option>
                                <option value="kedaluwarsa">Kedaluwarsa</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-1">
                            <button type="button" id="btnResetKatalog" class="btn btn-outline-secondary btn-sm w-100 py-1.5" title="Reset"><i class="fas fa-sync-alt"></i></button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mb-2">
                        @if($isLabOperator)
                            <form action="{{ route('crm-katalog.archive') }}" method="POST" id="formArchiveKatalog" class="d-inline">
                                @csrf
                                <input type="hidden" name="unarchive" value="{{ !empty($isArsip) ? '1' : '0' }}">
                                <div id="archive-inputs-katalog"></div>
                                <button type="submit" id="btnArchiveKatalog" class="btn btn-sm {{ !empty($isArsip) ? 'btn-success' : 'btn-warning text-dark' }} d-none">
                                    <i class="fas {{ !empty($isArsip) ? 'fa-box-open' : 'fa-archive' }} me-1"></i>
                                    {{ !empty($isArsip) ? 'Keluarkan dari Arsip' : 'Arsipkan Terpilih' }}
                                </button>
                            </form>
                        @endif

                        @if(!empty($isArsip))
                            <a href="{{ route('qc-crm.index') }}" class="btn btn-sm btn-primary"><i class="fas fa-arrow-left me-1"></i> Data Aktif</a>
                        @else
                            <a href="{{ route('qc-crm.index', ['arsip' => 1]) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-archive me-1"></i> Lihat Arsip</a>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle mb-0 table-qc table-stack" id="tableKatalog">
                            <thead>
                                <tr>
                                    @if($isLabOperator)
                                        <th class="text-center" style="width: 35px;"><input type="checkbox" class="form-check-input" id="checkAllKatalog"></th>
                                    @endif
                                    <th>Nomor Lot / Botol</th>
                                    <th>Nama Produk</th>
                                    <th class="col-sertifikat">Sertifikat</th>
                                    <th>Expired Date</th>
                                    <th>Status Botol</th>
                                    <th class="col-verifikasi">Data Verifikasi</th>
                                    <th>Aksi / Verifikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($katalogs as $r)
                                @php
                                    $state = $expState[$r->id];
                                    $sisa = $sisaHari[$r->id];
                                @endphp
                                <tr class="katalog-row"
                                    data-search="{{ strtolower($r->nomor_lot . ' ' . $r->nama_produk . ' ' . $r->nomor_sertifikat) }}"
                                    data-status="{{ $r->status }}"
                                    data-expiry="{{ $state }}">
                                    @if($isLabOperator)
                                        <td class="text-center"><input type="checkbox" class="form-check-input chk-katalog" value="{{ $r->id }}"></td>
                                    @endif
                                    <td data-label="Nomor Lot"><span class="badge bg-primary">{{ $r->nomor_lot }}</span></td>
                                    <td data-label="Nama Produk" class="fw-bold">{{ $r->nama_produk }}</td>
                                    <td data-label="Sertifikat" class="col-sertifikat text-center">
                                        <div>
                                            No: <strong>{{ $r->nomor_sertifikat ?? '-' }}</strong><br>
                                            Param: <span class="badge bg-secondary">{{ $r->sertifikats_count ?? $r->sertifikats->count() }}</span>
                                        </div>
                                    </td>
                                    <td data-label="Expired Date">
                                        <div>
                                            @if($r->tanggal_expired)
                                                {{ $r->tanggal_expired->format('d-m-Y') }}
                                                @if($state === 'kedaluwarsa')
                                                    <span class="badge bg-danger mt-1 d-block px-2 py-1"><i class="fas fa-times-circle"></i> Kedaluwarsa</span>
                                                @elseif($state === 'segera')
                                                    <span class="badge bg-warning text-dark mt-1 d-block px-2 py-1" title="Sisa {{ $sisa }} hari lagi"><i class="fas fa-clock"></i> Segera Berakhir ({{ $sisa }}h)</span>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </td>
                                    <td data-label="Status Botol" class="text-center">
                                        <span class="badge {{ $r->statusBadgeClass() }}">{{ $r->statusLabel() }}</span>
                                    </td>
                                    <td data-label="Data Verifikasi" class="col-verifikasi text-center">
                                        @if($r->verifikasiTeknis->count() > 0)
                                            <button type="button" class="btn btn-sm btn-outline-success btn-lihat-hasil" data-bs-toggle="modal" data-bs-target="#modalHasilVerif{{ $r->id }}">
                                                <i class="fas fa-check-double me-1"></i> Lihat Hasil
                                            </button>
                                        @else
                                            <span class="text-muted">Belum ada uji</span>
                                        @endif
                                    </td>
                                    <td class="text-center text-nowrap td-aksi">
                                        <div class="d-inline-flex flex-wrap justify-content-center align-items-center gap-1">
                                            <a href="{{ route('crm-katalog.show', $r->id) }}" class="btn btn-corporate-blue btn-sm qc-action-btn shadow-sm" title="Detail Botol & Input Parameter" aria-label="Detail Botol">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            @if($isLabOperator)
                                                @if($r->status === 'menunggu_verifikasi')
                                                    <a href="{{ route('crm-katalog.verifikasi-administratif.form', $r->id) }}" class="btn btn-warning btn-sm shadow-sm" style="font-size: 0.72rem;" title="Lakukan Verifikasi Administratif">
                                                        <i class="fas fa-clipboard-check"></i> Verif. Admin
                                                    </a>
                                                @elseif($r->status === 'menunggu_verifikasi_teknis')
                                                    @php
                                                        $hasDraft = $r->verifikasiTeknis->where('status_evaluasi', 'draft')->isNotEmpty();
                                                        $outlierUninvestigated = $r->verifikasiTeknis->where('status_evaluasi', 'outlier')->where('status_investigasi', 'menunggu_investigasi')->first();
                                                        $hasOutlier = $r->verifikasiTeknis->where('status_evaluasi', 'outlier')->isNotEmpty();
                                                    @endphp

                                                    @if($outlierUninvestigated)
                                                        <a href="{{ route('crm-katalog.verifikasi-teknis.investigasi', [$r->id, $outlierUninvestigated->id]) }}"
                                                        class="btn btn-sm btn-danger pulse-button mb-1 shadow-sm"
                                                        style="font-size: 0.72rem;"
                                                        title="Wajib Mengisi Laporan Investigasi (CAPA) Terlebih Dahulu">
                                                            <i class="fas fa-exclamation-triangle"></i> Investigasi (CAPA)
                                                        </a>
                                                    @else
                                                        <a href="{{ route('crm-katalog.verifikasi-teknis.form', $r->id) }}"
                                                        class="btn btn-sm shadow-sm {{ $hasOutlier ? 'btn-danger' : ($hasDraft ? 'btn-warning' : 'btn-corporate-blue pulse-button') }} mb-1"
                                                        style="font-size: 0.72rem;"
                                                        title="{{ $hasOutlier ? 'Lakukan Uji Ulang (Retest)' : ($hasDraft ? 'Lanjutkan Draft Verifikasi' : 'Lakukan Verifikasi Teknis') }}">
                                                            <i class="fas {{ $hasOutlier ? 'fa-redo' : ($hasDraft ? 'fa-edit' : 'fa-flask') }}"></i>
                                                            {{ $hasOutlier ? 'Uji Ulang (Retest)' : ($hasDraft ? 'Lanjut Draft' : 'Mulai Uji Verifikasi') }}
                                                        </a>
                                                    @endif

                                                    @elseif($r->verifikasiTeknis->isNotEmpty())
                                                    @php
                                                        $hasCompletedCapa = $r->verifikasiTeknis
                                                            ->where('status_evaluasi', 'outlier')
                                                            ->where('status_investigasi', 'selesai_investigasi')
                                                            ->isNotEmpty();
                                                    @endphp
                                                    @if(!$hasCompletedCapa)
                                                        <a href="{{ route('crm-katalog.verifikasi-teknis.form', $r->id) }}"
                                                        class="btn btn-sm btn-warning text-dark shadow-sm mb-1"
                                                        style="font-size: 0.72rem;"
                                                        title="Edit Hasil Verifikasi Teknis">
                                                            <i class="fas fa-edit"></i> Edit Verif. Teknis
                                                        </a>
                                                    @endif
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4 td-empty">
                                        <i class="fas fa-box-open fs-1 text-light mb-2 d-block"></i>
                                        Belum ada data botol CRM. Silakan tambahkan Botol CRM Baru.
                                    </td>
                                </tr>
                                @endforelse

                                <tr id="katalogNoResult" class="d-none">
                                    <td colspan="7" class="text-center text-muted py-4 td-empty">
                                        <i class="fas fa-search fs-3 text-light mb-2 d-block"></i>
                                        Tidak ada botol yang cocok dengan filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @foreach($katalogs as $r)
                @if($r->verifikasiTeknis->count() > 0)
                <div class="modal fade" id="modalHasilVerif{{ $r->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-lg-down">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header text-white py-2 px-3" style="background-color: var(--sl-primary);">
                                <h5 class="modal-title" style="font-size: 0.92rem;"><i class="fas fa-check-double me-2"></i>Hasil Uji Verifikasi - {{ $r->nomor_lot }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">

                                <div class="bg-light pt-2 px-2 border-bottom">
                                    <ul class="nav nav-tabs qc-tabs border-bottom-0" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active fw-bold" data-bs-toggle="tab" data-bs-target="#ringkasan-{{ $r->id }}" type="button" role="tab">
                                                <i class="fas fa-list me-1"></i> Ringkasan
                                            </button>
                                        </li>
                                        @foreach($r->verifikasiTeknis as $verif)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#param-{{ $r->id }}-{{ $verif->id }}" type="button" role="tab">
                                                {{ strtoupper($verif->parameterUji->nama_parameter ?? 'PARAM') }}
                                            </button>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="tab-content p-2 p-md-3">

                                    <div class="tab-pane fade show active" id="ringkasan-{{ $r->id }}" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped mb-0 text-center align-middle table-qc">
                                                <thead>
                                                    <tr>
                                                        <th>Parameter</th>
                                                        <th>Analis</th>
                                                        <th>D1</th>
                                                        <th>D2</th>
                                                        <th>Nilai Akhir (Mean)</th>
                                                        <th>True Value</th>
                                                        <th>Uncertainty (&plusmn;)</th>
                                                        <th>Rentang Diterima</th>
                                                        <th>Status Verifikasi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($r->verifikasiTeknis as $verif)
                                                        <tr>
                                                            <td class="fw-bold">{{ strtoupper($verif->parameterUji->nama_parameter ?? '-') }}</td>
                                                            <td class="text-start">
                                                                @forelse($verif->personils as $p)
                                                                    <div>{{ $p->nama }}@if($p->pivot->peran) <small class="text-muted">({{ $p->pivot->peran }})</small>@endif</div>
                                                                @empty
                                                                    {{ $verif->analis->nama ?? '-' }}
                                                                @endforelse
                                                            </td>
                                                            <td>{{ number_format($verif->nilai_d1, 4) }}</td>
                                                            <td>{{ $verif->nilai_d2 ? number_format($verif->nilai_d2, 4) : '-' }}</td>
                                                            <td class="fw-bold text-primary">{{ number_format($verif->nilai_akhir, 4) }}</td>
                                                            <td>{{ number_format($verif->cert_value, 4) }}</td>
                                                            <td>{{ number_format($verif->cert_u, 4) }}</td>
                                                            <td class="text-nowrap">{{ number_format($verif->batas_bawah, 4) }} - {{ number_format($verif->batas_atas, 4) }}</td>
                                                            <td>
                                                                @if($verif->nilai_akhir >= $verif->batas_bawah && $verif->nilai_akhir <= $verif->batas_atas)
                                                                    <span class="badge bg-success"><i class="fas fa-check"></i> INLIER</span>
                                                                @else
                                                                    <span class="badge bg-danger"><i class="fas fa-times"></i> OUTLIER</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    @foreach($r->verifikasiTeknis as $verif)
                                    @php
                                        $code = strtoupper($verif->parameterUji->nama_parameter ?? '');
                                        $dataMentahList = is_string($verif->data_mentah) ? json_decode($verif->data_mentah, true) : ($verif->data_mentah ?? []);
                                        if (!is_array($dataMentahList)) $dataMentahList = [];
                                    @endphp
                                    <div class="tab-pane fade" id="param-{{ $r->id }}-{{ $verif->id }}" role="tabpanel">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 0.85rem;"><i class="fas fa-search me-2"></i>Data Mentah Pengujian - {{ $code }}</h6>

                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm text-center align-middle table-qc">
                                                <thead>
                                                    <tr>
                                                        <th>Pengujian Ke-</th>
                                                        <th>Replikasi</th>
                                                        @if(in_array($code, ['IM','RM']))
                                                            <th>M1</th><th>M2</th><th>M3</th><th>A (Massa Sampel)</th><th>B (Massa Residu)</th>
                                                        @elseif($code === 'ASH')
                                                            <th>M1</th><th>M2</th><th>Massa Sampel (M2-M1)</th><th>M3</th><th>Massa Residu (M3-M1)</th>
                                                        @elseif($code === 'VM')
                                                            <th>M1</th><th>Massa Sampel (M2-M1)</th><th>M2</th><th>M3</th><th>LOSS (M2-M3)</th><th>IM</th>
                                                        @elseif(in_array($code, ['TS', 'TOTAL SULFUR', 'TOTAL SULFUR (%AD/DB)']))
                                                            <th>Massa Sample</th><th>TS (adb)</th>
                                                        @elseif(in_array($code, ['CV','GCV']))
                                                            <th>Vessel No</th><th>Call ID</th><th>Weight Crucible</th><th>Sample Mass</th><th>Preliminary Result</th><th>Ee</th><th>Vol Titrant</th><th>Length Fuse</th>
                                                        @endif
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($dataMentahList as $mentah)
                                                    <tr>
                                                        <td rowspan="2" class="fw-bold bg-light">{{ $loop->iteration }}</td>
                                                        <td class="fw-bold text-start ps-3">Simplo</td>
                                                        @if(in_array($code, ['IM','RM']))
                                                            <td>{{ $mentah['mentah']['m1_1'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m1_1'] ?? 0) + floatval($mentah['mentah']['a_1'] ?? 0), 4) }}</td>
                                                            <td>{{ $mentah['mentah']['m3_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['a_1'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m3_1'] ?? 0) - floatval($mentah['mentah']['m1_1'] ?? 0), 4) }}</td>
                                                        @elseif($code === 'ASH')
                                                            <td>{{ $mentah['mentah']['m1_1'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m1_1'] ?? 0) + floatval($mentah['mentah']['m2m1_1'] ?? 0), 4) }}</td>
                                                            <td>{{ $mentah['mentah']['m2m1_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['m3_1'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m3_1'] ?? 0) - floatval($mentah['mentah']['m1_1'] ?? 0), 4) }}</td>
                                                        @elseif($code === 'VM')
                                                            <td>{{ $mentah['mentah']['m1_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['m2m1_1'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m1_1'] ?? 0) + floatval($mentah['mentah']['m2m1_1'] ?? 0), 4) }}</td>
                                                            <td>{{ $mentah['mentah']['m3_1'] ?? '-' }}</td>
                                                            <td>{{ number_format((floatval($mentah['mentah']['m1_1'] ?? 0) + floatval($mentah['mentah']['m2m1_1'] ?? 0)) - floatval($mentah['mentah']['m3_1'] ?? 0), 4) }}</td>
                                                            <td>{{ $mentah['mentah']['im_d1'] ?? '-' }}</td>
                                                        @elseif(in_array($code, ['TS', 'TOTAL SULFUR', 'TOTAL SULFUR (%AD/DB)']))
                                                            <td>{{ $mentah['mentah']['mass_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['ts_1'] ?? '-' }}</td>
                                                        @elseif(in_array($code, ['CV','GCV']))
                                                            <td>{{ $mentah['mentah']['vessel_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['callid_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['wc_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['mass_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['pre_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['ee_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['vt_1'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['lf_1'] ?? '-' }}</td>
                                                        @endif
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-start ps-3">Duplo</td>
                                                        @if(in_array($code, ['IM','RM']))
                                                            <td>{{ $mentah['mentah']['m1_2'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m1_2'] ?? 0) + floatval($mentah['mentah']['a_2'] ?? 0), 4) }}</td>
                                                            <td>{{ $mentah['mentah']['m3_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['a_2'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m3_2'] ?? 0) - floatval($mentah['mentah']['m1_2'] ?? 0), 4) }}</td>
                                                        @elseif($code === 'ASH')
                                                            <td>{{ $mentah['mentah']['m1_2'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m1_2'] ?? 0) + floatval($mentah['mentah']['m2m1_2'] ?? 0), 4) }}</td>
                                                            <td>{{ $mentah['mentah']['m2m1_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['m3_2'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m3_2'] ?? 0) - floatval($mentah['mentah']['m1_2'] ?? 0), 4) }}</td>
                                                        @elseif($code === 'VM')
                                                            <td>{{ $mentah['mentah']['m1_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['m2m1_2'] ?? '-' }}</td>
                                                            <td>{{ number_format(floatval($mentah['mentah']['m1_2'] ?? 0) + floatval($mentah['mentah']['m2m1_2'] ?? 0), 4) }}</td>
                                                            <td>{{ $mentah['mentah']['m3_2'] ?? '-' }}</td>
                                                            <td>{{ number_format((floatval($mentah['mentah']['m1_2'] ?? 0) + floatval($mentah['mentah']['m2m1_2'] ?? 0)) - floatval($mentah['mentah']['m3_2'] ?? 0), 4) }}</td>
                                                            <td>{{ $mentah['mentah']['im_d2'] ?? '-' }}</td>
                                                        @elseif(in_array($code, ['TS', 'TOTAL SULFUR', 'TOTAL SULFUR (%AD/DB)']))
                                                            <td>{{ $mentah['mentah']['mass_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['ts_2'] ?? '-' }}</td>
                                                        @elseif(in_array($code, ['CV','GCV']))
                                                            <td>{{ $mentah['mentah']['vessel_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['callid_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['wc_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['mass_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['pre_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['ee_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['vt_2'] ?? '-' }}</td>
                                                            <td>{{ $mentah['mentah']['lf_2'] ?? '-' }}</td>
                                                        @endif
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="10" class="text-muted py-4">
                                                            <i class="fas fa-info-circle me-1"></i> Data mentah tidak ditemukan untuk parameter ini.
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        <div class="tab-pane fade {{ request('tab') === 'harian' ? 'show active' : '' }}" id="harian" role="tabpanel" aria-labelledby="harian-tab">
            @if($outlierBelumInvestigasiCount > 0)
                <div class="alert alert-danger alert-dismissible fade show shadow-sm py-2 ps-3 pe-5 mb-2" role="alert" style="font-size: 0.8rem;">
                    <i class="fas fa-exclamation-triangle me-1"></i> <strong>Perhatian!</strong>
                    Terdapat <strong>{{ $outlierBelumInvestigasiCount }} hasil pengujian CRM</strong> berstatus <strong>Outlier</strong> yang belum diinvestigasi (wajib mengisi laporan CAPA).
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.65rem; padding: 0.9rem;"></button>
                </div>
            @endif

            @if($draftHarianCount > 0)
                <div class="alert alert-warning alert-dismissible fade show shadow-sm py-2 ps-3 pe-5 mb-2" role="alert" style="font-size: 0.8rem;">
                    <i class="fas fa-edit me-1"></i>
                    Terdapat <strong>{{ $draftHarianCount }} pengujian</strong> yang tersimpan sebagai <strong>Draft</strong> dan belum diselesaikan.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.65rem; padding: 0.9rem;"></button>
                </div>
            @endif
            <div class="alert alert-info border-0 shadow-sm py-2 px-3 mb-2" style="font-size: 0.8rem;">
                <i class="fas fa-info-circle me-1"></i> Pilihan botol pada menu <strong>Mulai Pengujian CRM</strong> hanya menampilkan botol yang berstatus <strong>AKTIF</strong> (lolos uji verifikasi).
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-2 p-md-3">
                    @php
                        $uniqueParams = $kegiatanList->pluck('parameterUji.nama_parameter')->filter()->unique()->sort();
                    @endphp
                    <div class="row g-2 mb-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Parameter Uji</label>
                            <select id="filterParam" class="form-select form-select-sm select2-qc">
                                <option value="">-- Semua Parameter --</option>
                                @foreach($uniqueParams as $p)
                                    <option value="{{ $p }}">{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-8 col-md-3">
                            <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Periode (Bulan & Tahun)</label>
                            <input type="month" id="filterPeriode" class="form-control form-control-sm" style="font-size: 0.82rem;">
                        </div>
                        <div class="col-4 col-md-1">
                            <button type="button" id="btnResetFilter" class="btn btn-outline-secondary btn-sm w-100 py-1.5" title="Reset"><i class="fas fa-sync-alt"></i></button>
                        </div>
                    </div>

                <div class="d-flex justify-content-end gap-2 mb-2">
                    @if($isLabOperator)
                        <form action="{{ route('qc-crm.archive') }}" method="POST" id="formArchiveHarianCrm" class="d-inline">
                            @csrf
                            <input type="hidden" name="unarchive" value="{{ !empty($isArsip) ? '1' : '0' }}">
                            <div id="archive-inputs-hariancrm"></div>
                            <button type="submit" id="btnArchiveHarianCrm" class="btn btn-sm {{ !empty($isArsip) ? 'btn-success' : 'btn-warning text-dark' }} d-none">
                                <i class="fas {{ !empty($isArsip) ? 'fa-box-open' : 'fa-archive' }} me-1"></i>
                                {{ !empty($isArsip) ? 'Keluarkan dari Arsip' : 'Arsipkan Terpilih' }}
                            </button>
                        </form>
                    @endif

                    @if(!empty($isArsip))
                        <a href="{{ route('qc-crm.index', ['tab' => 'harian']) }}" class="btn btn-sm btn-primary"><i class="fas fa-arrow-left me-1"></i> Data Aktif</a>
                    @else
                        <a href="{{ route('qc-crm.index', ['tab' => 'harian', 'arsip' => 1]) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-archive me-1"></i> Lihat Arsip</a>
                    @endif
                </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle mb-0 table-qc table-stack" id="tableHarianCRM">
                            <thead>
                                <tr>
                                    @if($isLabOperator)
                                        <th class="text-center" style="width: 35px;"><input type="checkbox" class="form-check-input" id="checkAllHarianCrm"></th>
                                    @endif
                                    <th>Tanggal Uji</th>
                                    <th>No. Lembar Kerja</th>
                                    <th>Botol CRM (Lot)</th>
                                    <th>Parameter</th>
                                    <th>True Value ± U</th>
                                    <th>Nilai Uji (Akhir)</th>
                                    <th>Analis</th>
                                    <th>Status Harian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kegiatanList as $log)
                                <tr>
                                    @if($isLabOperator)
                                        <td class="text-center"><input type="checkbox" class="form-check-input chk-hariancrm" value="{{ $log->id }}"></td>
                                    @endif
                                    <td data-label="Tanggal Uji"
                                        data-order="{{ $log->tanggal_uji->format('Y-m-d') }}"
                                        data-periode="{{ $log->tanggal_uji->format('Y-m') }}">{{ $log->tanggal_uji->format('d-m-Y') }}</td>
                                    <td data-label="No. Lembar Kerja">
                                        <span class="badge bg-light text-dark border"><i class="fas fa-file-alt text-secondary me-1"></i> {{ $log->no_lembar_kerja ?? '-' }}</span>
                                    </td>
                                    <td data-label="Botol CRM">
                                        <div>
                                            <span class="badge bg-primary">{{ $log->crmKatalog->nomor_lot ?? '-' }}</span><br>
                                            <small class="text-muted">{{ $log->crmKatalog->nama_produk ?? '' }}</small>
                                        </div>
                                    </td>
                                    <td data-label="Parameter"><span class="badge bg-secondary">{{ $log->parameterUji->nama_parameter ?? '-' }}</span></td>
                                    <td data-label="True Value ± U" class="text-muted">{{ number_format($log->cert_value, 2) }} &plusmn; {{ number_format($log->cert_u, 4) }}</td>
                                    <td data-label="Nilai Uji" class="fw-bold">{{ number_format($log->nilai_akhir, 2) }}</td>
                                    <td data-label="Analis">{{ $log->analis->nama ?? 'Unknown' }}</td>
                                        <td data-label="Status">
                                            @if($log->status_evaluasi === 'inlier')
                                                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Inlier</span>
                                            @elseif($log->status_evaluasi === 'outlier')
                                                @if($log->status_investigasi === 'menunggu_investigasi')
                                                    <a href="{{ route('qc-crm.investigasi', $log->id) }}" class="btn btn-sm btn-danger pulse-button shadow-sm fw-bold" title="Wajib Mengisi Laporan Investigasi">
                                                        <i class="fas fa-exclamation-triangle me-1"></i> Investigasi (CAPA)
                                                    </a>
                                                @else
                                                    <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Outlier</span>
                                                    <button type="button" class="btn btn-sm btn-outline-success ms-1 py-0 px-2 fw-bold shadow-sm btn-view-capa-crm"
                                                        data-tanggal="{{ \Carbon\Carbon::parse($log->tanggal_uji)->format('d M Y') }}"
                                                        data-lot="{{ $log->crmKatalog->nomor_lot ?? '-' }}"
                                                        data-produk="{{ $log->crmKatalog->nama_produk ?? '-' }}"
                                                        data-parameter="{{ strtoupper($log->parameterUji->nama_parameter ?? '-') }}"
                                                        data-analis="{{ $log->analis->nama ?? '-' }}"
                                                        data-cert="{{ number_format($log->cert_value, 2) }} &plusmn; {{ number_format($log->cert_u, 4) }}"
                                                        data-akhir="{{ number_format($log->nilai_akhir, 2) }}"
                                                        data-akar="{{ $log->akar_masalah ?? '-' }}"
                                                        data-temuan="{{ $log->catatan_investigasi ?? '-' }}"
                                                        data-perbaikan="{{ $log->tindakan_perbaikan ?? '-' }}"
                                                        data-pdf-url="{{ route('qc-crm.investigasi.pdf', $log->id) }}"
                                                        title="Lihat Laporan CAPA">
                                                        <i class="fas fa-file-alt me-1"></i> Baca CAPA
                                                    </button>
                                                @endif
                                            @elseif($log->status_evaluasi === 'draft')
                                                <a href="{{ route('qc-crm.create', ['resume' => 1, 'crm_id' => $log->crm_katalog_id]) }}" class="btn btn-sm btn-warning fw-bold shadow-sm" style="font-size: 0.72rem;">
                                                    <i class="fas fa-edit me-1"></i> Lanjutkan Draft
                                                </a>
                                            @endif
                                            @if($log->status_evaluasi !== 'draft' && !($log->status_evaluasi === 'outlier' && $log->status_investigasi === 'selesai_investigasi'))
                                                <a href="{{ route('qc-crm.edit', $log->id) }}" class="btn btn-sm btn-warning text-dark ms-1 py-0 px-2 shadow-sm" title="Edit Data">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                        </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="chartCrm" role="tabpanel" aria-labelledby="chart-tab">
            <div class="card shadow-sm border-0">
                <div class="card-body p-2 p-md-3">
                    <h6 class="fw-bold mb-3"><i class="fas fa-chart-area me-2" style="color: var(--sl-primary);"></i>Control Chart CRM</h6>

                    <div class="row g-2 mb-3 align-items-end">
                        <div class="col-12 col-md-3">
                            <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Pilih Botol CRM</label>
                            <select id="chartFilterBotol" class="form-select form-select-sm select2-qc">
                                <option value="">-- Pilih Botol --</option>
                                @foreach($katalogs->where('is_active', true) as $k)
                                    <option value="{{ $k->id }}">{{ $k->nomor_lot }} - {{ $k->nama_produk }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Pilih Parameter Uji</label>
                            <select id="chartFilterParam" class="form-select form-select-sm select2-qc" disabled>
                                <option value="">-- Pilih Botol dulu --</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Tanggal Mulai</label>
                            <input type="date" id="chartStartDate" class="form-control form-control-sm">
                        </div>
                        <div class="col-6 col-md-2">
                            <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.72rem;">Tanggal Sampai</label>
                            <input type="date" id="chartEndDate" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-md-2 d-grid d-md-block">
                            <button id="btnLoadChart" class="btn btn-corporate-blue btn-sm shadow-sm fw-semibold px-3 w-100" style="font-size: 0.8rem;" disabled>
                                <i class="fas fa-sync-alt me-1"></i> Tampilkan Chart
                            </button>
                        </div>
                    </div>
                    <div id="alertTrend" class="alert alert-warning border-start border-4 border-warning shadow-sm py-2 d-none" role="alert" style="font-size: 0.8rem;">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        <strong>Terdeteksi Trend!</strong> <span id="alertTrendMsg"></span>
                    </div>
                    <div id="chartContainer" style="display: none;">
                        <div class="row g-2 mb-3" id="chartLegendBoxes"></div>
                        <div class="chart-wrap">
                            <canvas id="crmControlChart"></canvas>
                        </div>

                        <hr class="my-3">
                        <h6 class="fw-bold mb-2" style="font-size: 0.85rem;"><i class="fas fa-table me-2" style="color: var(--sl-primary);"></i>Tabel Data Control Chart</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover text-center align-middle mb-0 table-qc">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal Uji</th>
                                        <th>Analis</th>
                                        <th>Nilai Akhir</th>
                                        <th>True Value &plusmn; U</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="chartTableBody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="chartEmpty" class="text-center py-4 text-muted">
                        <i class="fas fa-chart-line fa-3x mb-3 opacity-25"></i>
                        <p class="mb-0">Pilih Botol CRM dan Parameter Uji, lalu klik <strong>Tampilkan Chart</strong>.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalViewCapaQcCrm" tabindex="-1" aria-labelledby="modalViewCapaCrmLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title fw-bold" id="modalViewCapaCrmLabel">
                            <i class="fas fa-file-signature me-2"></i>Laporan CAPA Pengujian CRM
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="card border-0 bg-light p-3 mb-3">
                            <div class="row g-2 small">
                                <div class="col-md-6"><strong>Tanggal Uji:</strong> <span id="crmCapaTanggal">-</span></div>
                                <div class="col-md-6"><strong>Nomor Lot:</strong> <span id="crmCapaLot" class="fw-bold text-primary">-</span></div>
                                <div class="col-md-6"><strong>Parameter:</strong> <span id="crmCapaParam" class="fw-bold text-danger">-</span></div>
                                <div class="col-md-6"><strong>Analis:</strong> <span id="crmCapaAnalis">-</span></div>
                                <div class="col-md-6"><strong>Nilai Sertifikat:</strong> <span id="crmCapaCert">-</span></div>
                                <div class="col-md-6"><strong>Hasil Lab (Outlier):</strong> <span id="crmCapaAkhir" class="badge bg-danger fs-6">-</span></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary mb-1"><i class="fas fa-tag me-1"></i>Kategori Akar Masalah</label>
                            <div class="p-2 border rounded bg-white fw-bold text-dark" id="crmCapaAkar">-</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary mb-1"><i class="fas fa-search me-1"></i>Detail Temuan Investigasi</label>
                            <div class="p-3 border rounded bg-white" style="white-space: pre-wrap;" id="crmCapaTemuan">-</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary mb-1"><i class="fas fa-tools me-1"></i>Tindakan Perbaikan (Corrective Action)</label>
                            <div class="p-3 border rounded bg-white" style="white-space: pre-wrap;" id="crmCapaPerbaikan">-</div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light justify-content-between">
                        <a href="#" id="btnDownloadCrmCapaPdf" target="_blank" class="btn btn-outline-danger shadow-sm">
                            <i class="fas fa-file-pdf me-1"></i> Cetak Lembar CAPA (PDF)
                        </a>
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script>window.jQuery || document.write('<script src="https://code.jquery.com/jquery-3.7.0.min.js"><\/script>');</script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

<script>
$(function () {

    $('.select2-qc').select2({ theme: 'bootstrap-5', width: '100%' });

    function filterKatalog() {
        const q  = $('#katalogSearch').val().toLowerCase().trim();
        const st = $('#filterStatusBotol').val();
        const ex = $('#filterExpiry').val();
        let shown = 0;

        document.querySelectorAll('#tableKatalog tbody tr.katalog-row').forEach(tr => {
            const ok = (!q  || tr.dataset.search.includes(q))
                    && (!st || tr.dataset.status === st)
                    && (!ex || tr.dataset.expiry === ex);
            tr.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });

        const hasRows = document.querySelectorAll('#tableKatalog tbody tr.katalog-row').length > 0;
        document.getElementById('katalogNoResult').classList.toggle('d-none', shown > 0 || !hasRows);
    }

    let katalogTimer = null;
    $('#katalogSearch').on('input', function () {
        clearTimeout(katalogTimer);
        katalogTimer = setTimeout(filterKatalog, 250);
    });
    $('#filterStatusBotol, #filterExpiry').on('change', filterKatalog);
    $('#btnResetKatalog').on('click', function () {
        $('#katalogSearch').val('');
        $('#filterStatusBotol, #filterExpiry').val('').trigger('change.select2');
        filterKatalog();
    });
    const tableHarian = $('#tableHarianCRM').DataTable({
        dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        order: [],
        pageLength: 10,
        language: {
            lengthMenu: "Tampil _MENU_ data",
            info: "Menampilkan _START_ s/d _END_ dari _TOTAL_ riwayat",
            infoEmpty: "Tidak ada data riwayat",
            paginate: {
                first: "Awal", last: "Akhir",
                next: "<i class='fas fa-chevron-right' style='font-size:10px'></i>",
                previous: "<i class='fas fa-chevron-left' style='font-size:10px'></i>"
            }
        }
    });

    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (settings.nTable.id !== 'tableHarianCRM') return true;

        const filterParam   = $('#filterParam').val();
        const filterPeriode = $('#filterPeriode').val();

        const rowNode    = tableHarian.row(dataIndex).node();
        const rowPeriode = $(rowNode).find('td:eq(1)').data('periode');
        const rowParam   = (data[4] || '').trim();

        if (filterParam && rowParam !== filterParam) return false;
        if (filterPeriode && rowPeriode !== filterPeriode) return false;
        return true;
    });

    $('#filterParam, #filterPeriode').on('change', function () { tableHarian.draw(); });
    $('#btnResetFilter').on('click', function () {
        $('#filterParam').val('').trigger('change.select2');
        $('#filterPeriode').val('');
        tableHarian.draw();
    });

});

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-view-capa-crm');
        if (!btn) return;

        document.getElementById('crmCapaTanggal').textContent = btn.dataset.tanggal;
        document.getElementById('crmCapaLot').textContent = `${btn.dataset.lot} (${btn.dataset.produk})`;
        document.getElementById('crmCapaParam').textContent = btn.dataset.parameter;
        document.getElementById('crmCapaAnalis').textContent = btn.dataset.analis;
        document.getElementById('crmCapaCert').textContent = btn.dataset.cert;
        document.getElementById('crmCapaAkhir').textContent = btn.dataset.akhir;
        document.getElementById('crmCapaAkar').textContent = btn.dataset.akar;
        document.getElementById('crmCapaTemuan').textContent = btn.dataset.temuan;
        document.getElementById('crmCapaPerbaikan').textContent = btn.dataset.perbaikan;
        document.getElementById('btnDownloadCrmCapaPdf').href = btn.dataset.pdfUrl;

        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalViewCapaQcCrm'));
        modal.show();
    });
</script>

<style>
    .nav-tabs .nav-link {
        color: #6c757d;
        border: none;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        padding-bottom: 12px;
    }
    .nav-tabs .nav-link:hover {
        color: #495057;
        border-color: transparent;
    }
    .nav-tabs .nav-link.active {
        color: #6f42c1;
        border-bottom: 3px solid #6f42c1;
        background-color: transparent;
    }

    .dataTables_wrapper .dataTables_paginate {
        margin-top: 15px !important;
        float: right;
    }
    .dataTables_wrapper .pagination {
        border: 1px solid #d4d4d4;
        border-radius: 6px;
        padding: 0;
        margin: 0;
        display: inline-flex;
        align-items: center;
        background-color: #fff;
    }
    .dataTables_wrapper .page-item .page-link {
        border: none;
        color: #555;
        font-weight: 500;
        background: transparent;
        margin: 0;
        padding: 8px 16px;
        box-shadow: none !important;
    }
    .dataTables_wrapper .page-item .page-link:hover {
        background-color: #f8f9fa;
        color: #000;
    }
    .dataTables_wrapper .page-item.active .page-link {
        border-top: 1px solid #000 !important;
        border-bottom: 1px solid #000 !important;
        border-left: 1px solid #000 !important;
        border-right: 1px solid #000 !important;
        background-color: transparent !important;
        color: #111 !important;
        font-weight: bold;
        border-radius: 0;
        margin-top: -1px;
        margin-bottom: -1px;
        padding: 8px 16px;
        position: relative;
        z-index: 2;
    }
    .dataTables_wrapper .page-item:last-child .page-link {
        border-left: 1px solid #e0e0e0;
        border-radius: 0;
    }
    .dataTables_wrapper .page-item:first-child .page-link {
        border-radius: 0;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const spinnerButtons = document.querySelectorAll('.btn-spinner');

    spinnerButtons.forEach(btn => {
        if (!btn.hasAttribute('data-original-html')) {
            btn.setAttribute('data-original-html', btn.innerHTML);
        }

        btn.addEventListener('click', function() {
            this.style.pointerEvents = 'none';
            this.classList.add('disabled');
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Loading...';
        });
    });
});

window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        const spinnerButtons = document.querySelectorAll('.btn-spinner');
        spinnerButtons.forEach(btn => {
            btn.style.pointerEvents = 'auto';
            btn.classList.remove('disabled');

            if (btn.hasAttribute('data-original-html')) {
                btn.innerHTML = btn.getAttribute('data-original-html');
            }
        });
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>
(function() {
    let crmChart = null;
    if (typeof ChartDataLabels !== 'undefined') Chart.register(ChartDataLabels);

    $('#chartFilterBotol').on('change', function () {
        const $param = $('#chartFilterParam');
        const btnLoad = document.getElementById('btnLoadChart');
        btnLoad.disabled = true;

        if (!this.value) {
            $param.html('<option value="">-- Pilih Botol dulu --</option>').prop('disabled', true).trigger('change.select2');
            return;
        }

        $param.html('<option value="">-- Memuat... --</option>').prop('disabled', true).trigger('change.select2');

        fetch('/api/crm-katalog/' + this.value + '/parameters')
            .then(r => r.json())
            .then(data => {
                let opts = '<option value="">-- Pilih Parameter --</option>';
                data.forEach(item => {
                    const nama = item.parameter_uji ? item.parameter_uji.nama_parameter : 'Parameter #' + item.parameter_uji_id;
                    opts += '<option value="' + item.parameter_uji_id + '">' + nama + '</option>';
                });
                $param.html(opts).prop('disabled', false).trigger('change.select2');
            });
    });

    $('#chartFilterParam').on('change', function () {
        document.getElementById('btnLoadChart').disabled = !this.value;
    });

    document.getElementById('btnLoadChart').addEventListener('click', function () {
        const katalogId = $('#chartFilterBotol').val();
        const paramId   = $('#chartFilterParam').val();
        const startDate = document.getElementById('chartStartDate').value;
        const endDate   = document.getElementById('chartEndDate').value;
        if (!katalogId || !paramId) return;

        const btn = this;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memuat...';
        btn.disabled = true;

        const resetBtn = () => {
            btn.innerHTML = '<i class="fas fa-sync-alt me-1"></i> Tampilkan Chart';
            btn.disabled = false;
        };

        const params = new URLSearchParams({
            crm_katalog_id: katalogId,
            parameter_uji_id: paramId
        });
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);

        fetch('{{ route("qc-crm.chart.data") }}?' + params.toString())
            .then(r => r.json())
            .then(result => {
                resetBtn();

                if (!result.logs || result.logs.length === 0) {
                    document.getElementById('chartContainer').style.display = 'none';
                    document.getElementById('chartEmpty').innerHTML = '<i class="fas fa-inbox fa-3x mb-3 opacity-25"></i><p class="text-muted mb-0">Belum ada data pengujian harian final untuk kombinasi ini.</p>';
                    document.getElementById('chartEmpty').style.display = 'block';
                    document.getElementById('alertTrend').classList.add('d-none');
                    return;
                }

                document.getElementById('chartEmpty').style.display = 'none';
                document.getElementById('chartContainer').style.display = 'block';
                renderChart(result);
            })
            .catch(resetBtn);
    });

    document.getElementById('chartStartDate').addEventListener('change', function () {
        document.getElementById('chartEndDate').min = this.value || '';
    });
    document.getElementById('chartEndDate').addEventListener('change', function () {
        document.getElementById('chartStartDate').max = this.value || '';
    });

    function renderChart(result) {
        const logs = result.logs;
        const certVal = result.cert_value;
        const certU = result.cert_u;
        const batasAtas = certVal + certU;
        const batasBawah = certVal - certU;

        const alertEl = document.getElementById('alertTrend');
        if (result.trend_warning) {
            alertEl.classList.remove('d-none');
            document.getElementById('alertTrendMsg').textContent =
                '7 titik berturut-turut berada di ' + result.trend_warning + ' True Value. Disarankan melakukan pengecekan/kalibrasi alat.';
        } else {
            alertEl.classList.add('d-none');
        }

        document.getElementById('chartLegendBoxes').innerHTML = `
            <div class="col-md-3 col-6"><div class="p-2 border rounded text-center bg-danger bg-opacity-10"><small class="d-block text-muted">Batas Atas (TV + U)</small><strong class="text-danger">${batasAtas.toFixed(4)}</strong></div></div>
            <div class="col-md-3 col-6"><div class="p-2 border rounded text-center bg-success bg-opacity-10"><small class="d-block text-muted">True Value (Sertifikat)</small><strong class="text-success">${certVal.toFixed(4)}</strong></div></div>
            <div class="col-md-3 col-6"><div class="p-2 border rounded text-center bg-danger bg-opacity-10"><small class="d-block text-muted">Batas Bawah (TV - U)</small><strong class="text-danger">${batasBawah.toFixed(4)}</strong></div></div>
            <div class="col-md-3 col-6"><div class="p-2 border rounded text-center"><small class="d-block text-muted">Jumlah Data</small><strong>${logs.length} Pengujian</strong></div></div>
        `;

        const labels = [];
        const dataPoints = [];
        const pointColors = [];
        const pointRadii = [];

        function formatTgl(str) {
            if (!str) return '-';
            let d = new Date(str);
            if (isNaN(d.getTime())) return str.substring(0, 10);
            return ("0" + d.getDate()).slice(-2) + "/" + ("0" + (d.getMonth() + 1)).slice(-2) + "/" + d.getFullYear();
        }

        logs.forEach((log, idx) => {
            labels.push(formatTgl(log.tanggal_uji));
            dataPoints.push(parseFloat(log.nilai_akhir));

            const isTrend = result.trend_indices && result.trend_indices.includes(idx);
            if (log.status_evaluasi === 'outlier') {
                pointColors.push('rgba(220, 53, 69, 1)'); pointRadii.push(7);
            } else if (isTrend) {
                pointColors.push('rgba(255, 152, 0, 1)'); pointRadii.push(6);
            } else {
                pointColors.push('rgba(0, 0, 0, 1)'); pointRadii.push(4);
            }
        });

        const len = Math.max(10, labels.length);
        for (let i = labels.length; i < 10; i++) labels.push('...');

        if (crmChart) crmChart.destroy();

        const ctx = document.getElementById('crmControlChart').getContext('2d');
        crmChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Nilai QC',
                        data: dataPoints,
                        borderColor: 'rgba(0, 0, 0, 0.6)',
                        backgroundColor: 'transparent',
                        pointBackgroundColor: pointColors,
                        pointBorderColor: pointColors,
                        pointRadius: pointRadii,
                        pointHoverRadius: 8,
                        borderWidth: 2,
                        tension: 0.3,
                        order: 0,
                        datalabels: {
                            align: 'top', anchor: 'end',
                            color: '#333', font: { weight: 'bold', size: 11 },
                            formatter: v => parseFloat(v).toFixed(2)
                        }
                    },
                    { label: 'True Value', data: Array(len).fill(certVal), borderColor: 'rgba(25, 135, 84, 0.9)', borderWidth: 2, pointRadius: 0, order: 1, datalabels: { display: false } },
                    { label: 'Batas Atas (TV + U)', data: Array(len).fill(batasAtas), borderColor: 'rgba(220, 53, 69, 0.7)', borderWidth: 2, borderDash: [6, 4], pointRadius: 0, order: 2, datalabels: { display: false } },
                    { label: 'Batas Bawah (TV - U)', data: Array(len).fill(batasBawah), borderColor: 'rgba(220, 53, 69, 0.7)', borderWidth: 2, borderDash: [6, 4], pointRadius: 0, order: 3, datalabels: { display: false } }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 20,
                        right: 20,
                        left: 10,
                        bottom: 10
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function (c) {
                                if (c.datasetIndex === 0) {
                                    const log = logs[c.dataIndex];
                                    if (!log) return 'Nilai: ' + c.raw;
                                    return 'Nilai: ' + parseFloat(c.raw).toFixed(4) + ' | ' + log.status_evaluasi.toUpperCase();
                                }
                                return c.dataset.label + ': ' + parseFloat(c.raw).toFixed(4);
                            }
                        }
                    },
                    legend: { position: 'bottom', labels: { boxWidth: 20, font: { size: 11 } } }
                },
                scales: {
                    x: {
                        offset: true,
                        ticks: {
                            maxRotation: 0,
                            font: { size: 11 }
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        suggestedMax: batasAtas + (certU * 0.5),
                        suggestedMin: batasBawah - (certU * 0.5),
                        ticks: {
                            font: { size: 11 }
                        }
                    }
                }
            }
        });

        let tbody = '';
        logs.forEach((log, idx) => {
            const isOutlier = log.status_evaluasi === 'outlier';
            const isTrend = result.trend_indices && result.trend_indices.includes(idx);
            let statusLabel = isOutlier ? '<span class="badge bg-danger">Outlier</span>' : '<span class="badge bg-success">Inlier</span>';
            if (isTrend) statusLabel += ' <span class="badge bg-warning text-dark">Trend</span>';

            tbody += '<tr' + (isTrend ? ' class="table-warning"' : '') + '>' +
                '<td>' + (idx + 1) + '</td>' +
                '<td>' + formatTgl(log.tanggal_uji) + '</td>' +
                '<td>' + (log.analis ? log.analis.nama : '-') + '</td>' +
                '<td class="' + (isOutlier ? 'text-danger fw-bold' : 'text-success') + '">' + parseFloat(log.nilai_akhir).toFixed(4) + '</td>' +
                '<td class="text-nowrap">' + certVal.toFixed(4) + ' &plusmn; ' + certU.toFixed(4) + '</td>' +
                '<td>' + statusLabel + '</td>' +
                '</tr>';
        });
        document.getElementById('chartTableBody').innerHTML = tbody;
    }
})();

function setupArchiveCheckbox(checkAllId, chkClass, inputContainerId, btnId) {
    function sync() {
        let checked = document.querySelectorAll('.' + chkClass + ':checked');
        let container = document.getElementById(inputContainerId);
        let btn = document.getElementById(btnId);
        if (!container || !btn) return;
        container.innerHTML = '';
        checked.forEach(cb => {
            let inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'ids[]';
            inp.value = cb.value;
            container.appendChild(inp);
        });
        btn.classList.toggle('d-none', checked.length === 0);
    }
    let checkAll = document.getElementById(checkAllId);
    if (checkAll) {
        checkAll.addEventListener('change', function() {
            document.querySelectorAll('.' + chkClass).forEach(cb => cb.checked = this.checked);
            sync();
        });
    }
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains(chkClass)) sync();
    });
}

setupArchiveCheckbox('checkAllKatalog', 'chk-katalog', 'archive-inputs-katalog', 'btnArchiveKatalog');
setupArchiveCheckbox('checkAllHarianCrm', 'chk-hariancrm', 'archive-inputs-hariancrm', 'btnArchiveHarianCrm');

</script>
@endsection