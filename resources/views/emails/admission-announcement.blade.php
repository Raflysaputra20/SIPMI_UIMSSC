<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Hasil Seleksi Admisi Mahasiswa Internasional</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.6; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f8fafc; padding: 40px 0; }
        .main { background-color: #ffffff; margin: 0 auto; width: 100%; max-width: 600px; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .header { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 32px 30px; text-align: center; color: #ffffff; }
        .content { padding: 32px 30px; }
        .btn-accepted { display: inline-block; background-color: #059669; color: #ffffff !important; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 28px; border-radius: 10px; text-align: center; }
        .btn-neutral { display: inline-block; background-color: #0f172a; color: #ffffff !important; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 28px; border-radius: 10px; text-align: center; }
        .footer { text-align: center; padding: 24px 30px; font-size: 11px; color: #94a3b8; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main">
            <!-- Header -->
            <div class="header">
                @if($application->isAccepted())
                    <span style="display: inline-block; background-color: #059669; color: #ffffff; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 4px 12px; border-radius: 9999px;">
                        🎉 Hasil Seleksi: DITERIMA (ACCEPTED)
                    </span>
                    <h1 style="margin: 12px 0 4px 0; font-size: 22px; font-weight: 800; color: #ffffff;">Selamat Bergabung di UINSSC!</h1>
                @else
                    <span style="display: inline-block; background-color: #475569; color: #ffffff; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 4px 12px; border-radius: 9999px;">
                        Pengumuman Admisi Internasional
                    </span>
                    <h1 style="margin: 12px 0 4px 0; font-size: 22px; font-weight: 800; color: #ffffff;">Hasil Seleksi Pendaftaran</h1>
                @endif
                <p style="margin: 0; font-size: 13px; color: #94a3b8;">UIN Siber Syekh Nurjati Cirebon &bull; International Office &amp; Partnership</p>
            </div>

            <!-- Content -->
            <div class="content">
                <p style="margin-top: 0; font-size: 15px;">Dear <strong>{{ $application->full_name }}</strong>,</p>

                @if($application->isAccepted())
                    <!-- Accepted Content -->
                    <p style="font-size: 14px; color: #334155;">
                        Selamat! Berdasarkan hasil evaluasi komprehensif berkas dan wawancara, Anda resmi dinyatakan <strong>LOLOS SELEKSI dan DITERIMA</strong> sebagai mahasiswa internasional di UIN Siber Syekh Nurjati Cirebon:
                    </p>

                    <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px; margin: 20px 0;">
                        <table style="width: 100%; font-size: 13px; border-collapse: collapse;">
                            <tr>
                                <td style="width: 38%; color: #166534; font-weight: 600; padding: 4px 0;">Nomor Registrasi</td>
                                <td style="color: #14532d; font-weight: 700; font-family: monospace;">{{ $application->application_number }}</td>
                            </tr>
                            <tr>
                                <td style="color: #166534; font-weight: 600; padding: 4px 0;">Program Studi Diterima</td>
                                <td style="color: #14532d; font-weight: 800; font-size: 14px;">{{ $application->studyProgram?->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td style="color: #166534; font-weight: 600; padding: 4px 0;">Jenjang Studi</td>
                                <td style="color: #14532d; font-weight: 600;">{{ $application->degree_level ?? 'Bachelor' }}</td>
                            </tr>
                            <tr>
                                <td style="color: #166534; font-weight: 600; padding: 4px 0;">Skema Beasiswa</td>
                                <td style="color: #059669; font-weight: 800;">{{ $application->scholarship_scheme ?? 'Full International Scholarship' }}</td>
                            </tr>
                            <tr>
                                <td style="color: #166534; font-weight: 600; padding: 4px 0;">No. Surat LoA</td>
                                <td style="color: #14532d; font-weight: 600; font-family: monospace;">{{ $application->loa_number ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div style="background-color: #f8fafc; border-left: 4px solid #059669; padding: 14px 16px; border-radius: 0 8px 8px 0; margin: 20px 0; font-size: 13px; color: #334155;">
                        <strong>📎 Lampiran File Resmi LoA:</strong><br>
                        Surat Penerimaan Resmi (<strong>Letter of Acceptance - LoA</strong>) berformat PDF dengan QR Code otentikasi telah dilampirkan langsung pada email ini. Anda dapat menggunakannya untuk pengurusan Visa Pelajar (Study Permit / e-Visa) ke Indonesia.
                    </div>

                    <div style="text-align: center; margin: 30px 0 10px 0;">
                        <a href="{{ route('student.dashboard') }}" class="btn-accepted">Buka Portal &amp; Kartu Registrasi &rarr;</a>
                    </div>
                @else
                    <!-- Rejected Content -->
                    <p style="font-size: 14px; color: #334155;">
                        Terima kasih atas partisipasi dan antusiasme Anda dalam mendaftar sebagai mahasiswa internasional di UIN Siber Syekh Nurjati Cirebon untuk periode akademik ini.
                    </p>

                    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin: 20px 0; font-size: 14px; color: #475569; line-height: 1.6;">
                        Melalui surat ini, kami memberitahukan bahwa setelah melalui proses seleksi yang sangat ketat dan mempertimbangkan keterbatasan kuota penerimaan, kami <strong>belum dapat menawarkan tempat</strong> bagi Anda pada periode penerimaan saat ini.
                    </div>

                    <p style="font-size: 14px; color: #334155;">
                        Keputusan ini tidak mengurangi penghargaan kami atas profil dan prestasi akademik yang telah Anda tunjukkan. Kami sangat mendorong Anda untuk terus mengejar cita-cita pendidikan dan kami membuka kesempatan bagi Anda untuk mendaftar kembali pada gelombang penerimaan berikutnya.
                    </p>

                    <div style="text-align: center; margin: 30px 0 10px 0;">
                        <a href="{{ route('student.dashboard') }}" class="btn-neutral">Masuk ke Akun Portal</a>
                    </div>
                @endif
            </div>

            <!-- Footer -->
            <div class="footer">
                <p style="margin: 0 0 4px 0;">International Office and Partnership (IOP) &bull; UIN Siber Syekh Nurjati Cirebon</p>
                <p style="margin: 0;">Email: international@uinssc.ac.id &bull; Website: https://iop.uinssc.ac.id</p>
            </div>
        </div>
    </div>
</body>
</html>
