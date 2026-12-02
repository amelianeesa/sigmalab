<?php

namespace App\Http\Controllers;

use App\Models\BahanAcuan;
use App\Models\BahanAcuanPemeriksaan;
use App\Models\BahanAcuanPenggunaan;
use App\Models\Barang;
use App\Services\StokBarangService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HistoricalBahanAcuanController extends Controller
{
    private const ROLE_PENGELOLA = ['Admin Aplikasi', 'Koordinator Laboratorium', 'Analis Lab'];

    private const KODE_FORM = 'FOR/COAL-OPS/050';
    private const REVISI = '03';
    private const TGL_BERLAKU = '10/11/2026';

    private const MIN_BARIS_PEMERIKSAAN = 5;
    private const MIN_BARIS_PENGGUNAAN = 15;
    private const MAKS_BARIS = 200;

    private const LEBAR_PEMERIKSAAN = [500, 1300, 2100, 1650, 2856, 1800];
    private const LEBAR_PENGGUNAAN = [450, 1250, 1900, 1503, 450, 1250, 1900, 1503];

    public function __construct(private StokBarangService $stokService)
    {
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $items = BahanAcuan::with('barang')
            ->withCount(['pemeriksaan', 'penggunaan'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($w) use ($search) {
                    $w->where('nomor_lot', 'LIKE', "%{$search}%")
                        ->orWhere('lokasi_penyimpanan', 'LIKE', "%{$search}%")
                        ->orWhereHas('barang', fn ($b) => $b->where('nama_barang', 'LIKE', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $bisaKelola = $this->bisaKelola();

        $barangOptions = $bisaKelola
            ? Barang::orderBy('nama_barang')->get()->map(fn ($b) => [
                'id' => $b->barang_id,
                'nama' => $b->nama_barang,
                'kode' => $b->kode_barang,
                'satuan' => $b->satuan,
                'exp' => $b->tgl_exp ? Carbon::parse($b->tgl_exp)->format('d/m/Y') : '-',
                'stok' => $this->stokService->stokSaatIni($b),
            ])
            : collect();

        $hariIni = now('Asia/Jakarta')->toDateString();

        return view('bahan-acuan.index', compact('items', 'search', 'bisaKelola', 'barangOptions', 'hariIni'));
    }

    public function store(Request $request)
    {
        $this->wajibKelola();

        $data = $request->validate([
            'barang_id' => ['required', Rule::exists('barang', 'barang_id')->whereNull('deleted_at')],
            'tgl_pemakaian' => 'nullable|date',
            'persyaratan_penyimpanan' => 'nullable|string|max:2000',
            'lokasi_penyimpanan' => 'nullable|string|max:150',
        ], [
            'barang_id.required' => 'Nama bahan acuan wajib dipilih.',
            'barang_id.exists' => 'Bahan acuan yang dipilih tidak ditemukan di data barang.',
        ]);

        $barang = Barang::findOrFail($data['barang_id']);

        $form = BahanAcuan::create([
            'barang_id' => $barang->barang_id,
            'nomor_lot' => $barang->kode_barang,
            'kuantitas_awal' => $this->stokService->stokSaatIni($barang),
            'tgl_kedaluwarsa' => $barang->tgl_exp,
            'tgl_pemakaian' => $data['tgl_pemakaian'] ?? now('Asia/Jakarta')->toDateString(),
            'persyaratan_penyimpanan' => $this->persyaratan($data['persyaratan_penyimpanan'] ?? null),
            'lokasi_penyimpanan' => $data['lokasi_penyimpanan'] ?? null,
            'dibuat_oleh' => Auth::id(),
        ]);

        return redirect()
            ->route('bahan-acuan.show', $form->bahan_acuan_id)
            ->with('success', 'Form bahan acuan berhasil dibuat.');
    }

    public function show($id)
    {
        $form = BahanAcuan::with('barang')->findOrFail($id);
        $barang = $form->barang;

        $pemeriksaan = $form->pemeriksaan()
            ->orderBy('pemeriksaan_id')
            ->get()
            ->map(fn ($r) => $this->petaPemeriksaan($r))
            ->values();

        $penggunaan = $this->daftarPenggunaan($form);
        $stok = $barang ? $this->stokService->stokSaatIni($barang) : 0;
        $bisaKelola = $this->bisaKelola();
        $namaPetugas = $this->namaPetugas();
        $hariIni = now('Asia/Jakarta')->toDateString();

        return view('bahan-acuan.show', compact(
            'form',
            'barang',
            'pemeriksaan',
            'penggunaan',
            'stok',
            'bisaKelola',
            'namaPetugas',
            'hariIni'
        ));
    }

    public function update(Request $request, $id)
    {
        $this->wajibKelola();

        $form = BahanAcuan::findOrFail($id);

        $data = $request->validate([
            'tgl_pemakaian' => 'nullable|date',
            'persyaratan_penyimpanan' => 'nullable|string|max:2000',
            'lokasi_penyimpanan' => 'nullable|string|max:150',
        ]);

        $form->update([
            'tgl_pemakaian' => $data['tgl_pemakaian'] ?? null,
            'persyaratan_penyimpanan' => $this->persyaratan($data['persyaratan_penyimpanan'] ?? null),
            'lokasi_penyimpanan' => $data['lokasi_penyimpanan'] ?? null,
        ]);

        return redirect()
            ->route('bahan-acuan.show', $form->bahan_acuan_id)
            ->with('success', 'Informasi bahan acuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->wajibKelola();

        $form = BahanAcuan::findOrFail($id);

        if ($form->penggunaan()->exists()) {
            return redirect()
                ->route('bahan-acuan.show', $form->bahan_acuan_id)
                ->with('error', 'Form tidak bisa dihapus karena masih memiliki catatan penggunaan. Hapus catatan penggunaannya dahulu agar stok kembali ke Data Barang.');
        }

        DB::transaction(function () use ($form) {
            $form->pemeriksaan()->delete();
            $form->delete();
        });

        return redirect()->route('bahan-acuan.index')->with('success', 'Form bahan acuan berhasil dihapus.');
    }

    public function storePemeriksaan(Request $request, $id)
    {
        $this->wajibKelola();

        $form = BahanAcuan::findOrFail($id);
        $data = $this->validasiPemeriksaan($request);

        $row = $form->pemeriksaan()->create([
            'tanggal_pemeriksaan' => now('Asia/Jakarta')->toDateString(),
            'kondisi_aktual' => $data['kondisi_aktual'],
            'status_kesesuaian' => $data['status_kesesuaian'],
            'tindak_lanjut' => $data['tindak_lanjut'] ?? null,
            'petugas_id' => Auth::id(),
            'petugas_nama' => $this->namaPetugas(),
        ]);

        return response()->json(['ok' => true, 'row' => $this->petaPemeriksaan($row)]);
    }

    public function updatePemeriksaan(Request $request, $id, $rowId)
    {
        $this->wajibKelola();

        $form = BahanAcuan::findOrFail($id);
        $row = $form->pemeriksaan()->findOrFail($rowId);
        $data = $this->validasiPemeriksaan($request);

        $row->update([
            'kondisi_aktual' => $data['kondisi_aktual'],
            'status_kesesuaian' => $data['status_kesesuaian'],
            'tindak_lanjut' => $data['tindak_lanjut'] ?? null,
        ]);

        return response()->json(['ok' => true, 'row' => $this->petaPemeriksaan($row->fresh())]);
    }

    public function destroyPemeriksaan($id, $rowId)
    {
        $this->wajibKelola();

        $form = BahanAcuan::findOrFail($id);
        $form->pemeriksaan()->findOrFail($rowId)->delete();

        return response()->json(['ok' => true]);
    }

    public function storePenggunaan(Request $request, $id)
    {
        $this->wajibKelola();

        $data = $this->validasiPenggunaan($request);

        $form = DB::transaction(function () use ($id, $data) {
            $form = BahanAcuan::lockForUpdate()->findOrFail($id);
            $barang = Barang::lockForUpdate()->findOrFail($form->barang_id);

            $jumlah = round((float) $data['jumlah_digunakan'], 4);
            $stok = $this->stokService->stokSaatIni($barang);

            $this->pastikanStokCukup($jumlah, $stok, $barang);

            $row = $form->penggunaan()->create([
                'tanggal_pemakaian' => $data['tanggal_pemakaian'],
                'jumlah_digunakan' => $jumlah,
                'sisa_bahan' => round($stok - $jumlah, 4),
                'petugas_id' => Auth::id(),
            ]);

            $this->stokService->keluarkan($barang, $jumlah, $row->penggunaan_id);

            return $form;
        });

        return $this->responsPenggunaan($form);
    }

    public function updatePenggunaan(Request $request, $id, $rowId)
    {
        $this->wajibKelola();

        $data = $this->validasiPenggunaan($request);

        $form = DB::transaction(function () use ($id, $rowId, $data) {
            $form = BahanAcuan::lockForUpdate()->findOrFail($id);
            $row = $form->penggunaan()->lockForUpdate()->findOrFail($rowId);
            $barang = Barang::lockForUpdate()->findOrFail($form->barang_id);

            $lama = (float) $row->jumlah_digunakan;
            $baru = round((float) $data['jumlah_digunakan'], 4);
            $tersedia = round($this->stokService->stokSaatIni($barang) + $lama, 4);

            $this->pastikanStokCukup($baru, $tersedia, $barang);

            $this->stokService->kembalikan($barang, $lama, $row->penggunaan_id);
            $this->stokService->keluarkan($barang, $baru, $row->penggunaan_id);

            $selisih = round($baru - $lama, 4);

            $form->penggunaan()
                ->where('penggunaan_id', '>', $row->penggunaan_id)
                ->increment('sisa_bahan', -$selisih);

            $row->update([
                'tanggal_pemakaian' => $data['tanggal_pemakaian'],
                'jumlah_digunakan' => $baru,
                'sisa_bahan' => round((float) $row->sisa_bahan - $selisih, 4),
            ]);

            return $form;
        });

        return $this->responsPenggunaan($form);
    }

    public function destroyPenggunaan($id, $rowId)
    {
        $this->wajibKelola();

        $form = DB::transaction(function () use ($id, $rowId) {
            $form = BahanAcuan::lockForUpdate()->findOrFail($id);
            $row = $form->penggunaan()->lockForUpdate()->findOrFail($rowId);
            $barang = Barang::lockForUpdate()->findOrFail($form->barang_id);

            $jumlah = (float) $row->jumlah_digunakan;

            $this->stokService->kembalikan($barang, $jumlah, $row->penggunaan_id);

            $form->penggunaan()
                ->where('penggunaan_id', '>', $row->penggunaan_id)
                ->increment('sisa_bahan', $jumlah);

            $row->delete();

            return $form;
        });

        return $this->responsPenggunaan($form);
    }

    public function cetakPdf(Request $request, $id)
    {
        $data = $this->dataCetak($request, $id);
        $data['logo'] = $this->logoBase64();

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('bahan-acuan.cetak', $data)->setPaper('a4', 'portrait');
        $pdf->output();

        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('Helvetica');
        $warna = [0.5, 0.5, 0.5];

        $canvas->page_text(45, 811, self::KODE_FORM, $font, 8, $warna);
        $canvas->page_text(195, 811, 'Rev : ' . self::REVISI, $font, 8, $warna);
        $canvas->page_text(286, 811, 'Tgl Berlaku: ' . self::TGL_BERLAKU, $font, 8, $warna);
        $canvas->page_text(490, 811, 'Hal {PAGE_NUM} dari {PAGE_COUNT} hal', $font, 8, $warna);

        return $pdf->stream($data['namaFile'] . '.pdf');
    }

    public function cetakWord(Request $request, $id)
    {
        $data = $this->dataCetak($request, $id);

        $template = storage_path('app/templates/FOR-COAL-OPS-050_Rev03.docx');
        abort_unless(is_file($template), 500, 'Template Word FOR-COAL-OPS-050_Rev03.docx belum ada di storage/app/templates.');

        $tmp = tempnam(sys_get_temp_dir(), 'ba_');
        copy($template, $tmp);

        $zip = new \ZipArchive();

        if ($zip->open($tmp) !== true) {
            @unlink($tmp);
            abort(500, 'Template Word tidak dapat dibuka.');
        }

        $xml = $zip->getFromName('word/document.xml');
        $awal = $xml === false ? false : strpos($xml, '<w:body>');
        $akhir = $xml === false ? false : strrpos($xml, '<w:sectPr');

        if ($awal === false || $akhir === false) {
            $zip->close();
            @unlink($tmp);
            abort(500, 'Struktur template Word tidak dikenali.');
        }

        $awal += strlen('<w:body>');
        $zip->addFromString('word/document.xml', substr($xml, 0, $awal) . $this->bodyWord($data) . substr($xml, $akhir));
        $zip->close();

        return response()
            ->download($tmp, $data['namaFile'] . '.docx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ])
            ->deleteFileAfterSend(true);
    }

    private function bisaKelola(): bool
    {
        return in_array(Auth::user()->role->nama_role ?? '', self::ROLE_PENGELOLA, true);
    }

    private function wajibKelola(): void
    {
        abort_unless(
            $this->bisaKelola(),
            403,
            'Hanya Admin Aplikasi, Koordinator Laboratorium, dan Analis Lab yang dapat mengubah data ini.'
        );
    }

    private function namaPetugas(): string
    {
        $user = Auth::user();

        return $user->personil->nama ?? $user->username ?? 'Pengguna';
    }

    private function persyaratan(?string $nilai): string
    {
        $nilai = trim((string) $nilai);

        return $nilai === '' ? 'Tidak dinyatakan' : $nilai;
    }

    private function validasiPemeriksaan(Request $request): array
    {
        return $request->validate([
            'kondisi_aktual' => 'required|string|max:1000',
            'status_kesesuaian' => 'required|in:sesuai,tidak_sesuai',
            'tindak_lanjut' => 'nullable|string|max:1000',
        ], [
            'kondisi_aktual.required' => 'Kondisi aktual wajib diisi.',
            'status_kesesuaian.required' => 'Status kesesuaian wajib dipilih.',
            'status_kesesuaian.in' => 'Status kesesuaian tidak valid.',
        ]);
    }

    private function validasiPenggunaan(Request $request): array
    {
        return $request->validate([
            'tanggal_pemakaian' => 'required|date',
            'jumlah_digunakan' => 'required|numeric|gt:0|max:99999999',
        ], [
            'tanggal_pemakaian.required' => 'Tanggal pemakaian wajib diisi.',
            'jumlah_digunakan.required' => 'Jumlah bahan acuan yang digunakan wajib diisi.',
            'jumlah_digunakan.gt' => 'Jumlah yang digunakan harus lebih dari 0.',
            'jumlah_digunakan.numeric' => 'Jumlah yang digunakan harus berupa angka.',
        ]);
    }

    private function pastikanStokCukup(float $jumlah, float $tersedia, Barang $barang): void
    {
        if ($jumlah > $tersedia) {
            throw ValidationException::withMessages([
                'jumlah_digunakan' => 'Jumlah melebihi stok yang tersedia (' . $this->angka($tersedia) . " {$barang->satuan}).",
            ]);
        }
    }

    private function petaPemeriksaan(BahanAcuanPemeriksaan $r): array
    {
        return [
            'id' => $r->pemeriksaan_id,
            'tanggal' => $r->tanggal_pemeriksaan->format('Y-m-d'),
            'kondisi' => $r->kondisi_aktual,
            'status' => $r->status_kesesuaian,
            'tindak_lanjut' => $r->tindak_lanjut,
            'petugas' => $r->petugas_nama,
        ];
    }

    private function petaPenggunaan(BahanAcuanPenggunaan $r): array
    {
        return [
            'id' => $r->penggunaan_id,
            'tanggal' => $r->tanggal_pemakaian->format('Y-m-d'),
            'jumlah' => (float) $r->jumlah_digunakan,
            'sisa' => (float) $r->sisa_bahan,
        ];
    }

    private function daftarPenggunaan(BahanAcuan $form)
    {
        return $form->penggunaan()
            ->orderBy('penggunaan_id')
            ->get()
            ->map(fn ($r) => $this->petaPenggunaan($r))
            ->values();
    }

    private function responsPenggunaan(BahanAcuan $form)
    {
        $barang = Barang::findOrFail($form->barang_id);

        return response()->json([
            'ok' => true,
            'stok' => $this->stokService->stokSaatIni($barang),
            'penggunaan' => $this->daftarPenggunaan($form),
        ]);
    }

    private function angka($nilai): string
    {
        return rtrim(rtrim(number_format((float) $nilai, 4, ',', '.'), '0'), ',');
    }

    private function formatTanggal(?string $ymd): string
    {
        return $ymd ? Carbon::parse($ymd)->format('d/m/Y') : '';
    }

    private function batasBaris($nilai, int $minimum, int $bawaan): int
    {
        if ($nilai === null || ! is_numeric($nilai)) {
            return $bawaan;
        }

        return max($minimum, min((int) $nilai, self::MAKS_BARIS));
    }

    private function logoBase64(): ?string
    {
        $path = public_path('images/Logo_Suco_Nobg.png');

        return is_file($path) ? 'data:image/png;base64,' . base64_encode(file_get_contents($path)) : null;
    }

    private function dataCetak(Request $request, $id): array
    {
        $form = BahanAcuan::with('barang')->findOrFail($id);
        $barang = $form->barang;
        $satuan = $barang->satuan ?? '';

        $pemeriksaan = $form->pemeriksaan()
            ->orderBy('pemeriksaan_id')
            ->get()
            ->map(fn ($r) => $this->petaPemeriksaan($r))
            ->all();

        $penggunaan = $this->daftarPenggunaan($form)->all();

        $jumlahPemeriksaan = max(
            count($pemeriksaan),
            $this->batasBaris($request->query('pem'), 0, self::MIN_BARIS_PEMERIKSAAN)
        );

        $barisPenggunaan = max(
            (int) ceil(count($penggunaan) / 2),
            $this->batasBaris($request->query('use'), 1, self::MIN_BARIS_PENGGUNAAN)
        );

        $barisPemeriksaan = [];

        for ($i = 0; $i < $jumlahPemeriksaan; $i++) {
            $r = $pemeriksaan[$i] ?? null;

            $barisPemeriksaan[] = [
                'no' => $r ? (string) ($i + 1) : '',
                'tanggal' => $r ? $this->formatTanggal($r['tanggal']) : '',
                'kondisi' => (string) ($r['kondisi'] ?? ''),
                'status' => (string) ($r['status'] ?? ''),
                'tindak' => (string) ($r['tindak_lanjut'] ?? ''),
                'petugas' => (string) ($r['petugas'] ?? ''),
            ];
        }

        $grid = [];

        for ($r = 0; $r < $barisPenggunaan; $r++) {
            $grid[] = [
                'kiri' => $this->selPenggunaan($penggunaan[$r] ?? null, $r, $satuan),
                'kanan' => $this->selPenggunaan($penggunaan[$r + $barisPenggunaan] ?? null, $r + $barisPenggunaan, $satuan),
            ];
        }

        $kode = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) $form->nomor_lot), '-');

        return [
            'kodeForm' => self::KODE_FORM,
            'revisi' => self::REVISI,
            'tglBerlaku' => self::TGL_BERLAKU,
            'info' => [
                ['Nama Bahan Acuan', (string) ($barang->nama_barang ?? '')],
                ['Nomor Lot/Batch', (string) $form->nomor_lot],
                ['Kuantitas Bahan Acuan', trim($this->angka($form->kuantitas_awal) . ' ' . $satuan)],
                ['Tanggal Pemakaian', $form->tgl_pemakaian ? $form->tgl_pemakaian->format('d/m/Y') : ''],
                ['Tanggal Kedaluwarsa', $form->tgl_kedaluwarsa ? $form->tgl_kedaluwarsa->format('d/m/Y') : ''],
            ],
            'persyaratan' => trim((string) $form->persyaratan_penyimpanan) !== ''
                ? (string) $form->persyaratan_penyimpanan
                : 'Tidak dinyatakan',
            'lokasi' => (string) $form->lokasi_penyimpanan,
            'pemeriksaan' => $barisPemeriksaan,
            'penggunaan' => $grid,
            'namaFile' => 'Historical-Bahan-Acuan' . ($kode !== '' ? '-' . $kode : ''),
        ];
    }

    private function selPenggunaan(?array $e, int $k, string $satuan): array
    {
        if (! $e) {
            return ['no' => '', 'tanggal' => '', 'jumlah' => '', 'sisa' => ''];
        }

        return [
            'no' => (string) ($k + 1),
            'tanggal' => $this->formatTanggal($e['tanggal']),
            'jumlah' => trim($this->angka($e['jumlah']) . ' ' . $satuan),
            'sisa' => trim($this->angka($e['sisa']) . ' ' . $satuan),
        ];
    }

    private function wTeks(?string $teks): string
    {
        $bersih = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', (string) $teks);

        return htmlspecialchars((string) $bersih, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function wBaris(string $teks): string
    {
        $hasil = [];

        foreach (preg_split('/\r\n|\r|\n/', $teks) as $i => $baris) {
            $hasil[] = ($i > 0 ? '<w:br/>' : '') . '<w:t xml:space="preserve">' . $this->wTeks($baris) . '</w:t>';
        }

        return implode('', $hasil);
    }

    private function wRun(string $teks, bool $simbol = false): string
    {
        $rpr = '';

        if ($simbol) {
            $rpr .= '<w:rFonts w:ascii="Segoe UI Symbol" w:eastAsia="Segoe UI Symbol" w:hAnsi="Segoe UI Symbol" w:cs="Segoe UI Symbol"/>';
        }

        $rpr .= '<w:sz w:val="17"/><w:szCs w:val="17"/>';

        return '<w:r><w:rPr>' . $rpr . '</w:rPr>' . $this->wBaris($teks) . '</w:r>';
    }

    private function wParagraf(string $teks, ?string $jc = null): string
    {
        if ($teks === '') {
            return '<w:p/>';
        }

        $ppr = $jc ? '<w:pPr><w:jc w:val="' . $jc . '"/></w:pPr>' : '';

        return '<w:p>' . $ppr . $this->wRun($teks) . '</w:p>';
    }

    private function wSel(int $lebar, string $isi, int $kiri = 4, int $kanan = 4): string
    {
        $garis = fn (string $sisi, int $ukuran) => '<w:' . $sisi . ' w:val="single" w:sz="' . $ukuran . '" w:space="0" w:color="000000"/>';

        return '<w:tc><w:tcPr><w:tcW w:w="' . $lebar . '" w:type="dxa"/>'
            . '<w:tcBorders>' . $garis('top', 4) . $garis('left', $kiri) . $garis('bottom', 4) . $garis('right', $kanan) . '</w:tcBorders>'
            . '<w:tcMar><w:top w:w="20" w:type="dxa"/><w:left w:w="70" w:type="dxa"/><w:bottom w:w="20" w:type="dxa"/><w:right w:w="70" w:type="dxa"/></w:tcMar>'
            . '<w:vAlign w:val="center"/></w:tcPr>' . $isi . '</w:tc>';
    }

    private function wBarisTabel(int $tinggi, array $sel, bool $header = false): string
    {
        return '<w:tr><w:tblPrEx><w:tblCellMar><w:top w:w="0" w:type="dxa"/><w:bottom w:w="0" w:type="dxa"/></w:tblCellMar></w:tblPrEx>'
            . '<w:trPr><w:cantSplit/><w:trHeight w:val="' . $tinggi . '"/>' . ($header ? '<w:tblHeader/>' : '') . '</w:trPr>'
            . implode('', $sel) . '</w:tr>';
    }

    private function wTabel(array $lebar, array $baris): string
    {
        $pr = '<w:tblPr><w:tblW w:w="10206" w:type="dxa"/><w:tblBorders>'
            . '<w:top w:val="single" w:sz="4" w:space="0" w:color="auto"/><w:left w:val="single" w:sz="4" w:space="0" w:color="auto"/>'
            . '<w:bottom w:val="single" w:sz="4" w:space="0" w:color="auto"/><w:right w:val="single" w:sz="4" w:space="0" w:color="auto"/>'
            . '<w:insideH w:val="single" w:sz="4" w:space="0" w:color="auto"/><w:insideV w:val="single" w:sz="4" w:space="0" w:color="auto"/>'
            . '</w:tblBorders><w:tblLayout w:type="fixed"/><w:tblCellMar><w:left w:w="10" w:type="dxa"/><w:right w:w="10" w:type="dxa"/></w:tblCellMar>'
            . '<w:tblLook w:val="0000" w:firstRow="0" w:lastRow="0" w:firstColumn="0" w:lastColumn="0" w:noHBand="0" w:noVBand="0"/></w:tblPr>';

        $grid = '<w:tblGrid>' . implode('', array_map(fn ($w) => '<w:gridCol w:w="' . $w . '"/>', $lebar)) . '</w:tblGrid>';

        return '<w:tbl>' . $pr . $grid . implode('', $baris) . '</w:tbl>';
    }

    private function wInfo(string $label, string $nilai, int $jarak): string
    {
        $ppr = '<w:pPr><w:tabs><w:tab w:val="left" w:pos="2700"/><w:tab w:val="right" w:leader="dot" w:pos="10206"/></w:tabs>'
            . '<w:spacing w:after="' . $jarak . '"/><w:ind w:left="2700" w:hanging="2700"/></w:pPr>';

        $isi = '<w:r><w:t xml:space="preserve">' . $this->wTeks($label) . '</w:t></w:r><w:r><w:tab/><w:t xml:space="preserve">: </w:t></w:r>';
        $isi .= $nilai === '' ? '<w:r><w:tab/></w:r>' : '<w:r>' . $this->wBaris($nilai) . '</w:r>';

        return '<w:p>' . $ppr . $isi . '</w:p>';
    }

    private function wJudul(string $teks, int $sebelum): string
    {
        return '<w:p><w:pPr><w:keepNext/><w:spacing w:before="' . $sebelum . '" w:after="70"/></w:pPr>'
            . '<w:r><w:rPr><w:b/><w:bCs/></w:rPr><w:t>' . $this->wTeks($teks) . '</w:t></w:r></w:p>';
    }

    private function bodyWord(array $d): string
    {
        $o = '';

        foreach ($d['info'] as [$label, $nilai]) {
            $o .= $this->wInfo($label, $nilai, 70);
        }

        $o .= $this->wJudul('Kondisi Penyimpanan', 100);
        $o .= $this->wInfo('Persyaratan Penyimpanan *', $d['persyaratan'], 70);
        $o .= $this->wInfo('Lokasi Penyimpanan', $d['lokasi'], 30);
        $o .= '<w:p><w:pPr><w:spacing w:after="90"/></w:pPr><w:r><w:rPr><w:i/><w:iCs/><w:color w:val="404040"/><w:sz w:val="15"/><w:szCs w:val="15"/></w:rPr>'
            . '<w:t xml:space="preserve">* Isi sesuai sertifikat CRM atau informasi produsen. Bila tidak dinyatakan, tulis “Tidak dinyatakan”.</w:t></w:r></w:p>';

        $w = self::LEBAR_PEMERIKSAAN;
        $judulKolom = ['No.', 'Tanggal Pemeriksaan', 'Kondisi Aktual', 'Status Kesesuaian', 'Tindak Lanjut (bila Tidak Sesuai)', 'Petugas (Nama/Paraf)'];

        $baris = [];
        $sel = [];

        foreach ($judulKolom as $i => $teks) {
            $sel[] = $this->wSel($w[$i], $this->wParagraf($teks, 'center'));
        }

        $baris[] = $this->wBarisTabel(520, $sel, true);

        foreach ($d['pemeriksaan'] as $r) {
            if ($r['status'] === 'sesuai') {
                $status = $this->wParagraf('Sesuai', 'center');
            } elseif ($r['status'] === 'tidak_sesuai') {
                $status = $this->wParagraf('Tidak Sesuai', 'center');
            } else {
                $status = '<w:p/>';
            }

            $baris[] = $this->wBarisTabel(520, [
                $this->wSel($w[0], $this->wParagraf($r['no'], 'center')),
                $this->wSel($w[1], $this->wParagraf($r['tanggal'], 'center')),
                $this->wSel($w[2], $this->wParagraf($r['kondisi'])),
                $this->wSel($w[3], $status),
                $this->wSel($w[4], $this->wParagraf($r['tindak'])),
                $this->wSel($w[5], $this->wParagraf($r['petugas'])),
            ]);
        }

        $o .= $this->wTabel($w, $baris);
        $o .= $this->wJudul('Historical Penggunaan', 200);

        $w2 = self::LEBAR_PENGGUNAAN;
        $judul2 = ['No.', 'Tanggal', 'Jumlah Bahan Acuan yang Digunakan', 'Sisa Bahan Acuan'];
        $tebalKiri = fn (int $i) => $i === 4 ? 12 : 4;
        $tebalKanan = fn (int $i) => $i === 3 ? 12 : 4;

        $baris = [];
        $sel = [];

        for ($i = 0; $i < 8; $i++) {
            $sel[] = $this->wSel($w2[$i], $this->wParagraf($judul2[$i % 4], 'center'), $tebalKiri($i), $tebalKanan($i));
        }

        $baris[] = $this->wBarisTabel(520, $sel, true);

        foreach ($d['penggunaan'] as $b) {
            $sel = [];

            foreach (['kiri', 'kanan'] as $s => $sisi) {
                $c = $b[$sisi];
                $nilai = [$c['no'], $c['tanggal'], $c['jumlah'], $c['sisa']];

                foreach ($nilai as $j => $teks) {
                    $i = $s * 4 + $j;
                    $sel[] = $this->wSel($w2[$i], $this->wParagraf($teks, 'center'), $tebalKiri($i), $tebalKanan($i));
                }
            }

            $baris[] = $this->wBarisTabel(345, $sel);
        }

        $o .= $this->wTabel($w2, $baris);
        $o .= '<w:p/>';

        return $o;
    }
}