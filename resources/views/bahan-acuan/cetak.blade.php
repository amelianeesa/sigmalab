<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $namaFile }}</title>
    <style>
        @page { margin: 87.5pt 42.5pt 50pt 42.5pt; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9.5pt; color: #000; margin: 0; }
        .header { position: fixed; top: -65pt; left: 0; right: 0; height: 56pt; border-bottom: 1pt solid #7f7f7f; }
        .header table { width: 100%; border-collapse: collapse; }
        .header td { padding: 0; vertical-align: middle; height: 54pt; }
        .judul { font-size: 14pt; color: #7f7f7f; }
        .logo { text-align: right; width: 90pt; }
        .logo img { width: 75pt; height: 50pt; }
        .footer { position: fixed; bottom: -15pt; left: 0; right: 0; height: 0; border-top: 0.75pt solid #7f7f7f; }
        table.info { width: 100%; border-collapse: collapse; }
        table.info td { padding: 0 0 3.5pt 0; vertical-align: top; }
        table.info td.lbl { width: 135pt; }
        table.info td.dua { width: 8pt; }
        table.info td.kosong { border-bottom: 0.75pt dotted #000; }
        .sub { font-weight: bold; margin: 5pt 0 3.5pt 0; }
        .sub-2 { font-weight: bold; margin: 10pt 0 3.5pt 0; }
        .catatan { font-size: 7.5pt; font-style: italic; color: #404040; margin: 1pt 0 4.5pt 0; }
        table.grid { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.grid th, table.grid td {
            border: 0.5pt solid #000;
            padding: 1pt 3pt;
            font-size: 8.5pt;
            vertical-align: middle;
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        table.grid th { font-weight: normal; text-align: center; }
        table.grid tr { page-break-inside: avoid; }
        table.grid thead { display: table-header-group; }
        table.pem td { height: 26pt; }
        table.use td { height: 17.25pt; }
        table.grid th.no, table.grid td.no {
            padding-left: 1.5pt;
            padding-right: 1.5pt;
            text-align: center;
        }
        .c { text-align: center; }
        .sep-l { border-left: 1.5pt solid #000 !important; }
        .sep-r { border-right: 1.5pt solid #000 !important; }
        .cb { font-family: 'DejaVu Sans', sans-serif; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td class="judul">HISTORICAL PENGGUNAAN BAHAN ACUAN</td>
                <td class="logo">
                    @if($logo)
                        <img src="{{ $logo }}" alt="">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="footer"></div>

    <table class="info">
        @foreach($info as $item)
            <tr>
                <td class="lbl">{{ $item[0] }}</td>
                <td class="dua">:</td>
                <td class="{{ $item[1] === '' ? 'kosong' : '' }}">{{ $item[1] }}</td>
            </tr>
        @endforeach
    </table>

    <div class="sub">Kondisi Penyimpanan</div>

    <table class="info">
        <tr>
            <td class="lbl">Persyaratan Penyimpanan *</td>
            <td class="dua">:</td>
            <td>{!! nl2br(e($persyaratan)) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Lokasi Penyimpanan</td>
            <td class="dua">:</td>
            <td class="{{ $lokasi === '' ? 'kosong' : '' }}">{{ $lokasi }}</td>
        </tr>
    </table>

    <div class="catatan">* Isi sesuai sertifikat CRM atau informasi produsen. Bila tidak dinyatakan, tulis “Tidak dinyatakan”.</div>

    <table class="grid pem">
        <thead>
            <tr>
                <th class="no" style="width: 5%;">No.</th>
                <th style="width: 12.5%;">Tanggal Pemeriksaan</th>
                <th style="width: 18%;">Kondisi Aktual</th>
                <th style="width: 14.5%;">Status Kesesuaian</th>
                <th style="width: 24%;">Tindak Lanjut (bila Tidak Sesuai)</th>
                <th style="width: 26%;">Petugas (Nama/Paraf)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemeriksaan as $r)
                <tr>
                    <td class="no" style="width: 5%;">{{ $r['no'] }}</td>
                    <td class="c" style="width: 12.5%;">{{ $r['tanggal'] }}</td>
                    <td style="width: 18%;">{!! nl2br(e($r['kondisi'])) !!}</td>
                    @if($r['status'] === 'sesuai')
                        <td class="c" style="width: 14.5%;">Sesuai</td>
                    @elseif($r['status'] === 'tidak_sesuai')
                        <td class="c" style="width: 14.5%;">Tidak Sesuai</td>
                    @else
                        <td style="width: 14.5%;"></td>
                    @endif
                    <td style="width: 24%;">{!! nl2br(e($r['tindak'])) !!}</td>
                    <td style="width: 26%;">{{ $r['petugas'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="sub-2">Historical Penggunaan</div>

    <table class="grid use">
        <thead>
            <tr>
                <th class="no" style="width: 4.5%;">No.</th>
                <th style="width: 12.5%;">Tanggal</th>
                <th style="width: 18.5%;">Jumlah Bahan Acuan yang Digunakan</th>
                <th class="sep-r" style="width: 14.5%;">Sisa Bahan Acuan</th>
                <th class="no sep-l" style="width: 4.5%;">No.</th>
                <th style="width: 12.5%;">Tanggal</th>
                <th style="width: 18.5%;">Jumlah Bahan Acuan yang Digunakan</th>
                <th style="width: 14.5%;">Sisa Bahan Acuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penggunaan as $baris)
                <tr>
                    <td class="no" style="width: 4.5%;">{{ $baris['kiri']['no'] }}</td>
                    <td class="c" style="width: 12.5%;">{{ $baris['kiri']['tanggal'] }}</td>
                    <td class="c" style="width: 18.5%;">{{ $baris['kiri']['jumlah'] }}</td>
                    <td class="c sep-r" style="width: 14.5%;">{{ $baris['kiri']['sisa'] }}</td>
                    <td class="no sep-l" style="width: 4.5%;">{{ $baris['kanan']['no'] }}</td>
                    <td class="c" style="width: 12.5%;">{{ $baris['kanan']['tanggal'] }}</td>
                    <td class="c" style="width: 18.5%;">{{ $baris['kanan']['jumlah'] }}</td>
                    <td class="c" style="width: 14.5%;">{{ $baris['kanan']['sisa'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>