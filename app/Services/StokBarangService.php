<?php

namespace App\Services;

use App\Models\Barang;
use Illuminate\Support\Facades\DB;

class StokBarangService
{
    public function stokSaatIni(Barang $barang): float
    {
        return round(
            (float) $barang->saldo_awal + (float) $barang->penerimaan - (float) $barang->pengeluaran,
            4
        );
    }

    public function keluarkan(Barang $barang, float $jumlah, int $penggunaanId): void
    {
        $barang->pengeluaran = round((float) $barang->pengeluaran + $jumlah, 4);
        $barang->saldo_akhir = $this->stokSaatIni($barang);

        $sisa = $jumlah;

        $batches = DB::table('transaksi_barang')
            ->where('barang_id', $barang->barang_id)
            ->whereNull('deleted_at')
            ->select('tgl_exp', DB::raw('SUM(jumlah_penerimaan) - SUM(jumlah_pengeluaran) as sisa_stok'))
            ->groupBy('tgl_exp')
            ->having('sisa_stok', '>', 0)
            ->orderByRaw('tgl_exp IS NULL')
            ->orderBy('tgl_exp')
            ->get();

        foreach ($batches as $batch) {
            if ($sisa <= 0) {
                break;
            }

            $ambil = min($sisa, (float) $batch->sisa_stok);
            $sisa = round($sisa - $ambil, 4);

            DB::table('transaksi_barang')->insert([
                'barang_id' => $barang->barang_id,
                'penggunaan_acuan_id' => $penggunaanId,
                'jumlah_penerimaan' => 0,
                'jumlah_pengeluaran' => $ambil,
                'harga' => $barang->harga_rata ?? 0,
                'tgl_exp' => $batch->tgl_exp,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->sinkronTglExp($barang);
        $barang->save();
    }

    public function kembalikan(Barang $barang, float $jumlah, int $penggunaanId): void
    {
        DB::table('transaksi_barang')
            ->where('penggunaan_acuan_id', $penggunaanId)
            ->delete();

        $barang->pengeluaran = max(0, round((float) $barang->pengeluaran - $jumlah, 4));
        $barang->saldo_akhir = $this->stokSaatIni($barang);

        $this->sinkronTglExp($barang);
        $barang->save();
    }

    private function sinkronTglExp(Barang $barang): void
    {
        $punyaBatch = DB::table('transaksi_barang')
            ->where('barang_id', $barang->barang_id)
            ->whereNull('deleted_at')
            ->exists();

        if (!$punyaBatch) {
            return;
        }

        $terdekat = DB::table('transaksi_barang')
            ->where('barang_id', $barang->barang_id)
            ->whereNull('deleted_at')
            ->whereNotNull('tgl_exp')
            ->select('tgl_exp', DB::raw('SUM(jumlah_penerimaan) - SUM(jumlah_pengeluaran) as sisa_stok'))
            ->groupBy('tgl_exp')
            ->having('sisa_stok', '>', 0)
            ->orderBy('tgl_exp')
            ->first();

        $barang->tgl_exp = $terdekat ? $terdekat->tgl_exp : null;
    }
}