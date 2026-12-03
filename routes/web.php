<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SdmController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\HistoricalBahanAcuanController;
use App\Http\Controllers\ParameterUjiController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\HasilUjiController;
use App\Http\Controllers\RiwayatTindakLanjutController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\RoleSwitcherController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuditLogArchiveController;
use App\Http\Controllers\HakAksesController;
use App\Http\Controllers\MonitoringRuanganController;
use App\Http\Controllers\PeralatanRuanganController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\EvaluasiKalibrasiController;
use App\Http\Controllers\PerbaikanAlatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\KelolaUserController;
use App\Http\Controllers\VerifikasiMutuController;
use App\Http\Controllers\QcInhouseController;
use App\Http\Controllers\QcHarianController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ParameterToleransiController;
use App\Http\Controllers\CrmKatalogController;
use App\Http\Controllers\QcCrmController;
use App\Http\Controllers\QcUjiBandingController;

// Public Routes
Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

Route::get('/public/alat/{kode_alat}', [AlatController::class, 'inputKalibrasiByKode'])->where('kode_alat', '.*')->name('alat.public-scan');

// Authenticated & Force Password Change Routes
Route::middleware(['auth', 'force.password.change', 'workspace.resolve', 'pegawai.terbatas'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Pindah workspace (hanya akun ber-workspace ALL)
    Route::post('/workspace/switch', [\App\Http\Controllers\WorkspaceController::class, 'switch'])->name('workspace.switch');

    // Alat export (sebelumnya terbuka tanpa login)
    Route::get('/alat/{id}/export-pdf', [AlatController::class, 'exportPdf'])->name('alat.export-pdf');
    Route::get('/alat/{id}/export-excel', [AlatController::class, 'exportExcel'])->name('alat.export-excel');
    Route::get('/alat/{id}/export-word', [AlatController::class, 'exportWord'])->name('alat.export-word');

    // HANYA UNTUK DEVELOPMENT: login sebagai role lain tanpa password
    if (app()->environment('local')) {
        Route::post('/switch-role', [RoleSwitcherController::class, 'switchRole'])->name('switch-role');
    }

    Route::prefix('evaluasi-kalibrasi')->name('evaluasi-kalibrasi.')->group(function () {
        Route::get('arsip', [EvaluasiKalibrasiController::class, 'arsip'])->name('arsip');
        Route::patch('arsipkan-semua', [EvaluasiKalibrasiController::class, 'arsipkanSemua'])->name('arsipkan-semua');
        Route::patch('tampilkan-semua', [EvaluasiKalibrasiController::class, 'tampilkanSemua'])->name('tampilkan-semua');
        Route::delete('hapus-terpilih', [EvaluasiKalibrasiController::class, 'hapusTerpilih'])->name('hapus-terpilih');
        Route::delete('hapus-semua', [EvaluasiKalibrasiController::class, 'hapusSemua'])->name('hapus-semua');
        Route::patch('{evaluasi}/arsipkan', [EvaluasiKalibrasiController::class, 'arsipkan'])->name('arsipkan');
        Route::patch('{evaluasi}/tampilkan', [EvaluasiKalibrasiController::class, 'tampilkan'])->name('tampilkan');
    });

    Route::resource('evaluasi-kalibrasi', EvaluasiKalibrasiController::class)->parameters([
        'evaluasi-kalibrasi' => 'evaluasi'
    ]);

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password.update');

    // SDM / Personil
    Route::prefix('sdm')->name('sdm.')->group(function () {
        Route::get('/', [SdmController::class, 'index'])->name('index');
        Route::get('/create', [SdmController::class, 'create'])->name('create');
        Route::post('/', [SdmController::class, 'store'])->name('store');
        Route::post('/kategori', [SdmController::class, 'storeKategori'])->name('kategori.store');
        Route::delete('/kategori/{kode}', [SdmController::class, 'destroyKategori'])->name('kategori.destroy');
        Route::delete('/destroy-bulk', [SdmController::class, 'destroyBulk'])->name('destroy-bulk');
        Route::delete('/destroy-all', [SdmController::class, 'destroyAll'])->name('destroy-all');

        Route::get('/competency-matrix', [SdmController::class, 'competencyMatrix'])->name('competency-matrix');
        Route::get('/competency-matrix/pdf', [SdmController::class, 'competencyMatrixPdf'])->name('competency-matrix.pdf');

        Route::get('/template-cv', [SdmController::class, 'templateCv'])->name('template-cv');
        Route::post('/template-cv', [SdmController::class, 'uploadTemplateCv'])->name('template-cv.upload');
        Route::post('/template-cv/{templateId}/aktifkan', [SdmController::class, 'aktifkanTemplateCv'])->name('template-cv.aktifkan');
        Route::delete('/template-cv/{templateId}', [SdmController::class, 'hapusTemplateCv'])->name('template-cv.hapus');

        Route::get('/{id}/edit', [SdmController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SdmController::class, 'update'])->name('update');
        Route::delete('/{id}', [SdmController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/aktifkan', [SdmController::class, 'activate'])->name('activate');
        Route::delete('/{id}/permanen', [SdmController::class, 'forceDestroy'])->name('force-destroy');

        Route::post('/{id}/akun', [SdmController::class, 'storeAkun'])->name('akun.store');

        Route::get('/{id}/kompetensi', [SdmController::class, 'kompetensiDetail'])->name('kompetensi.detail');
        Route::post('/{id}/kompetensi', [SdmController::class, 'storeKompetensi'])->name('kompetensi.store');
        Route::put('/{id}/kompetensi/{kompetensiId}', [SdmController::class, 'updateKompetensi'])->name('kompetensi.update');
        Route::delete('/{id}/kompetensi/{kompetensiId}', [SdmController::class, 'destroyKompetensi'])->name('kompetensi.destroy');
        Route::get('/{id}/kompetensi/{kompetensiId}/file', [SdmController::class, 'showKompetensiFile'])->name('kompetensi.file');
        Route::post('/{id}/kompetensi/{kompetensiId}/file', [SdmController::class, 'uploadKompetensiFile'])->name('kompetensi.file.upload');
        Route::get('/{id}/cv', [SdmController::class, 'showCv'])->name('cv');
        Route::post('/{id}/cv', [SdmController::class, 'uploadCv'])->name('cv.upload');
    });

    // Alat & Pemeliharaan
    Route::post('/alat/parse-sertifikat', [AlatController::class, 'parseSertifikat'])->name('alat.parse-sertifikat');
    Route::resource('alat', AlatController::class);

    Route::prefix('alat/{id}')->name('alat.')->group(function () {
        Route::get('input-kalibrasi', [AlatController::class, 'inputKalibrasi'])->name('input-kalibrasi');
        Route::post('input-kalibrasi', [AlatController::class, 'storeInputKalibrasi'])->name('store-input-kalibrasi');

        Route::get('pemeliharaan', [AlatController::class, 'pemeliharaanBulanan'])->name('pemeliharaan');
        Route::post('pemeliharaan/update', [AlatController::class, 'updatePemeliharaanHarian'])->name('pemeliharaan.update');
        Route::get('item-pemeliharaan', [AlatController::class, 'editItemPemeliharaan'])->name('item-pemeliharaan.edit');
        Route::post('item-pemeliharaan', [AlatController::class, 'updateItemPemeliharaan'])->name('item-pemeliharaan.update');

        Route::get('pemeliharaan/pdf', [AlatController::class, 'exportPemeliharaanPdf'])->name('pemeliharaan.pdf');
        Route::get('pemeliharaan/excel', [AlatController::class, 'exportPemeliharaanExcel'])->name('pemeliharaan.excel');

        Route::post('perbaikan', [PerbaikanAlatController::class, 'store'])->name('perbaikan.store');
        Route::put('perbaikan/{riwayat_perbaikan_id}', [PerbaikanAlatController::class, 'update'])->name('perbaikan.update');
    });

    // Barang & Pengadaan
    Route::get('barang/cetak-periode', [BarangController::class, 'printPeriode'])->name('barang.cetak-periode');
    Route::resource('barang', BarangController::class);
    Route::post('/barang/{id}/pengeluaran', [BarangController::class, 'storePengeluaran'])->name('barang.pengeluaran');

    Route::get('/pengadaan/export-pdf', [PengadaanController::class, 'exportPdf'])->name('pengadaan.exportPdf');

    Route::get('/pengadaan/arsip', [PengadaanController::class, 'indexArsip'])->name('pengadaan.arsip');
    Route::post('/pengadaan/arsip-semua-selesai', [PengadaanController::class, 'arsipSemuaSelesai'])->name('pengadaan.arsipSemuaSelesai');
    Route::post('/pengadaan/{id}/arsip', [PengadaanController::class, 'arsipPerBaris'])->name('pengadaan.arsipPerBaris');
    Route::post('/pengadaan/{id}/restore', [PengadaanController::class, 'restoreArsip'])->name('pengadaan.restoreArsip');
    Route::delete('/pengadaan/{id}/hapus-permanen', [PengadaanController::class, 'destroyPermanen'])->name('pengadaan.destroyPermanen');
    Route::post('/pengadaan/arsip/restore-semua', [PengadaanController::class, 'restoreSemuaArsip'])->name('pengadaan.restoreSemuaArsip');
    Route::delete('/pengadaan/arsip/hapus-semua', [PengadaanController::class, 'destroySemuaArsip'])->name('pengadaan.destroySemuaArsip');

    Route::resource('pengadaan', PengadaanController::class);
    Route::post('/pengadaan/{id}/approve', [PengadaanController::class, 'approve'])->name('pengadaan.approve');
    Route::post('/pengadaan/{id}/terima', [PengadaanController::class, 'konfirmasiTerima'])->name('pengadaan.konfirmasiTerima');
    Route::put('/pengadaan/{id}/update-progres', [PengadaanController::class, 'updateProgres'])->name('pengadaan.update-progres');
    Route::put('/pengadaan/{id}/batal-progres', [PengadaanController::class, 'batalProgres'])->name('pengadaan.batal-progres');

    // Monitoring Ruangan
    Route::middleware('workspace:LAB')->prefix('inventori')->name('inventori.')->group(function () {
        Route::get('/monitoring-ruangan', [MonitoringRuanganController::class, 'index'])->name('monitoring.index');
        Route::post('/monitoring-ruangan/update', [MonitoringRuanganController::class, 'updateBaris'])->name('monitoring.updateBaris');
        Route::post('/monitoring-persyaratan', [MonitoringRuanganController::class, 'updatePersyaratan'])->name('updatePersyaratan');
        Route::post('/monitoring-ruangan/update-persyaratan', [MonitoringRuanganController::class, 'updatePersyaratan'])->name('monitoring.updatePersyaratan');
        Route::get('/monitoring-ruangan/export-pdf', [MonitoringRuanganController::class, 'exportPdf'])->name('monitoring.exportPdf');
        Route::post('/monitoring-ruangan/kalibrasi/{alatId}', [MonitoringRuanganController::class, 'storeTitikKalibrasi'])->name('monitoring.storeKalibrasi');
        Route::delete('/monitoring-ruangan/kalibrasi-item/{id}', [MonitoringRuanganController::class, 'destroyTitikKalibrasi'])->name('monitoring.destroyKalibrasi');
        Route::post('/monitoring-ruangan/upload-referensi', [MonitoringRuanganController::class, 'uploadReferensi'])->name('monitoring.uploadReferensi');
        Route::put('/monitoring-ruangan/referensi/{id}', [MonitoringRuanganController::class, 'updateReferensi'])->name('monitoring.updateReferensi');
        Route::delete('/monitoring-ruangan/referensi/{id}', [MonitoringRuanganController::class, 'destroyReferensi'])->name('monitoring.destroyReferensi');
        Route::post('/monitoring-ruangan/peralatan', [PeralatanRuanganController::class, 'store'])->name('monitoring.storePeralatan');
        Route::put('/monitoring-ruangan/peralatan/{id}', [PeralatanRuanganController::class, 'update'])->name('monitoring.updatePeralatan');
        Route::delete('/monitoring-ruangan/peralatan/{id}', [PeralatanRuanganController::class, 'destroy'])->name('monitoring.destroyPeralatan');
    });

    Route::middleware('workspace:LAB')->group(function () {

    // Parameter Uji & CRM
    Route::resource('parameter-uji', ParameterUjiController::class);
    Route::get('/parameter-uji/{parameter_uji}/calculate-stats', [ParameterUjiController::class, 'calculateHistoricalStats'])->name('parameter-uji.calculate-stats');
    Route::get('/parameter-uji/{parameter_uji}/control-chart', [ParameterUjiController::class, 'controlChart'])->name('parameter-uji.control-chart');
    Route::match(['get', 'post'], 'parameter-uji/{parameter_uji}/cetak', [ParameterUjiController::class, 'cetakControlChart'])->name('parameter-uji.cetak-control-chart');
    Route::post('/parameter-uji/store-crm', [ParameterUjiController::class, 'storeCrmKatalog'])->name('parameter-uji.store-crm');

    // CRM Katalog CRUD
    Route::resource('crm-katalog', \App\Http\Controllers\CrmKatalogController::class);
    Route::post('crm-katalog/{id}/sertifikat', [\App\Http\Controllers\CrmKatalogController::class, 'storeSertifikat'])->name('crm-katalog.store-sertifikat');
    Route::delete('crm-katalog/{id}/sertifikat/{sertifikat_id}', [\App\Http\Controllers\CrmKatalogController::class, 'destroySertifikat'])->name('crm-katalog.destroy-sertifikat');
    Route::get('crm-katalog/{id}/verifikasi-administratif', [\App\Http\Controllers\CrmKatalogController::class, 'verifikasiAdministratifForm'])->name('crm-katalog.verifikasi-administratif.form');
    Route::post('crm-katalog/{id}/verifikasi-administratif', [\App\Http\Controllers\CrmKatalogController::class, 'verifikasiAdministratifStore'])->name('crm-katalog.verifikasi-administratif.store');
    Route::get('crm-katalog/{id}/verifikasi-teknis', [\App\Http\Controllers\CrmKatalogController::class, 'verifikasiTeknisForm'])->name('crm-katalog.verifikasi-teknis.form');
    Route::post('crm-katalog/{id}/verifikasi-teknis', [\App\Http\Controllers\CrmKatalogController::class, 'verifikasiTeknisStore'])->name('crm-katalog.verifikasi-teknis.store');
    Route::get('crm-katalog/{katalog_id}/investigasi/{verif_id}', [\App\Http\Controllers\CrmKatalogController::class, 'investigasiVerifTeknis'])->name('crm-katalog.verifikasi-teknis.investigasi');
    Route::post('crm-katalog/{katalog_id}/investigasi/{verif_id}', [\App\Http\Controllers\CrmKatalogController::class, 'storeInvestigasiVerifTeknis'])->name('crm-katalog.verifikasi-teknis.investigasi.store');
    Route::post('crm-katalog/archive', [CrmKatalogController::class, 'archive'])->name('crm-katalog.archive');

    // Pengujian Harian QC CRM
    Route::middleware('role:Koordinator Laboratorium,Analis Lab,Kabid Inspeksi dan Solusi Perdagangan,Kabid Dukungan Bisnis,Admin Aplikasi')->group(function () {
        Route::resource('qc-crm', \App\Http\Controllers\QcCrmController::class)->only(['index', 'show']);
        Route::get('qc-crm/chart/data', [\App\Http\Controllers\QcCrmController::class, 'chartData'])->name('qc-crm.chart.data');
        Route::get('api/crm-katalog/{id}/parameters', [\App\Http\Controllers\QcCrmController::class, 'apiGetParameters'])->name('api.crm-katalog.parameters');
        Route::get('qc-crm/{id}/investigasi/pdf', [\App\Http\Controllers\QcCrmController::class, 'cetakInvestigasiPdf'])->name('qc-crm.investigasi.pdf');

        Route::middleware('role:Koordinator Laboratorium,Analis Lab')->group(function () {
            Route::resource('qc-crm', \App\Http\Controllers\QcCrmController::class)->except(['index', 'show']);
            Route::get('qc-crm/{id}/investigasi', [\App\Http\Controllers\QcCrmController::class, 'investigasi'])->name('qc-crm.investigasi');
            Route::post('qc-crm/{id}/investigasi', [\App\Http\Controllers\QcCrmController::class, 'storeInvestigasi'])->name('qc-crm.investigasi.store');
            Route::post('qc-crm/archive', [QcCrmController::class, 'archive'])->name('qc-crm.archive');
        });
    });

    // QC Uji Banding & Toleransi
    Route::get('qc-uji-banding/master-toleransi', [ParameterToleransiController::class, 'index'])->name('master.toleransi.index');
    Route::post('qc-uji-banding/master-toleransi', [ParameterToleransiController::class, 'store'])->name('master.toleransi.store');
    Route::put('qc-uji-banding/master-toleransi/{id}', [ParameterToleransiController::class, 'update'])->name('master.toleransi.update');
    Route::delete('qc-uji-banding/master-toleransi/{id}', [ParameterToleransiController::class, 'destroy'])->name('master.toleransi.destroy');
    Route::post('qc-uji-banding/draft', [QcUjiBandingController::class, 'storeDraft'])->name('qc-uji-banding.draft.store');
    Route::resource('qc-uji-banding', QcUjiBandingController::class);
    Route::get('qc-uji-banding/{id}/investigasi/{param_id}', [QcUjiBandingController::class, 'investigasi'])->name('qc-uji-banding.investigasi');
    Route::put('qc-uji-banding/{id}/investigasi/{param_id}', [QcUjiBandingController::class, 'storeInvestigasi'])->name('qc-uji-banding.store-investigasi');
    Route::get('qc-uji-banding/{id}/cetak/pdf/{param_id}', [QcUjiBandingController::class, 'cetakLksPdf'])->name('qc-uji-banding.cetak.pdf');
    Route::get('qc-uji-banding/{id}/cetak/word/{param_id}', [QcUjiBandingController::class, 'cetakLksWord'])->name('qc-uji-banding.cetak.word');
    Route::get('qc-uji-banding/{id}/evaluasi', [QcUjiBandingController::class, 'evaluasiForm'])->name('qc-uji-banding.evaluasi.form');
    Route::post('qc-uji-banding/{id}/evaluasi', [QcUjiBandingController::class, 'evaluasiStore'])->name('qc-uji-banding.evaluasi.store');
    Route::get('qc-uji-banding/{id}/ringkasan', [QcUjiBandingController::class, 'ringkasanUnjukKerja'])->name('qc-uji-banding.ringkasan');
    Route::post('qc-uji-banding/{id}/upload-vendor-file', [QcUjiBandingController::class, 'uploadVendorFile'])->name('qc-uji-banding.upload-vendor-file');
    Route::delete('qc-uji-banding/{id}/hapus-vendor-file', [QcUjiBandingController::class, 'hapusVendorFile'])->name('qc-uji-banding.hapus-vendor-file');
    Route::get('qc-uji-banding/{id}/download-vendor-file', [QcUjiBandingController::class, 'downloadVendorFile'])->name('qc-uji-banding.download-vendor-file');

    // AFT Kalibrasi Endpoints
    Route::post('aft-kalibrasi', [QcUjiBandingController::class, 'aftKalibrasiStore'])->name('aft.kalibrasi.store');
    Route::get('aft-kalibrasi', [QcUjiBandingController::class, 'aftKalibrasiList'])->name('aft.kalibrasi.list');
    Route::get('aft-kalibrasi/{id}', [QcUjiBandingController::class, 'aftKalibrasiShow'])->name('aft.kalibrasi.show');

    Route::get('/laporan-investigasi', [\App\Http\Controllers\LaporanInvestigasiController::class, 'index'])
        ->name('laporan-investigasi.index');
    }); // end workspace:LAB (parameter uji, CRM, QC uji banding)

    // Library
    Route::middleware('modul:library_manage,tambah_ubah')->group(function () {
        Route::get('/library/create', [LibraryController::class, 'create'])->name('library.create');
        Route::get('/library/arsip', [LibraryController::class, 'archive'])->name('library.archive');
        Route::post('/library', [LibraryController::class, 'store'])->name('library.store');
        Route::get('/library/{id}/edit', [LibraryController::class, 'edit'])->name('library.edit');
        Route::put('/library/{id}', [LibraryController::class, 'update'])->name('library.update');
        Route::delete('/library/{id}', [LibraryController::class, 'destroy'])->name('library.destroy');
        Route::patch('/library/{id}/aktifkan', [LibraryController::class, 'activate'])->name('library.activate');
        Route::get('/library/{id}/revisi', [LibraryController::class, 'createRevision'])->name('library.revision.create');
        Route::post('/library/{id}/revisi', [LibraryController::class, 'storeRevision'])->name('library.revision.store');
    });

    Route::middleware('modul:library_manage,lihat')->group(function () {
        Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
        Route::get('/library/export/pdf', [LibraryController::class, 'exportPdf'])->name('library.export.pdf');
        Route::get('/library/{id}/versions/{versionId}/download', [LibraryController::class, 'downloadVersion'])->name('library.version.download');
        Route::get('/library/{id}', [LibraryController::class, 'show'])->name('library.show');
        Route::get('/library/{id}/download', [LibraryController::class, 'download'])->name('library.download');
        Route::get('/library/{id}/preview', [LibraryController::class, 'preview'])->name('library.preview');

        Route::patch('/library/arsipkan-semua', [LibraryController::class, 'archiveAll'])->name('library.archive-all');
        Route::patch('/library/tampilkan-semua', [LibraryController::class, 'activateAll'])->name('library.activate-all');
    });

    Route::middleware('workspace:LAB')->group(function () {

        // Kegiatan & Hasil Uji
        Route::resource('kegiatan', KegiatanController::class);
        Route::post('/kegiatan/{id}/unlock', [KegiatanController::class, 'unlock'])->name('kegiatan.unlock');

        Route::resource('hasil-uji', HasilUjiController::class);
        Route::post('/hasil-uji/{id}/retest', [HasilUjiController::class, 'retest'])->name('hasil-uji.retest');
        Route::post('/hasil-uji/{id}/override', [HasilUjiController::class, 'overrideWestgard'])->name('hasil-uji.override');
        Route::post('/hasil-uji/{id}/override-evaluasi', [HasilUjiController::class, 'overrideEvaluasi'])->name('hasil-uji.override-evaluasi');

        Route::resource('tindak-lanjut', RiwayatTindakLanjutController::class)->except(['destroy']);
        Route::post('/tindak-lanjut/{id}/komentar', [RiwayatTindakLanjutController::class, 'storeKomentar'])->name('tindak-lanjut.komentar.store');

        // Reporting
        Route::get('reporting', [ReportingController::class, 'index'])->name('reporting.index');
        Route::get('reporting/pdf', [ReportingController::class, 'exportPdf'])->name('reporting.pdf');
    }); // end workspace:LAB (kegiatan, hasil uji, tindak lanjut, reporting)

    // Audit Log & Arsip
    Route::middleware('modul:audit_log,lihat')->group(function () {
        Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');
        Route::get('audit-log/archive', [AuditLogArchiveController::class, 'index'])->name('audit-log.archive');
        Route::get('audit-log/archive/{id}', [AuditLogArchiveController::class, 'show'])->name('audit-log.archive.show');

        Route::delete('audit-log/destroy-bulk', [AuditLogController::class, 'destroyBulk'])->name('audit-log.destroy-bulk');
        Route::delete('audit-log/destroy-all', [AuditLogController::class, 'destroyAll'])->name('audit-log.destroy-all');
        Route::delete('audit-log/archive/destroy-bulk', [AuditLogArchiveController::class, 'destroyBulk'])->name('audit-log.archive.destroy-bulk');
        Route::delete('audit-log/archive/destroy-all', [AuditLogArchiveController::class, 'destroyAll'])->name('audit-log.archive.destroy-all');

        Route::get('audit-log/{id}', [AuditLogController::class, 'show'])->name('audit-log.show');
    });

    // Manajemen Pengguna & Hak Akses
    Route::middleware('modul:manajemen_pengguna,lihat')->group(function () {
        Route::get('hak-akses', [HakAksesController::class, 'index'])->name('hak-akses.index');
        Route::post('hak-akses', [HakAksesController::class, 'update'])->name('hak-akses.update');
        Route::get('kelola-user', [KelolaUserController::class, 'index'])->name('kelola-user.index');
    });

    Route::middleware('modul:manajemen_pengguna,tambah_ubah')->group(function () {
        Route::post('kelola-user', [KelolaUserController::class, 'store'])->name('kelola-user.store');
        Route::delete('kelola-user/destroy-bulk', [KelolaUserController::class, 'destroyBulk'])->name('kelola-user.destroy-bulk');
        Route::delete('kelola-user/destroy-all', [KelolaUserController::class, 'destroyAll'])->name('kelola-user.destroy-all');
        Route::put('kelola-user/{id}', [KelolaUserController::class, 'update'])->name('kelola-user.update');
        Route::delete('kelola-user/{id}', [KelolaUserController::class, 'destroy'])->name('kelola-user.destroy');
    });

    // Notifikasi
    Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
        Route::get('/', [NotifikasiController::class, 'index'])->name('index');
        Route::get('/{id}/klik', [NotifikasiController::class, 'klikNotifikasi'])->name('klik');
        Route::post('/{id}/read', [NotifikasiController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [NotifikasiController::class, 'markAllAsRead'])->name('read-all');
        Route::get('/unread-count', [NotifikasiController::class, 'getUnreadCount'])->name('unread-count');
    });

    Route::middleware('workspace:LAB')->group(function () {

    // Verifikasi Mutu & QC
    Route::get('verifikasi-mutu', [VerifikasiMutuController::class, 'index'])->name('verifikasi-mutu.index');

        Route::prefix('qc-inhouse')->name('qc-inhouse.')
        ->middleware('role:Koordinator Laboratorium,Analis Lab,Kabid Inspeksi dan Solusi Perdagangan,Kabid Dukungan Bisnis,Admin Aplikasi')
        ->group(function () {
            Route::get('/', [QcInhouseController::class, 'index'])->name('index');
            Route::get('/{id}/cetak-label', [QcInhouseController::class, 'cetakLabel'])->name('cetak-label');

            Route::middleware('role:Koordinator Laboratorium,Analis Lab')->group(function () {
                Route::get('/create', [QcInhouseController::class, 'create'])->name('create');
                Route::post('/', [QcInhouseController::class, 'store'])->name('store');
                Route::get('/{id}/pemilihan', [QcInhouseController::class, 'showPemilihan'])->name('pemilihan');
                Route::get('/{id}/preparasi', [QcInhouseController::class, 'showPreparasi'])->name('preparasi');
                Route::post('/{id}/preparasi', [QcInhouseController::class, 'storePreparasi'])->name('preparasi.store');
                Route::get('/{id}/instruksi-homogenitas', [QcInhouseController::class, 'showInstruksiHomogenitas'])->name('instruksi-homogenitas');
                Route::get('/{id}/homogenitas', [QcInhouseController::class, 'showHomogenitas'])->name('homogenitas');
                Route::post('/{id}/homogenitas', [QcInhouseController::class, 'storeHomogenitas'])->name('homogenitas.store');
                Route::get('/{id}/penetapan-target', [QcInhouseController::class, 'showPenetapanTarget'])->name('penetapan-target');
                Route::post('/{id}/penetapan-target', [QcInhouseController::class, 'storePenetapanTarget'])->name('penetapan-target.store');
                Route::get('/{id}/stabilitas', [QcInhouseController::class, 'showStabilitas'])->name('stabilitas');
                Route::post('/{id}/stabilitas', [QcInhouseController::class, 'storeStabilitas'])->name('stabilitas.store');
                Route::post('/{id}/aktifkan', [QcInhouseController::class, 'aktifkan'])->name('aktifkan');
                Route::post('/{id}/nonaktifkan', [QcInhouseController::class, 'nonaktifkan'])->name('nonaktifkan');
                Route::post('/{id}/investigasi', [QcInhouseController::class, 'storeInvestigasi'])->name('investigasi');
                Route::post('/{id}/preparasi-ulang', [QcInhouseController::class, 'preparasiUlang'])->name('preparasi-ulang');
                Route::post('/archive', [QcInhouseController::class, 'archive'])->name('archive');
            });

            Route::get('/{id}', [QcInhouseController::class, 'show'])->name('show');
        });

    Route::prefix('qc-harian')->name('qc-harian.')->group(function () {
        Route::get('/', [QcHarianController::class, 'index'])->name('index');
        Route::get('/create', [QcHarianController::class, 'create'])->name('create');
        Route::post('/', [QcHarianController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [QcHarianController::class, 'edit'])->name('edit');
        Route::put('/{id}', [QcHarianController::class, 'update'])->name('update');
        Route::get('/draft/{id}/edit', [QcHarianController::class, 'editDraft'])->name('draft.edit');
        Route::delete('/draft/{id}', [QcHarianController::class, 'destroyDraft'])->name('draft.destroy');
        Route::get('/print-pdf', [QcHarianController::class, 'printPdf'])->name('print-pdf');
        Route::get('/{parameter_uji_id}/chart', [QcHarianController::class, 'chart'])->name('chart');
        Route::get('/{id}/investigasi', [QcHarianController::class, 'investigasi'])->name('investigasi');
        Route::post('/{id}/investigasi', [QcHarianController::class, 'storeInvestigasi'])->name('investigasi.store');
        Route::get('/{id}/investigasi/pdf', [QcHarianController::class, 'cetakInvestigasiPdf'])->name('investigasi.pdf');
        Route::post('/archive', [QcHarianController::class, 'archive'])->name('archive');
    });

    }); // end workspace:LAB (verifikasi mutu, qc-inhouse, qc-harian)

    // Peminjaman Alat berbentuk logbook per alat (khusus workspace Non-Lab)
    Route::middleware(['workspace:NON_LAB', 'modul:peminjaman,lihat'])->prefix('peminjaman')->name('peminjaman.')->group(function () {
        $c = \App\Http\Controllers\LogbookController::class;
        Route::get('/', [$c, 'index'])->name('index');
        Route::get('/pdf', [$c, 'pdfSemua'])->name('pdf-semua');
        Route::get('/alat/{id}', [$c, 'show'])->name('alat');
        Route::get('/alat/{id}/pdf', [$c, 'pdf'])->name('alat.pdf');
        Route::post('/alat/{id}', [$c, 'store'])->name('store');
        Route::post('/catatan/{id}/approve', [$c, 'approve'])->name('approve');
        Route::post('/catatan/{id}/reject', [$c, 'reject'])->name('reject');
        Route::post('/catatan/{id}/batal', [$c, 'batal'])->name('batal');
        Route::post('/catatan/{id}/hapus', [$c, 'hapus'])->name('hapus');
        Route::post('/catatan/{id}/kembali', [$c, 'kembali'])->name('kembali');
        Route::post('/catatan/{id}/verifikasi', [$c, 'verifikasi'])->name('verifikasi');
    });

    // Historical Penggunaan Bahan Acuan
    Route::prefix('historical-bahan-acuan')->name('bahan-acuan.')->controller(HistoricalBahanAcuanController::class)->group(function () {
        Route::get('/', 'index')->name('index')->withoutMiddleware('pegawai.terbatas');
        Route::post('/', 'store')->name('store');

        Route::get('/{id}/cetak/pdf', 'cetakPdf')->name('cetak.pdf')->withoutMiddleware('pegawai.terbatas');

        Route::get('/{id}', 'show')->name('show')->withoutMiddleware('pegawai.terbatas');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');

        Route::post('/{id}/pemeriksaan', 'storePemeriksaan')->name('pemeriksaan.store');
        Route::put('/{id}/pemeriksaan/{rowId}', 'updatePemeriksaan')->name('pemeriksaan.update');
        Route::delete('/{id}/pemeriksaan/{rowId}', 'destroyPemeriksaan')->name('pemeriksaan.destroy');

        Route::post('/{id}/penggunaan', 'storePenggunaan')->name('penggunaan.store');
        Route::put('/{id}/penggunaan/{rowId}', 'updatePenggunaan')->name('penggunaan.update');
        Route::delete('/{id}/penggunaan/{rowId}', 'destroyPenggunaan')->name('penggunaan.destroy');
    });

});
