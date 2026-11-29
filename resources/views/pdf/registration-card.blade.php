<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Registrasi Pendaftar - {{ $application->application_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #0f172a;
            font-size: 10pt;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #065f46;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .title-badge {
            background-color: #065f46;
            color: #ffffff;
            font-size: 9pt;
            font-weight: bold;
            padding: 4px 12px;
            border-radius: 4px;
            display: inline-block;
            text-transform: uppercase;
        }
        .main-title {
            font-size: 14pt;
            font-weight: bold;
            color: #0f172a;
            margin: 8px 0 2px 0;
            text-transform: uppercase;
        }
        .sub-title {
            font-size: 9pt;
            color: #64748b;
        }
        .card-container {
            border: 2px solid #cbd5e1;
            border-radius: 10px;
            padding: 20px;
            background: #ffffff;
            margin-bottom: 25px;
        }
        .reg-number-banner {
            background: #f1f5f9;
            border: 1px dashed #94a3b8;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .reg-num {
            font-size: 16pt;
            font-weight: bold;
            font-family: monospace;
            color: #065f46;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
        }
        .table-data td {
            padding: 7px 10px;
            font-size: 10pt;
            vertical-align: top;
            border-bottom: 1px solid #f1f5f9;
        }
        .table-data .lbl {
            width: 30%;
            color: #64748b;
            font-weight: 600;
        }
        .table-data .sep {
            width: 3%;
            color: #94a3b8;
        }
        .table-data .val {
            width: 67%;
            color: #0f172a;
            font-weight: bold;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 8.5pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .notes-box {
            background: #f8fafc;
            border-left: 4px solid #065f46;
            padding: 12px 15px;
            font-size: 9pt;
            color: #334155;
            margin-top: 20px;
            border-radius: 0 8px 8px 0;
        }
        .footer-table {
            width: 100%;
            margin-top: 30px;
        }
        .qr-cell {
            width: 30%;
            vertical-align: middle;
        }
        .sign-cell {
            width: 70%;
            text-align: right;
            vertical-align: middle;
            font-size: 9pt;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td style="vertical-align: middle;">
                    <div class="title-badge">PORTAL MAHASISWA INTERNASIONAL</div>
                    <div class="main-title">KARTU TANDA BUKTI PENDAFTARAN</div>
                    <div class="sub-title">UIN Siber Syekh Nurjati Cirebon &bull; International Office and Partnership</div>
                </td>
                <td style="width: 80px; text-align: right; vertical-align: middle;">
                    @if(extension_loaded('gd') && file_exists(public_path('images/uin-logo.png')))
                        <img src="{{ public_path('images/uin-logo.png') }}" style="width: 70px; height: auto;" alt="Logo">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="card-container">
        <div class="reg-number-banner">
            <table style="width: 100%;">
                <tr>
                    <td>
                        <span style="font-size: 8pt; text-transform: uppercase; color: #64748b; display: block; font-weight: bold;">Nomor Registrasi Mahasiswa:</span>
                        <span class="reg-num">{{ $application->application_number }}</span>
                    </td>
                    <td style="text-align: right;">
                        <span style="font-size: 8pt; text-transform: uppercase; color: #64748b; display: block; font-weight: bold;">Status Pendaftaran:</span>
                        <span class="status-badge" style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;">
                            {{ strtoupper(str_replace('_', ' ', $application->status)) }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>

        <table class="table-data">
            <tr>
                <td class="lbl">Nama Lengkap (Sesuai Paspor)</td>
                <td class="sep">:</td>
                <td class="val">{{ $application->full_name }}</td>
            </tr>
            <tr>
                <td class="lbl">Nomor Paspor / ID</td>
                <td class="sep">:</td>
                <td class="val font-mono">{{ $application->passport_number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="lbl">Negara Asal (Kewarganegaraan)</td>
                <td class="sep">:</td>
                <td class="val">{{ $application->country_of_origin ?? '-' }}</td>
            </tr>
            <tr>
                <td class="lbl">Alamat Email Terdaftar</td>
                <td class="sep">:</td>
                <td class="val">{{ $application->user->email }}</td>
            </tr>
            <tr>
                <td class="lbl">Nomor Kontak / WhatsApp</td>
                <td class="sep">:</td>
                <td class="val">{{ $application->phone_number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="lbl">Periode Akademik (Intake)</td>
                <td class="sep">:</td>
                <td class="val">{{ $application->academicPeriod?->name ?? 'Gelombang Berjalan' }}</td>
            </tr>
            <tr>
                <td class="lbl">Jenjang Pendidikan</td>
                <td class="sep">:</td>
                <td class="val">{{ $application->degree_level ?? 'Bachelor Degree' }}</td>
            </tr>
            <tr>
                <td class="lbl">Program Studi Pilihan</td>
                <td class="sep">:</td>
                <td class="val" style="color: #065f46;">{{ $application->studyProgram?->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="lbl">Tanggal Submit Pendaftaran</td>
                <td class="sep">:</td>
                <td class="val">{{ $application->submitted_at ? $application->submitted_at->translatedFormat('d F Y, H:i') . ' WIB' : 'Draft (Belum Final)' }}</td>
            </tr>
            <tr>
                <td class="lbl">Berkas Terverifikasi</td>
                <td class="sep">:</td>
                <td class="val">{{ $application->verifiedDocumentsCount() }} dari {{ $application->totalRequiredDocumentsCount() }} Dokumen</td>
            </tr>
        </table>

        <div class="notes-box">
            <strong>Petunjuk Penting Pendaftar:</strong><br>
            1. Simpan kartu registrasi ini sebagai bukti sah pengajuan berkas pendaftaran mahasiswa internasional.<br>
            2. Pantau secara berkala hasil seleksi portofolio, wawancara, dan verifikasi berkas di portal mahasiswa.<br>
            3. Jika dinyatakan lolos seleksi (Accepted), Anda dapat mengunduh Letter of Acceptance (LoA) resmi di portal ini.
        </div>

        <table class="footer-table">
            <tr>
                <td class="qr-cell">
                    @if(isset($qrCodeDataUri))
                        <img src="{{ $qrCodeDataUri }}" style="width: 80px; height: 80px; border: 1px solid #cbd5e1; padding: 3px;" alt="QR Code">
                    @endif
                </td>
                <td class="sign-cell">
                    Dicetak secara otomatis melalui Sistem Admisi Internasional UINSSC.<br>
                    Waktu Cetak: {{ now()->translatedFormat('d F Y H:i:s') }} WIB<br>
                    Portal Resmi: https://iop.uinssc.ac.id
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
