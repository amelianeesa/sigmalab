<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\MonitoringRuangan;
use App\Models\Alat;
use App\Models\TitikKalibrasi;
use App\Models\DokumenReferensiRuangan;
use App\Models\PeralatanRuangan;
use App\Models\RiwayatKalibrasi;
use App\Models\PersyaratanRuangan;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class MonitoringRuanganController extends Controller
{
    private const NAMA_BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    public function index(Request $request)
    {
        $daftarAlat = Alat::where(function($query) {
            $query->where('nama_alat', 'LIKE', '%Thermohygrometer%')
                  ->orWhere('nama_alat', 'LIKE', '%Thermo Hygrometer%');
        })->get();

        $alatId = $request->input('alat_id');
        $alatAktif = $alatId ? Alat::where('alat_id', $alatId)->first() : null;

        $bulan = $request->input('bulan') ?: self::NAMA_BULAN[(int) date('n') - 1];
        $tahun = (int) ($request->input('tahun') ?: date('Y'));
        $ruangan = trim((string) $request->input('nama_ruangan', ''));

        $daftarPeriode = $alatAktif ? $this->daftarPeriode($alatAktif->alat_id) : collect();

        $nomorBulan = (int) array_search($bulan, self::NAMA_BULAN, true) + 1;
        $jumlahHari = (int) date('t', mktime(0, 0, 0, $nomorBulan, 1, $tahun));

        $periodeHarian = [];
        for ($i = 1; $i <= $jumlahHari; $i++) {
            $periodeHarian[$i] = $this->periodeTanggal($daftarPeriode, $tahun, $bulan, $i)['kunci'] ?? null;
        }

        $periodeBulan = $daftarPeriode
            ->whereIn('kunci', array_filter($periodeHarian))
            ->sortBy('kunci')
            ->values();
        $kalibrasiTerakhir = $alatAktif
            ? RiwayatKalibrasi::where('alat_id', $alatAktif->alat_id)->latest('tgl_kalibrasi')->first()
            : null;

        $bulan = $request->input('bulan', 'Januari');
        $tahun = $request->input('tahun', date('Y'));
        $ruangan = $request->input('nama_ruangan', '');

        $periodeAktif = $periodeBulan->firstWhere('kunci', $request->input('periode')) ?? $periodeBulan->last();

        $dataPeriode = [];
        $titikKalibrasiList = collect();
        $persyaratan = null;

        foreach ($periodeBulan as $periode) {
            $titik = $this->titikPeriode($alatAktif->alat_id, $periode);
            $syarat = $this->persyaratanPeriode($ruangan, $alatAktif->alat_id, $periode);

            $dataPeriode[$periode['kunci']] = [
                'siap' => $titik->isNotEmpty(),
                'suhu' => [
                    'titik' => $this->titikUntukJs($titik, 'temperature'),
                    'min' => $syarat?->suhu_min,
                    'max' => $syarat?->suhu_max,
                ],
                'lembap' => [
                    'titik' => $this->titikUntukJs($titik, 'humidity'),
                    'min' => $syarat?->kelembaban_min,
                    'max' => $syarat?->kelembaban_max,
                ],
            ];

            if ($periode['kunci'] === $periodeAktif['kunci']) {
                $titikKalibrasiList = $titik;
                $persyaratan = $syarat;
            }
        }

        $titikSuhu = $titikKalibrasiList->where('kategori', 'temperature');
        $titikLembap = $titikKalibrasiList->where('kategori', 'humidity');

        $batasAcuan = [
            'suhuMin' => $titikSuhu->isNotEmpty() ? (float) $titikSuhu->min('equipment_reading') : null,
            'suhuMax' => $titikSuhu->isNotEmpty() ? (float) $titikSuhu->max('equipment_reading') : null,
            'lembapMin' => $titikLembap->isNotEmpty() ? (float) $titikLembap->min('equipment_reading') : null,
            'lembapMax' => $titikLembap->isNotEmpty() ? (float) $titikLembap->max('equipment_reading') : null,
        ];

        $monitoringData = MonitoringRuangan::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('nama_ruangan', $ruangan)
            ->where('alat_id', $alatId)
            ->get()
            ->keyBy('tanggal');

        $dokumenList = DokumenReferensiRuangan::where('alat_id', $alatId)
            ->where('nama_ruangan', $ruangan)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();

        $peralatanList = $ruangan !== ''
            ? PeralatanRuangan::where('nama_ruangan', $ruangan)->orderBy('nama_peralatan')->get()
            : collect();

        $canManage = $this->bolehKelola();

        $peralatanList = !empty($ruangan)
            ? PeralatanRuangan::where('nama_ruangan', trim($ruangan))->orderBy('nama_peralatan')->get()
            : collect();

        return view('monitoring_ruangan.index', compact(
            'daftarAlat', 
            'alatAktif', 
            'kalibrasiTerakhir',
            'bulan', 
            'tahun', 
            'ruangan', 
            'monitoringData', 
            'alatId', 
            'persyaratanSuhu', 
            'persyaratanKelembaban',
            'dokumenList',
            'peralatanList',
            'titikKalibrasiList',
            'periodeHarian',
            'periodeBulan',
            'periodeAktif',
            'dataPeriode',
            'canManage'
        ));
    }

    private function bolehKelola(): bool
    {
        return in_array(Auth::user()->role->nama_role ?? '', [
            'Koordinator Laboratorium', 'Koordinator Lab', 'Analis Lab', 'Analis', 'Admin Aplikasi',
        ]);
    }

    private function daftarPeriode($alatId): Collection
    {
        return RiwayatKalibrasi::where('alat_id', $alatId)
            ->whereNotNull('tgl_kalibrasi')
            ->whereNotNull('tgl_akhir')
            ->orderByDesc('tgl_kalibrasi')
            ->get()
            ->map(function ($riwayat) {
                $mulai = Carbon::parse($riwayat->tgl_kalibrasi)->format('Y-m-d');

                return [
                    'kunci' => $mulai,
                    'mulai' => $mulai,
                    'akhir' => Carbon::parse($riwayat->tgl_akhir)->format('Y-m-d'),
                ];
            })
            ->unique('kunci')
            ->values();
    }

    private function periodeTanggal(Collection $daftarPeriode, int $tahun, string $bulan, int $tanggal): ?array
    {
        $indeks = array_search($bulan, self::NAMA_BULAN, true);

        if ($indeks === false || !checkdate($indeks + 1, $tanggal, $tahun)) {
            return null;
        }

        $hari = sprintf('%04d-%02d-%02d', $tahun, $indeks + 1, $tanggal);

        return $daftarPeriode->first(fn($periode) => $hari >= $periode['mulai'] && $hari <= $periode['akhir']);
    }

    private function titikPeriode($alatId, array $periode): Collection
    {
        return TitikKalibrasi::where('alat_id', $alatId)
            ->whereDate('tanggal_kalibrasi', $periode['mulai'])
            ->orderBy('kategori')
            ->orderBy('equipment_reading')
            ->get()
            ->toBase();
    }

    private function persyaratanPeriode(string $ruangan, $alatId, array $periode): ?PersyaratanRuangan
    {
        if ($ruangan === '') {
            return null;
        }

        return PersyaratanRuangan::where('nama_ruangan', $ruangan)
            ->where('alat_id', $alatId)
            ->whereDate('tanggal_kalibrasi', $periode['mulai'])
            ->first();
    }

    private function titikUntukJs(Collection $titik, string $kategori): array
    {
        return $titik->where('kategori', $kategori)
            ->map(fn($item) => ['x' => (float) $item->equipment_reading, 'y' => (float) $item->standard_reading])
            ->sortBy('x')
            ->values()
            ->all();
    }

    private function hitungKoreksi(array $titik, float $nilai): ?float
    {
        if (!$titik) {
            return null;
        }

        $akhir = count($titik) - 1;

        if ($nilai <= $titik[0]['x']) {
            return round($titik[0]['y'], 2);
        }

        for ($i = 0; $i < $akhir; $i++) {
            [$bawah, $atas] = [$titik[$i], $titik[$i + 1]];

            if ($nilai <= $atas['x'] && $atas['x'] != $bawah['x']) {
                return round($bawah['y'] + (($nilai - $bawah['x']) / ($atas['x'] - $bawah['x'])) * ($atas['y'] - $bawah['y']), 2);
            }
        }

        return round($titik[$akhir]['y'], 2);
    }

    public function storeTitikKalibrasi(Request $request, $alatId)
    {
        abort_unless($this->bolehKelola(), 403);

        $request->validate([
            'periode' => 'required|date_format:Y-m-d',
            'temperature_equipment.*' => 'nullable|numeric',
            'temperature_standard.*' => 'nullable|numeric',
            'humidity_equipment.*' => 'nullable|numeric',
            'humidity_standard.*' => 'nullable|numeric',
        ]);

        $periode = $this->daftarPeriode($alatId)->firstWhere('kunci', $request->periode);
        $kalibrasiTerakhir = RiwayatKalibrasi::where('alat_id', $alatId)->latest('tgl_kalibrasi')->first();

        if (!$kalibrasiTerakhir?->tgl_kalibrasi || !$kalibrasiTerakhir?->tgl_akhir) {
            return redirect()->back()->with('error', 'Lengkapi data kalibrasi alat ini terlebih dahulu di menu Alat & Kalibrasi.');
        }

        $tglKalibrasi = Carbon::parse($kalibrasiTerakhir->tgl_kalibrasi)->format('Y-m-d');
        $tglExpired = Carbon::parse($kalibrasiTerakhir->tgl_akhir)->format('Y-m-d');

        if (!$periode) {
            return redirect()->back()->with('error', 'Data kalibrasi untuk periode ini belum ada di menu Alat & Kalibrasi.');
        }

        foreach (['temperature', 'humidity'] as $kategori) {
            foreach ((array) $request->input("{$kategori}_equipment", []) as $index => $equipment) {
                $standard = $request->input("{$kategori}_standard.{$index}");

                if (is_null($equipment) || is_null($standard)) {
                    continue;
                }

                TitikKalibrasi::create([
                    'alat_id' => $alatId,
                    'kategori' => $kategori,
                    'equipment_reading' => $equipment,
                    'standard_reading' => $standard,
                    'tanggal_kalibrasi' => $periode['mulai'],
                    'tanggal_expired' => $periode['akhir'],
                ]);
            }
        }

        return redirect()->back()->with('success', 'Titik acuan kalibrasi Humidity & Temperature berhasil disimpan!');
    }

    public function destroyTitikKalibrasi($id)
    {
        abort_unless($this->bolehKelola(), 403);

        TitikKalibrasi::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Titik acuan kalibrasi berhasil dihapus!');
    }

    public function updatePersyaratan(Request $request)
    {
        abort_unless($this->bolehKelola(), 403);

        $data = $request->validate([
            'alat_id' => 'required|integer',
            'periode' => 'required|date_format:Y-m-d',
            'nama_ruangan' => 'required|string|max:255',
            'bulan' => 'required',
            'tahun' => 'required|integer',
            'suhu_min' => 'nullable|numeric|required_with:suhu_max',
            'suhu_max' => 'nullable|numeric|required_with:suhu_min|gte:suhu_min',
            'kelembaban_min' => 'nullable|numeric|required_with:kelembaban_max',
            'kelembaban_max' => 'nullable|numeric|required_with:kelembaban_min|gte:kelembaban_min',
        ]);

        $daftarPeriode = $this->daftarPeriode($data['alat_id']);
        $periode = $daftarPeriode->firstWhere('kunci', $data['periode']);

        if (!$periode) {
            return redirect()->back()->with('error', 'Data kalibrasi untuk periode ini belum ada di menu Alat & Kalibrasi.');
        }

        $persyaratan = PersyaratanRuangan::updateOrCreate(
            [
                'nama_ruangan' => trim($data['nama_ruangan']),
                'alat_id' => $data['alat_id'],
                'tanggal_kalibrasi' => $periode['mulai'],
            ],
            [
                'tanggal_expired' => $periode['akhir'],
                'suhu_min' => $data['suhu_min'] ?? null,
                'suhu_max' => $data['suhu_max'] ?? null,
                'kelembaban_min' => $data['kelembaban_min'] ?? null,
                'kelembaban_max' => $data['kelembaban_max'] ?? null,
            ]
        );

        $tanggalPeriode = array_values(array_filter(
            range(1, 31),
            fn($tanggal) => ($this->periodeTanggal($daftarPeriode, (int) $data['tahun'], $data['bulan'], $tanggal)['kunci'] ?? null) === $periode['kunci']
        ));

        MonitoringRuangan::where('nama_ruangan', $persyaratan->nama_ruangan)
            ->where('alat_id', $data['alat_id'])
            ->where('bulan', $data['bulan'])
            ->where('tahun', $data['tahun'])
            ->whereIn('tanggal', $tanggalPeriode)
            ->update([
                'persyaratan_suhu' => $persyaratan->teksSuhu(),
                'persyaratan_kelembaban' => $persyaratan->teksKelembaban(),
            ]);

        $titikList = $this->titikPeriode($data['alat_id'], $periode);

        $peringatan = [];
        $kategori = ['suhu' => 'temperature', 'kelembaban' => 'humidity'];

        foreach ($kategori as $nama => $jenis) {
            $titik = $titikList->where('kategori', $jenis);

            if ($titik->isEmpty()) {
                continue;
            }

            $acuanMin = (float) $titik->min('equipment_reading');
            $acuanMax = (float) $titik->max('equipment_reading');
            $syaratMin = isset($data[$nama . '_min']) ? (float) $data[$nama . '_min'] : null;
            $syaratMax = isset($data[$nama . '_max']) ? (float) $data[$nama . '_max'] : null;

            $luar = ($syaratMin !== null && ($syaratMin < $acuanMin || $syaratMin > $acuanMax))
                || ($syaratMax !== null && ($syaratMax < $acuanMin || $syaratMax > $acuanMax));

            if ($luar) {
                $peringatan[] = "{$nama} ({$syaratMin} - {$syaratMax}) di luar titik acuan kalibrasi ({$acuanMin} - {$acuanMax})";
            }
        }

        if ($peringatan) {
            return redirect()->back()->with('error', 'Persyaratan disimpan dengan peringatan: persyaratan ' . implode(', ', $peringatan) . '.');
        }

        return redirect()->back()->with('success', 'Persyaratan suhu dan kelembaban berhasil disimpan.');
    }

    public function updateBaris(Request $request)
    {
        abort_unless($this->bolehKelola(), 403);

        $request->validate([
            'alat_id' => 'required|integer',
            'bulan' => 'required',
            'tahun' => 'required|integer',
            'nama_ruangan' => 'required',
            'tanggal' => 'required|integer|min:1|max:31',
            'suhu_pembacaan_1' => 'nullable|numeric',
            'suhu_pembacaan_2' => 'nullable|numeric',
            'kelembaban_pembacaan_1' => 'nullable|numeric',
            'kelembaban_pembacaan_2' => 'nullable|numeric',
        ]);

        $alatId = $request->alat_id;
        $userLogin = Auth::user();
        $namaAnalisLogin = $userLogin->name ?? ($userLogin->username ?? 'Analis');

        $periode = $this->periodeTanggal(
            $this->daftarPeriode($alatId),
            (int) $request->tahun,
            $request->bulan,
            (int) $request->tanggal
        );

        if (!$periode) {
            return redirect()->back()->with('error', "Tanggal {$request->tanggal} {$request->bulan} {$request->tahun} di luar masa kalibrasi alat. Input data kalibrasi di menu Alat & Kalibrasi terlebih dahulu.");
        }

        $titikList = $this->titikPeriode($alatId, $periode);

        if ($titikList->isEmpty()) {
            return redirect()->back()->with('error', 'Titik acuan untuk periode kalibrasi tanggal tersebut belum diinput.');
        }

        $persyaratan = $this->persyaratanPeriode(trim($request->nama_ruangan), $alatId, $periode);

        $kolom = [
            'suhu_pembacaan_1' => ['suhu_terkoreksi_1', 'temperature', 'suhu pagi'],
            'suhu_pembacaan_2' => ['suhu_terkoreksi_2', 'temperature', 'suhu sore'],
            'kelembaban_pembacaan_1' => ['kelembaban_terkoreksi_1', 'humidity', 'kelembaban pagi'],
            'kelembaban_pembacaan_2' => ['kelembaban_terkoreksi_2', 'humidity', 'kelembaban sore'],
        ];

        $terkoreksi = [];
        $peringatan = [];

        foreach ($kolom as $input => [$output, $kategori, $label]) {
            $terkoreksi[$output] = null;

            if (!$request->filled($input)) {
                continue;
            }

            $nilai = (float) $request->input($input);
            $titik = $titikList->where('kategori', $kategori);
            $min = $titik->min('equipment_reading');
            $max = $titik->max('equipment_reading');

            $luarAcuan = $min !== null && ($nilai < $min || $nilai > $max);
            $luarSyarat = $kategori === 'temperature'
                ? $persyaratan?->suhuDiLuar($nilai)
                : $persyaratan?->kelembabanDiLuar($nilai);

            if ($luarAcuan) {
                $peringatan[] = "{$label} ({$nilai}) di luar titik acuan";
            } else {
                $terkoreksi[$output] = $this->hitungKoreksi($this->titikUntukJs($titikList, $kategori), $nilai);
            }

            if ($luarSyarat) {
                $peringatan[] = "{$label} ({$nilai}) di luar persyaratan ruangan";
            }
        }

        $kunci = [
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'nama_ruangan' => $request->nama_ruangan,
            'alat_id' => $alatId,
            'tanggal' => $request->tanggal,
        ];

        $lama = MonitoringRuangan::where($kunci)->first();

        $paraf1 = $lama?->paraf_1 ?: ($request->anyFilled(['suhu_pembacaan_1', 'kelembaban_pembacaan_1', 'waktu_1']) ? $namaAnalisLogin : null);
        $paraf2 = $lama?->paraf_2 ?: ($request->anyFilled(['suhu_pembacaan_2', 'kelembaban_pembacaan_2', 'waktu_2']) ? $namaAnalisLogin : null);

        MonitoringRuangan::updateOrCreate($kunci, array_merge($terkoreksi, [
            'persyaratan_suhu' => $persyaratan?->teksSuhu(),
            'persyaratan_kelembaban' => $persyaratan?->teksKelembaban(),
            'waktu_1' => $request->waktu_1,
            'suhu_pembacaan_1' => $request->suhu_pembacaan_1,
            'kelembaban_pembacaan_1' => $request->kelembaban_pembacaan_1,
            'paraf_1' => $paraf1,
            'waktu_2' => $request->waktu_2,
            'suhu_pembacaan_2' => $request->suhu_pembacaan_2,
            'kelembaban_pembacaan_2' => $request->kelembaban_pembacaan_2,
            'paraf_2' => $paraf2,
            'status' => $request->status,
        ]));

        if ($peringatan) {
            return redirect()->back()->with('error', "Data tanggal {$request->tanggal} disimpan dengan peringatan: " . implode(', ', $peringatan) . '.');
        }

        return redirect()->back()->with('success', "Data monitoring tanggal {$request->tanggal} berhasil disimpan!");
    }

    public function exportPdf(Request $request)
    {
        $alatId = $request->input('alat_id');
        $ruangan = $request->input('nama_ruangan');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $monitoringData = [];
        for ($i = 1; $i <= 31; $i++) {
            $monitoringData[$i] = MonitoringRuangan::where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('nama_ruangan', $ruangan)
                ->where('alat_id', $alatId)
                ->where('tanggal', $i)
                ->first();
        }

        $firstRecord = collect($monitoringData)->first(fn($item) => $item !== null);
        $daftarPeriode = $this->daftarPeriode($alatId);
        $periode = collect(range(1, 31))
            ->map(fn($tanggal) => $this->periodeTanggal($daftarPeriode, (int) $tahun, (string) $bulan, $tanggal))
            ->filter()
            ->last();
        $persyaratan = $periode ? $this->persyaratanPeriode(trim((string) $ruangan), $alatId, $periode) : null;
        $persyaratanSuhu = $firstRecord?->persyaratan_suhu ?? $persyaratan?->teksSuhu() ?? '-';
        $persyaratanKelembaban = $firstRecord?->persyaratan_kelembaban ?? $persyaratan?->teksKelembaban() ?? '-';
        $alat = Alat::where('alat_id', $alatId)->first();

        $userCetak = Auth::user();
        $namaUserCetak = $userCetak?->personil?->nama ?? ($userCetak?->name ?? ($userCetak?->username ?? 'System'));

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('monitoring_ruangan.pdf', compact(
            'monitoringData',
            'alat',
            'bulan',
            'tahun',
            'ruangan',
            'persyaratanSuhu',
            'persyaratanKelembaban',
            'namaUserCetak'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream("Rekap_Monitoring_{$ruangan}_{$bulan}_{$tahun}.pdf");
    }

    public function uploadReferensi(Request $request)
    {
        abort_unless($this->bolehKelola(), 403);

        $request->validate([
            'dokumen_referensi' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:2048',
            'nama_ruangan'      => 'required',
            'bulan'             => 'required',
            'tahun'             => 'required',
            'alat_id'           => 'required',
        ]);

        if ($request->hasFile('dokumen_referensi')) {
            $file = $request->file('dokumen_referensi');
            $namaAsli = $file->getClientOriginalName();
            $filename = time() . '_' . $namaAsli;
            $path = $file->storeAs('dokumen_referensi', $filename, 'public');

            DokumenReferensiRuangan::create([
                'alat_id'        => $request->alat_id,
                'nama_ruangan'   => $request->nama_ruangan,
                'bulan'          => $request->bulan,
                'tahun'          => $request->tahun,
                'file_path'      => $path,
                'nama_file_asli' => $namaAsli,
            ]);
        }

        return redirect()->route('inventori.monitoring.index', [
            'alat_id'      => $request->alat_id,
            'nama_ruangan' => $request->nama_ruangan,
            'bulan'        => $request->bulan,
            'tahun'        => $request->tahun,
        ])->with('success', 'Dokumen referensi berhasil ditambahkan.');
    }

    public function updateReferensi(Request $request, $id)
    {
        abort_unless($this->bolehKelola(), 403);

        $request->validate([
            'dokumen_referensi' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
            'nama_file_asli'    => 'nullable|string|max:255',
        ]);

        $dokumen = DokumenReferensiRuangan::findOrFail($id);

        if ($request->hasFile('dokumen_referensi')) {
            if (Storage::disk('public')->exists($dokumen->file_path)) {
                Storage::disk('public')->delete($dokumen->file_path);
            }

            $file = $request->file('dokumen_referensi');
            $namaAsli = $file->getClientOriginalName();
            $filename = time() . '_' . $namaAsli;
            $path = $file->storeAs('dokumen_referensi', $filename, 'public');

            $dokumen->file_path = $path;
            $dokumen->nama_file_asli = $namaAsli;
        }

        if ($request->filled('nama_file_asli')) {
            $dokumen->nama_file_asli = $request->nama_file_asli;
        }

        $dokumen->save();

        return redirect()->back()->with('success', 'Dokumen referensi berhasil diperbarui.');
    }

    public function destroyReferensi($id)
    {
        abort_unless($this->bolehKelola(), 403);

        $dokumen = DokumenReferensiRuangan::findOrFail($id);

        if (Storage::disk('public')->exists($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen referensi berhasil dihapus.');
    }
}