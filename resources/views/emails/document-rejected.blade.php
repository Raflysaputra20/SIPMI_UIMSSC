<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Revisi Dokumen Persyaratan</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.6; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f8fafc; padding: 40px 0; }
        .main { background-color: #ffffff; margin: 0 auto; width: 100%; max-width: 600px; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .header { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 32px 30px; text-align: center; color: #ffffff; }
        .content { padding: 32px 30px; }
        .badge-warning { display: inline-block; background-color: #e11d48; color: #ffffff; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 4px 12px; border-radius: 9999px; letter-spacing: 0.5px; }
        .alert-box { background-color: #fff1f2; border: 1px solid #fecdd3; border-left: 4px solid #e11d48; padding: 18px 20px; border-radius: 0 12px 12px 0; margin: 24px 0; }
        .btn { display: inline-block; background-color: #059669; color: #ffffff !important; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 28px; border-radius: 10px; text-align: center; }
        .footer { text-align: center; padding: 24px 30px; font-size: 11px; color: #94a3b8; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main">
            <!-- Header -->
            <div class="header">
                <span class="badge-warning">Perlu Tindakan Anda</span>
                <h1 style="margin: 12px 0 4px 0; font-size: 22px; font-weight: 800; color: #ffffff;">Revisi Dokumen Persyaratan</h1>
                <p style="margin: 0; font-size: 13px; color: #94a3b8;">UIN Siber Syekh Nurjati Cirebon &bull; Admisi Internasional</p>
            </div>

            <!-- Content -->
            <div class="content">
                <p style="margin-top: 0; font-size: 15px;">Halo <strong>{{ $application->full_name }}</strong>,</p>

                <p style="font-size: 14px; color: #334155;">
                    Tim verifikator KUI UIN Siber Syekh Nurjati Cirebon telah memeriksa berkas pendaftaran Anda (No. Registrasi: <strong style="font-family: monospace; color: #0f172a;">{{ $application->application_number }}</strong>).
                </p>

                <p style="font-size: 14px; color: #334155;">
                    Terdapat berkas yang <strong>belum memenuhi kriteria atau perlu diperbaiki</strong> agar proses seleksi beasiswa Anda dapat dilanjutkan:
                </p>

                <div class="alert-box">
                    <span style="font-size: 11px; text-transform: uppercase; color: #9f1239; font-weight: 700; display: block;">Dokumen yang Membutuhkan Revisi:</span>
                    <strong style="font-size: 16px; color: #e11d48; display: block; margin: 4px 0 8px 0;">
                        {{ $document->documentName() }}
                    </strong>
                    <div style="font-size: 13px; color: #4c0519; background: #ffffff; padding: 12px; border-radius: 8px; border: 1px dashed #f43f5e;">
                        <span style="font-weight: 700; display: block; margin-bottom: 2px;">Catatan Tim Verifikator:</span>
                        {{ $adminNotes ?? ($document->admin_note ?? 'Dokumen tidak terbaca dengan jelas atau format/isi tidak sesuai ketentuan. Harap unggah ulang file yang valid dan jelas.') }}
                    </div>
                </div>

                <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin: 24px 0; font-size: 13px; color: #475569;">
                    <strong style="color: #0f172a; display: block; margin-bottom: 4px;">Cara Mengunggah Revisi:</strong>
                    Silakan masuk ke Portal Mahasiswa, buka tabel dokumen persyaratan, lalu klik tombol <strong>"Unggah Ulang / Re-Upload"</strong> pada baris dokumen terkait.
                </div>

                <div style="text-align: center; margin: 30px 0 10px 0;">
                    <a href="{{ route('student.dashboard') }}" class="btn">Unggah Dokumen Revisi Sekarang &rarr;</a>
                </div>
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
