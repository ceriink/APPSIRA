<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Surat Pengantar - {{ $letter->letter_type }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; line-height: 1.6; color: #000; margin: 0; padding: 20px; }
        .sheet { max-width: 800px; margin: 0 auto; background: white; padding: 40px; border: 1px solid #ccc; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 25px; }
        .header h2, .header h3, .header p { margin: 2px 0; }
        .content { margin-top: 20px; }
        .content table { width: 100%; margin-top: 15px; border-collapse: collapse; }
        .content td { padding: 5px 0; vertical-align: top; }
        .sign-area { margin-top: 50px; float: right; text-align: center; width: 250px; }
        .sign-space { height: 70px; }
        @media print {
            body { padding: 0; }
            .sheet { border: none; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #6b21a8; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <h3>PEMERINTAH {{ strtoupper($profile?->village_name ?? 'DESA') }}</h3>
            <h3>{{ strtoupper(collect([$profile?->district, $profile?->regency, $profile?->province])->filter()->implode(', ')) }}</h3>
            <h2>{{ strtoupper($profile?->village_name ?? 'PEMERINTAH DESA') }}</h2>
            <p style="font-size: 13px; font-style: italic;">{{ $profile?->address ?? '' }} {{ $profile?->phone ? 'Telp. '.$profile->phone : '' }}</p>
        </div>

        <div style="text-align: center; margin-bottom: 25px;">
            <h3 style="text-decoration: underline; margin-bottom: 2px;">SURAT {{ strtoupper($letter->letter_type) }}</h3>
            <p style="font-size: 14px; margin: 0;">Nomor: {{ $letter->official_number }}</p>
        </div>

        <div class="content">
            <p>Yang bertanda tangan di bawah ini, {{ $head?->position ?? 'Kepala Desa' }} {{ $profile?->village_name ?? '' }}, menerangkan dengan sebenarnya bahwa:</p>
            
            <table>
                <tr>
                    <td style="width: 180px;">Nama Lengkap</td>
                    <td>: <b>{{ $letter->user->name ?? '-' }}</b></td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>: {{ $letter->user->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <td>No. Telepon</td>
                    <td>: {{ $letter->user->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: {{ $letter->user->address ?? '-' }}</td>
                </tr>
            </table>

            <p style="margin-top: 20px;">Adalah benar warga {{ $profile?->village_name ?? 'desa' }}. Permohonan surat ini diajukan untuk keperluan:</p>
            
            <div style="background: #f9f9f9; padding: 15px; border-left: 4px solid #6b21a8; margin: 15px 0; font-weight: bold;">
                {{ $letter->purpose }}
            </div>

            <p>Demikian surat pengantar ini dibuat dengan sebenarnya dan untuk dipergunakan sebagaimana mestinya.</p>
        </div>

        <div class="sign-area">
            <p>{{ $profile?->village_name ?? 'Desa' }}, {{ now()->translatedFormat('d F Y') }}</p>
            <p>{{ $head?->position ?? 'Kepala Desa' }},</p>
            <div class="sign-space"></div>
            <p><b>{{ $head?->name ?? $profile?->head_name ?? '____________________' }}</b></p>
        </div>
    </div>

</body>
</html>