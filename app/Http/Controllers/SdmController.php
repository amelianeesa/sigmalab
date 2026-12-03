<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personil;
use App\Models\TemplateDokumen;
use App\Models\KompetensiPersonil;
use App\Models\KategoriPersonil;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\AkunLoginMail;

class SdmController extends Controller
{
    private function pastikanBisaKelola(): void
    {
        abort_unless(
            Auth::user()->bisaKelolaSdm(),
            403,
            'Anda hanya memiliki akses lihat untuk data personil.'
        );
    }

    private function bisaKelolaKompetensi(Personil $personil): bool
    {
        $user = Auth::user();

        return $user->bisaKelolaSdm()
            || ($user->personil_id !== null && (int) $user->personil_id === (int) $personil->personil_id);
    }

    private function pastikanBisaKelolaKompetensi(Personil $personil): void
    {
        abort_unless(
            $this->bisaKelolaKompetensi($personil),
            403,
            'Anda hanya dapat mengelola sertifikasi dan CV milik Anda sendiri.'
        );
    }

    private function queryPersonilTersaring(bool $aktif, ?string $kategori, string $cari)
    {
        return Personil::query()
            ->where('status_aktif', $aktif)
            ->when($kategori, fn($query) => $query->where('kategori_personil', $kategori))
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($searchQuery) use ($cari) {
                    $searchQuery->where('nama', 'like', '%' . $cari . '%')
                        ->orWhere('no_induk', 'like', '%' . $cari . '%')
                        ->orWhere('jabatan', 'like', '%' . $cari . '%')
                        ->orWhere('unit_kerja', 'like', '%' . $cari . '%')
                        ->orWhereHas('kompetensi', function ($kompetensiQuery) use ($cari) {
                            $kompetensiQuery->where('jenis_sertifikasi', 'like', '%' . $cari . '%')
                                ->orWhere('no_sertifikasi', 'like', '%' . $cari . '%');
                        });
                });
            });
    }

    public function index()
    {
        $showInactive = request('status') === 'nonaktif';
        $kategori = request('kategori');
        $cari = trim((string) request('cari'));

        $personil = $this->queryPersonilTersaring(!$showInactive, $kategori, $cari)
            ->with([
                'kompetensi' => fn($query) => $query->orderByDesc('tanggal_terbit'),
                'user',
            ])
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $jumlahPersonilAktif = Personil::where('status_aktif', true)->count();
        $jumlahPersonilNonaktif = Personil::where('status_aktif', false)->count();

        $jumlahSertifikasiSegeraHabis = Personil::where('status_aktif', true)
            ->whereHas('kompetensi', function ($query) {
                $query->whereNotNull('tanggal_berakhir')
                    ->where('tanggal_berakhir', '<=', Carbon::now()->addMonths(6));
            })->count();

        $personil->getCollection()->each(function (Personil $item) {
            $sertifikasi = $item->kompetensi->first();
            $item->sertifikasiTerakhir = $sertifikasi;
            $item->statusSertifikasi = $sertifikasi
                ? $this->resolveStatusSertifikasi($sertifikasi->tanggal_berakhir)
                : ['label' => 'Belum bersertifikat', 'class' => 'bg-light text-dark border', 'icon' => 'dash-circle'];
        });

        $selectedPersonil = $personil->getCollection()->firstWhere('personil_id', request('personil_id'));
        $kategoriOptions = KategoriPersonil::options();
        $roles = Auth::user()->bisaBuatAkun() ? Role::all() : collect();

        $templateCv = null;
        $riwayatTemplateCv = collect();
        if (Auth::user()->bisaKelolaSdm()) {
            $templateCv = TemplateDokumen::aktif('cv');
            $templateCv?->load('pengunggah.personil');
            $riwayatTemplateCv = TemplateDokumen::where('jenis', 'cv')->with('pengunggah.personil')->latest('id')->limit(5)->get();
        }

        return view('sdm.index', compact(
            'templateCv',
            'riwayatTemplateCv',
            'personil',
            'selectedPersonil',
            'showInactive',
            'jumlahPersonilAktif',
            'jumlahPersonilNonaktif',
            'jumlahSertifikasiSegeraHabis',
            'kategori',
            'cari',
            'kategoriOptions',
            'roles'
        ));
    }

    private function resolveStatusSertifikasi($tanggalBerakhir): array
    {
        $tanggalBerakhir = $tanggalBerakhir ? Carbon::parse($tanggalBerakhir) : null;

        if (!$tanggalBerakhir) {
            return ['label' => 'Aktif', 'class' => 'bg-success text-white', 'icon' => 'check-circle'];
        }

        if ($tanggalBerakhir->isPast()) {
            return ['label' => 'Kedaluwarsa', 'class' => 'bg-danger text-white', 'icon' => 'x-circle'];
        }

        if ($tanggalBerakhir->lessThanOrEqualTo(today()->addMonths(6))) {
            return ['label' => 'Segera Berakhir', 'class' => 'bg-warning text-dark', 'icon' => 'exclamation-circle'];
        }

        return ['label' => 'Aktif', 'class' => 'bg-success text-white', 'icon' => 'check-circle'];
    }

    public function create()
    {
        $this->pastikanBisaKelola();

        $kategoriOptions = KategoriPersonil::options();

        return view('sdm.create', compact('kategoriOptions'));
    }

    public function store(Request $request)
    {
        $this->pastikanBisaKelola();

        $request->validate([
            'no_induk' => 'required|unique:personil,no_induk',
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'kategori_personil' => 'nullable|exists:kategori_personil,kode',
            'unit_kerja' => 'required|string|max:100',
            'file_cv' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'nama_sertifikasi' => 'nullable|string|max:100',
            'no_sertifikasi' => 'nullable|string|max:100',
            'tanggal_terbit' => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_terbit',
        ]);

        $cvName = null;
        if ($request->hasFile('file_cv')) {
            $cvName = $request->file('file_cv')->hashName();
            Storage::disk('local')->putFileAs('public/uploads/cv', $request->file('file_cv'), $cvName);
        }

        DB::transaction(function () use ($request, $cvName) {
            $personil = Personil::create([
                'no_induk' => $request->no_induk,
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'kategori_personil' => $request->kategori_personil,
                'unit_kerja' => $request->unit_kerja,
                'file_cv' => $cvName,
                'status_aktif' => true,
            ]);

            if ($request->filled('nama_sertifikasi')) {
                $tanggalTerbit = Carbon::parse($request->input('tanggal_terbit') ?: today()->toDateString());

                KompetensiPersonil::create([
                    'personil_id' => $personil->personil_id,
                    'jenis_sertifikasi' => $request->nama_sertifikasi,
                    'no_sertifikasi' => $request->no_sertifikasi,
                    'tanggal_terbit' => $tanggalTerbit->toDateString(),
                    'tanggal_berakhir' => $request->tanggal_berakhir,
                ]);
            }
        });

        return redirect()->route('sdm.index')->with('success', 'Data personil berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->pastikanBisaKelola();

        $personil = Personil::with(['kompetensi' => fn($query) => $query->orderByDesc('tanggal_terbit')])->findOrFail($id);
        $sertifikasi = $personil->kompetensi->first();
        $kategoriOptions = KategoriPersonil::options();

        return view('sdm.edit', compact('personil', 'sertifikasi', 'kategoriOptions'));
    }

    public function update(Request $request, $id)
    {
        $this->pastikanBisaKelola();

        $personil = Personil::findOrFail($id);

        $request->validate([
            'no_induk' => 'required|unique:personil,no_induk,' . $id . ',personil_id',
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'kategori_personil' => 'nullable|exists:kategori_personil,kode',
            'unit_kerja' => 'required|string|max:100',
            'file_cv' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'nama_sertifikasi' => 'nullable|string|max:100',
            'no_sertifikasi' => 'nullable|string|max:100',
            'tanggal_terbit' => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_terbit',
        ]);

        if ($request->hasFile('file_cv')) {
            if ($personil->file_cv && Storage::disk('local')->exists('public/uploads/cv/' . $personil->file_cv)) {
                Storage::disk('local')->delete('public/uploads/cv/' . $personil->file_cv);
            }
            $cvName = $request->file('file_cv')->hashName();
            Storage::disk('local')->putFileAs('public/uploads/cv', $request->file('file_cv'), $cvName);
            $personil->file_cv = $cvName;
        }

        DB::transaction(function () use ($personil, $request) {
            $personil->update([
                'no_induk' => $request->no_induk,
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'kategori_personil' => $request->kategori_personil,
                'unit_kerja' => $request->unit_kerja,
            ]);

            if ($request->filled('nama_sertifikasi')) {
                $dataSertifikasi = [
                    'jenis_sertifikasi' => $request->nama_sertifikasi,
                    'no_sertifikasi' => $request->no_sertifikasi,
                    'tanggal_terbit' => $request->tanggal_terbit,
                    'tanggal_berakhir' => $request->tanggal_berakhir,
                ];

                $sertifikasi = $personil->kompetensi()->orderByDesc('tanggal_terbit')->first();

                if ($sertifikasi) {
                    if ((string) $sertifikasi->tanggal_berakhir !== (string) $request->tanggal_berakhir) {
                        $dataSertifikasi['reminder_terakhir_dikirim'] = null;
                    }
                    $sertifikasi->update($dataSertifikasi);
                } else {
                    $personil->kompetensi()->create($dataSertifikasi);
                }
            }
        });

        return redirect()->route('sdm.index')->with('success', 'Data personil berhasil diperbarui.');
    }

    public function storeKategori(Request $request)
    {
        $this->pastikanBisaKelola();

        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_personil,nama_kategori',
            'redirect_to' => 'nullable|string',
        ]);

        $kode = Str::slug($data['nama_kategori'], '_');

        $kategori = KategoriPersonil::create([
            'kode' => $kode,
            'nama_kategori' => $data['nama_kategori'],
        ]);

        $redirectTo = $request->input('redirect_to') ?: route('sdm.index');

        return redirect($redirectTo)
            ->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil ditambahkan.')
            ->with('kategori_baru', $kategori->kode);
    }

    public function destroyKategori(Request $request, $kode)
    {
        $this->pastikanBisaKelola();

        $kategori = KategoriPersonil::where('kode', $kode)->firstOrFail();

        $dipakai = Personil::where('kategori_personil', $kode)->exists();

        if ($dipakai) {
            return redirect()->back()->with('error', 'Kategori "' . $kategori->nama_kategori . '" masih dipakai oleh personil, tidak bisa dihapus. Ubah dulu kategori personil yang memakainya.');
        }

        $namaKategori = $kategori->nama_kategori;
        $kategori->forceDelete();
        $redirectTo = $request->input('redirect_to') ?: route('sdm.index');

        return redirect($redirectTo)->with('success', 'Kategori "' . $namaKategori . '" berhasil dihapus.');
    }

    public function destroy($id)
    {
        $this->pastikanBisaKelola();

        $personil = Personil::findOrFail($id);

        DB::transaction(function () use ($personil) {
            $personil->update(['status_aktif' => false]);
            User::where('personil_id', $personil->personil_id)->update(['status_aktif' => false]);
        });

        return redirect()->route('sdm.index')->with('success', 'Data personil dinonaktifkan (Soft Delete).');
    }

    public function destroyBulk(Request $request)
    {
        $this->pastikanBisaKelola();

        $data = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ], [
            'ids.required' => 'Pilih minimal satu personil terlebih dahulu.',
            'ids.min' => 'Pilih minimal satu personil terlebih dahulu.',
        ]);

        $permanen = $request->input('status') === 'nonaktif';

        $daftar = Personil::with('kompetensi')
            ->where('status_aktif', $permanen ? false : true)
            ->whereIn('personil_id', $data['ids'])
            ->get();

        return $this->prosesMassal($daftar, $permanen);
    }

    public function destroyAll(Request $request)
    {
        $this->pastikanBisaKelola();

        $permanen = $request->input('status') === 'nonaktif';
        $kategori = $request->input('kategori') ?: null;
        $cari = trim((string) $request->input('cari'));

        $daftar = $this->queryPersonilTersaring($permanen ? false : true, $kategori, $cari)
            ->with('kompetensi')
            ->get();

        return $this->prosesMassal($daftar, $permanen, $kategori, $cari);
    }

    private function prosesMassal(Collection $daftar, bool $permanen, ?string $kategori = null, string $cari = '')
    {
        $parameter = array_filter([
            'status' => $permanen ? 'nonaktif' : null,
            'kategori' => $kategori,
            'cari' => $cari !== '' ? $cari : null,
        ]);

        if ($daftar->isEmpty()) {
            return redirect()->route('sdm.index', $parameter)
                ->with('error', 'Tidak ada personil yang dapat diproses.');
        }

        if ($permanen) {
            $jumlah = $this->hapusPermanen($daftar);

            return redirect()->route('sdm.index', $parameter)
                ->with('success', $jumlah . ' personil beserta CV dan sertifikasinya telah dihapus permanen.');
        }

        $idList = $daftar->pluck('personil_id')->all();

        DB::transaction(function () use ($idList) {
            Personil::whereIn('personil_id', $idList)->update(['status_aktif' => false]);
            User::whereIn('personil_id', $idList)->update(['status_aktif' => false]);
        });

        return redirect()->route('sdm.index', $parameter)
            ->with('success', count($idList) . ' personil berhasil dinonaktifkan beserta akun login-nya.');
    }

    private function hapusPermanen(Collection $daftar): int
    {
        $fileCv = [];
        $fileSertifikat = [];

        foreach ($daftar as $personil) {
            if ($personil->file_cv) {
                $fileCv[] = $personil->file_cv;
            }
        }

        $fileSertifikat = KompetensiPersonil::withTrashed()
            ->whereIn('personil_id', $daftar->pluck('personil_id'))
            ->whereNotNull('file_sertifikat')
            ->pluck('file_sertifikat')
            ->all();

        DB::transaction(function () use ($daftar) {
            foreach ($daftar as $personil) {
                DB::table('kegiatan_personil')->where('personil_id', $personil->personil_id)->delete();
                DB::table('crm_verif_teknis_personil')->where('personil_id', $personil->personil_id)->delete();

                $akunList = User::withTrashed()->where('personil_id', $personil->personil_id)->get();

                foreach ($akunList as $akun) {
                    try {
                        $akun->forceDelete();
                    } catch (QueryException $e) {
                        if ($e->getCode() !== '23000') {
                            throw $e;
                        }

                        User::withTrashed()
                            ->where('users_id', $akun->users_id)
                            ->update(['status_aktif' => false]);

                        User::where('users_id', $akun->users_id)->delete();
                    }
                }

                $personil->kompetensi()->withTrashed()->forceDelete();
                $personil->forceDelete();
            }
        });

        foreach ($fileCv as $nama) {
            if (Storage::disk('local')->exists('public/uploads/cv/' . $nama)) {
                Storage::disk('local')->delete('public/uploads/cv/' . $nama);
            }
        }

        foreach ($fileSertifikat as $nama) {
            if (Storage::disk('local')->exists('public/uploads/sertifikat/' . $nama)) {
                Storage::disk('local')->delete('public/uploads/sertifikat/' . $nama);
            }
        }

        return $daftar->count();
    }

    public function activate($id)
    {
        $this->pastikanBisaKelola();

        $personil = Personil::findOrFail($id);

        DB::transaction(function () use ($personil) {
            $personil->update(['status_aktif' => true]);
            User::where('personil_id', $personil->personil_id)->update(['status_aktif' => true]);
        });

        return redirect()->route('sdm.index')->with('success', 'Personil berhasil diaktifkan kembali.');
    }

    public function storeAkun(Request $request, $id)
    {
        abort_unless(Auth::user()->bisaBuatAkun(), 403, 'Anda tidak diizinkan membuat akun pengguna.');

        $personil = Personil::findOrFail($id);

        if ($personil->user) {
            return redirect()->route('sdm.index')
                ->with('error', 'Personil ' . $personil->nama . ' sudah memiliki akun login. Akun tidak dibuat ulang.');
        }

        $data = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'role_id' => 'required|exists:roles,roles_id',
        ]);

        $passwordSementara = Str::password(10, symbols: false);

        try {
            $user = DB::transaction(function () use ($personil, $data, $passwordSementara) {
                $terkunci = Personil::lockForUpdate()->findOrFail($personil->personil_id);

                if (User::where('personil_id', $terkunci->personil_id)->exists()) {
                    return null;
                }

                $user = User::create([
                    'personil_id' => $terkunci->personil_id,
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'password' => Hash::make($passwordSementara),
                    'role_id' => $data['role_id'],
                    'workspace' => User::workspaceUntukRole((int) $data['role_id'], $terkunci->workspace ?? null),
                    'status_aktif' => true,
                ]);

                Mail::to($user->email)->send(new AkunLoginMail(
                    $terkunci->nama,
                    $user->username,
                    $user->email,
                    $passwordSementara
                ));

                return $user;
            });
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('sdm.index')
                ->with('error', 'Akun login untuk ' . $personil->nama . ' gagal dibuat karena email tidak dapat dikirim atau terjadi gangguan. Tidak ada akun yang tersimpan, silakan coba lagi.');
        }

        if (!$user) {
            return redirect()->route('sdm.index')
                ->with('error', 'Personil ' . $personil->nama . ' sudah memiliki akun login. Akun tidak dibuat ulang.');
        }

        return redirect()->route('sdm.index')->with('success', 'Akun login untuk ' . $personil->nama . ' berhasil dibuat. Password sementara telah dikirim ke email pengguna.');
    }

    public function forceDestroy($id)
    {
        $this->pastikanBisaKelola();

        $personil = Personil::with('kompetensi')->where('status_aktif', false)->findOrFail($id);

        $this->hapusPermanen(collect([$personil]));

        return redirect()->route('sdm.index', ['status' => 'nonaktif'])
            ->with('success', 'Data personil beserta CV dan sertifikasinya telah dihapus permanen.');
    }

    public function kompetensiDetail($id)
    {
        $personil = Personil::with(['kompetensi' => fn($query) => $query->orderByDesc('tanggal_terbit')])->findOrFail($id);

        $personil->kompetensi->each(function ($komp) {
            $komp->status = $this->resolveStatusSertifikasi($komp->tanggal_berakhir);
        });

        $bisaKelola = $this->bisaKelolaKompetensi($personil);

        return view('sdm.kompetensi_detail', compact('personil', 'bisaKelola'));
    }

    public function storeKompetensi(Request $request, $id)
    {
        $personil = Personil::findOrFail($id);
        $this->pastikanBisaKelolaKompetensi($personil);
        $data = $request->validate([
            'jenis_sertifikasi' => 'required|string|max:100',
            'no_sertifikasi' => 'nullable|string|max:100',
            'tanggal_terbit' => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_terbit',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            $fileName = $request->file('file_sertifikat')->hashName();
            Storage::disk('local')->putFileAs('public/uploads/sertifikat', $request->file('file_sertifikat'), $fileName);
            $data['file_sertifikat'] = $fileName;
        }

        $personil->kompetensi()->create($data);

        return redirect()->route('sdm.kompetensi.detail', $personil->personil_id)
            ->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    public function updateKompetensi(Request $request, $id, $kompetensiId)
    {
        $personil = Personil::findOrFail($id);
        $this->pastikanBisaKelolaKompetensi($personil);
        $kompetensi = $personil->kompetensi()->findOrFail($kompetensiId);
        $data = $request->validate([
            'jenis_sertifikasi' => 'required|string|max:100',
            'no_sertifikasi' => 'nullable|string|max:100',
            'tanggal_terbit' => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_terbit',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ((string) $kompetensi->tanggal_berakhir !== (string) $request->tanggal_berakhir) {
            $data['reminder_terakhir_dikirim'] = null;
        }

        if ($request->hasFile('file_sertifikat')) {
            if ($kompetensi->file_sertifikat && Storage::disk('local')->exists('public/uploads/sertifikat/' . $kompetensi->file_sertifikat)) {
                Storage::disk('local')->delete('public/uploads/sertifikat/' . $kompetensi->file_sertifikat);
            }

            $fileName = $request->file('file_sertifikat')->hashName();
            Storage::disk('local')->putFileAs('public/uploads/sertifikat', $request->file('file_sertifikat'), $fileName);
            $data['file_sertifikat'] = $fileName;
        }

        $kompetensi->update($data);

        return redirect()->route('sdm.kompetensi.detail', $personil->personil_id)
            ->with('success', 'Sertifikat berhasil diperbarui.');
    }

    public function destroyKompetensi($id, $kompetensiId)
    {
        $personil = Personil::findOrFail($id);
        $this->pastikanBisaKelolaKompetensi($personil);
        $personil->kompetensi()->findOrFail($kompetensiId)->delete();

        return redirect()->route('sdm.kompetensi.detail', $personil->personil_id)
            ->with('success', 'Sertifikat berhasil dihapus.');
    }

    public function showKompetensiFile($id, $kompetensiId)
    {
        $personil = Personil::findOrFail($id);
        $kompetensi = $personil->kompetensi()->findOrFail($kompetensiId);
        $path = 'public/uploads/sertifikat/' . $kompetensi->file_sertifikat;

        abort_unless($kompetensi->file_sertifikat && Storage::disk('local')->exists($path), 404, 'File sertifikat tidak ditemukan.');

        $fullPath = Storage::disk('local')->path($path);

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . $kompetensi->file_sertifikat . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function uploadKompetensiFile(Request $request, $id, $kompetensiId)
    {
        $personil = Personil::findOrFail($id);
        $this->pastikanBisaKelolaKompetensi($personil);
        $kompetensi = $personil->kompetensi()->findOrFail($kompetensiId);

        $request->validate([
            'file_sertifikat' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            if ($kompetensi->file_sertifikat && Storage::disk('local')->exists('public/uploads/sertifikat/' . $kompetensi->file_sertifikat)) {
                Storage::disk('local')->delete('public/uploads/sertifikat/' . $kompetensi->file_sertifikat);
            }

            $fileName = $request->file('file_sertifikat')->hashName();
            Storage::disk('local')->putFileAs('public/uploads/sertifikat', $request->file('file_sertifikat'), $fileName);
            $kompetensi->update(['file_sertifikat' => $fileName]);
        }

        return redirect()->route('sdm.kompetensi.detail', $personil->personil_id)
            ->with('success', 'Dokumen sertifikasi berhasil diunggah.');
    }

    /** Unduh template CV yang aktif; kalau belum pernah diganti, pakai file bawaan. */
    public function templateCv()
    {
        $template = TemplateDokumen::aktif('cv');
        if ($template && Storage::disk('local')->exists($template->path)) {
            return Storage::disk('local')->download($template->path, $template->nama_asli);
        }

        $bawaan = public_path('templates/Template_CV_PT SUCOFINDO.docx');
        abort_unless(file_exists($bawaan), 404, 'Template CV belum tersedia.');

        return response()->download($bawaan, 'Template_CV_PT SUCOFINDO.docx');
    }

    public function uploadTemplateCv(Request $request)
    {
        $this->pastikanBisaKelola();

        $request->validate([
            'template_cv' => 'required|file|mimes:docx,doc|max:5120',
        ], [
            'template_cv.required' => 'Pilih file template CV terlebih dahulu.',
            'template_cv.mimes' => 'Template CV harus berformat .docx atau .doc.',
            'template_cv.max' => 'Ukuran template CV maksimal 5 MB.',
        ]);

        $file = $request->file('template_cv');
        $namaAsli = Str::limit(basename($file->getClientOriginalName()), 200, '');
        $path = 'templates/cv/' . Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
        Storage::disk('local')->putFileAs('templates/cv', $file, basename($path));

        DB::transaction(function () use ($file, $namaAsli, $path) {
            TemplateDokumen::where('jenis', 'cv')->update(['aktif' => false]);
            $template = TemplateDokumen::create([
                'jenis' => 'cv',
                'nama_asli' => $namaAsli,
                'path' => $path,
                'ukuran' => (int) $file->getSize(),
                'aktif' => true,
                'diunggah_oleh' => Auth::id(),
            ]);

            activity()->performedOn($template)->causedBy(Auth::user())
                ->log("Mengganti template CV menjadi {$namaAsli}");
        });

        return back()->with('success', 'Template CV berhasil diganti.');
    }

    /** Pakai kembali versi template lama dari riwayat. */
    public function aktifkanTemplateCv($templateId)
    {
        $this->pastikanBisaKelola();

        $template = TemplateDokumen::where('jenis', 'cv')->findOrFail($templateId);
        abort_unless(Storage::disk('local')->exists($template->path), 404, 'File template tersebut sudah tidak ada di server.');

        DB::transaction(function () use ($template) {
            TemplateDokumen::where('jenis', 'cv')->update(['aktif' => false]);
            $template->update(['aktif' => true]);

            activity()->performedOn($template)->causedBy(Auth::user())
                ->log("Memakai kembali template CV {$template->nama_asli}");
        });

        return back()->with('success', 'Template CV diganti ke versi yang dipilih.');
    }

    /** Hapus versi template lama dari riwayat. Versi yang sedang aktif tidak bisa dihapus. */
    public function hapusTemplateCv($templateId)
    {
        $this->pastikanBisaKelola();

        $template = TemplateDokumen::where('jenis', 'cv')->findOrFail($templateId);
        abort_if($template->aktif, 422, 'Template yang sedang aktif tidak dapat dihapus. Ganti ke versi lain terlebih dahulu.');

        $nama = $template->nama_asli;
        $path = $template->path;

        DB::transaction(function () use ($template, $nama) {
            activity()->performedOn($template)->causedBy(Auth::user())
                ->log("Menghapus template CV {$nama} dari riwayat");
            $template->delete();
        });

        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }

        return back()->with('success', "Template {$nama} dihapus dari riwayat.");
    }

    public function uploadCv(Request $request, $id)
    {
        $personil = Personil::findOrFail($id);
        $this->pastikanBisaKelolaKompetensi($personil);

        $request->validate([
            'file_cv' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($personil->file_cv && Storage::disk('local')->exists('public/uploads/cv/' . $personil->file_cv)) {
            Storage::disk('local')->delete('public/uploads/cv/' . $personil->file_cv);
        }

        $cvName = $request->file('file_cv')->hashName();
        Storage::disk('local')->putFileAs('public/uploads/cv', $request->file('file_cv'), $cvName);
        $personil->update(['file_cv' => $cvName]);

        return redirect()->route('sdm.kompetensi.detail', $personil->personil_id)
            ->with('success', 'CV berhasil diperbarui.');
    }

    public function showCv($id)
    {
        $personil = Personil::findOrFail($id);
        $path = 'public/uploads/cv/' . $personil->file_cv;

        abort_unless($personil->file_cv && Storage::disk('local')->exists($path), 404, 'File CV tidak ditemukan.');

        $fullPath = Storage::disk('local')->path($path);

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . $personil->file_cv . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function competencyMatrix()
    {
        $kategori = request('kategori');
        $jenisSertifikasi = request('sertifikasi');
        $kategoriOptions = KategoriPersonil::options();
        $jenisSertifikasiOptions = $this->jenisSertifikasiOptions($kategori);
        $matrix = $jenisSertifikasi
            ? $this->buildCompetencyMatrix($kategori, $jenisSertifikasi)
            : collect();

        return view('sdm.competency_matrix', compact(
            'matrix',
            'kategoriOptions',
            'kategori',
            'jenisSertifikasi',
            'jenisSertifikasiOptions'
        ));
    }

    public function competencyMatrixPdf()
    {
        $kategori = request('kategori');
        $jenisSertifikasi = request('sertifikasi');
        abort_unless($jenisSertifikasi, 404);

        $matrix = $this->buildCompetencyMatrix($kategori, $jenisSertifikasi);
        $kategoriOptions = KategoriPersonil::options();
        $tanggalCetak = now()->translatedFormat('d F Y, H:i');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('sdm.competency_matrix_pdf', compact(
            'matrix',
            'kategori',
            'jenisSertifikasi',
            'kategoriOptions',
            'tanggalCetak'
        ))->setPaper('a4');

        $namaFile = 'Competency Matrix - ' . now()->format('d-m-Y') . '.pdf';

        return $pdf->download($namaFile);
    }

    private function jenisSertifikasiOptions(?string $kategori)
    {
        return KompetensiPersonil::query()
            ->whereHas('personil', function ($query) use ($kategori) {
                $query->where('status_aktif', true)
                    ->when($kategori, fn($personilQuery) => $personilQuery->where('kategori_personil', $kategori));
            })
            ->whereNotNull('jenis_sertifikasi')
            ->where('jenis_sertifikasi', '!=', '')
            ->distinct()
            ->orderBy('jenis_sertifikasi')
            ->pluck('jenis_sertifikasi');
    }

    private function buildCompetencyMatrix(?string $kategori, string $jenisSertifikasi)
    {
        $personil = Personil::with([
            'kompetensi' => function ($query) use ($jenisSertifikasi) {
                $query->where('jenis_sertifikasi', $jenisSertifikasi)
                    ->orderByDesc('tanggal_terbit');
            }
        ])
            ->where('status_aktif', false === false ? true : true)
            ->when($kategori, fn($query) => $query->where('kategori_personil', $kategori))
            ->orderBy('nama')
            ->get();

        return $personil->map(function (Personil $p) {
            $kompetensi = $p->kompetensi->first();

            return [
                'personil' => $p,
                'kompetensi' => $kompetensi,
                'status' => $kompetensi ? $this->resolveStatusSertifikasi($kompetensi->tanggal_berakhir) : null,
            ];
        });
    }
}