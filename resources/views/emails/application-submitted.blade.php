<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil Dikirim</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.6; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f8fafc; padding: 40px 0; }
        .main { background-color: #ffffff; margin: 0 auto; width: 100%; max-width: 600px; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .header { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 32px 30px; text-align: center; color: #ffffff; }
        .content { padding: 32px 30px; }
        .badge { display: inline-block; background-color: #059669; color: #ffffff; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 4px 12px; border-radius: 9999px; letter-spacing: 0.5px; }
        .highlight-box { background-color: #f1f5f9; border-left: 4px solid #059669; padding: 18px 20px; border-radius: 0 12px 12px 0; margin: 24px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 13px; }
        .data-table td { padding: 8px 0; vertical-align: top; border-bottom: 1px solid #f1f5f9; }
        .data-table .label { color: #64748b; width: 40%; font-weight: 500; }
        .data-table .val { color: #0f172a; font-weight: 600; }
        .btn { display: inline-block; background-color: #059669; color: #ffffff !important; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 28px; border-radius: 10px; text-align: center; }
        .footer { text-align: center; padding: 24px 30px; font-size: 11px; color: #94a3b8; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main">
            <!-- Header -->
            <div class="header">
                <span class="badge">Admisi Internasional</span>
                <h1 style="margin: 12px 0 4px 0; font-size: 22px; font-weight: 800; color: #ffffff;">UIN Siber Syekh Nurjati Cirebon</h1>
                <p style="margin: 0; font-size: 13px; color: #94a3b8;">International Office and Partnership (IOP)</p>
            </div>

            <!-- Content -->
            <div class="content">
                <p style="margin-top: 0; font-size: 15px;">Halo <strong>{{ $application->full_name }}</strong>,</p>

                <p style="font-size: 14px; color: #334155;">
                    Terima kasih telah mengajukan pendaftaran mahasiswa internasional di UIN Siber Syekh Nurjati Cirebon. Berkas pendaftaran Anda telah <strong>berhasil dikirim</strong> dan kini tercatat resmi di sistem admisi kami.
                </p>

                <div class="highlight-box">
                    <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block;">Nomor Registrasi Anda:</span>
                    <span style="font-size: 20px; font-weight: 800; font-family: monospace; color: #059669;">{{ $application->application_number }}</span>
                </div>

                <table class="data-table">
                    <tr>
                        <td class="label">Nama Lengkap</td>
                        <td class="val">{{ $application->full_name }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nomor Paspor</td>
                        <td class="val">{{ $application->passport_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Negara Asal</td>
                        <td class="val">{{ $application->country_of_origin ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Program Studi Pilihan</td>
                        <td class="val" style="color: #059669;">{{ $application->studyProgram?->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Periode Akademik</td>
                        <td class="val">{{ $application->academicPeriod?->name ?? 'Gelombang Berjalan' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Tanggal Pengiriman</td>
                        <td class="val">{{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
                    </tr>
                </table>

                <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; margin: 24px 0;">
                    <strong style="display: block; font-size: 13px; color: #0f172a; margin-bottom: 6px;">Tahapan Seleksi Berikutnya:</strong>
                    <ol style="margin: 0; padding-left: 20px; font-size: 13px; color: #475569; line-height: 1.6;">
                        <li><strong>Verifikasi Dokumen:</strong> Tim KUI UINSSC akan meninjau ke-10 berkas yang Anda unggah.</li>
                        <li><strong>Revisi Dokumen:</strong> Jika ada berkas yang belum sesuai, Anda akan menerima email notifikasi revisi.</li>
                        <li><strong>Wawancara &amp; Pengumuman:</strong> Pantau dashboard untuk jadwal interview dan pengumuman kelulusan serta unduh LoA resmi.</li>
                    </ol>
                </div>

                <div style="text-align: center; margin: 30px 0 10px 0;">
                    <a href="{{ route('student.dashboard') }}" class="btn">Buka Portal Mahasiswa &rarr;</a>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p style="margin: 0 0 4px 0;">International Office and Partnership (IOP) &bull; UIN Siber Syekh Nurjati Cirebon</p>
                <p style="margin: 0;">Jl. Perjuangan, Sunyaragi, Kesambi, Cirebon, Jawa Barat 45132 &bull; Email: international@uinssc.ac.id</p>
            </div>
        </div>
    </div>
</body>
</html>
