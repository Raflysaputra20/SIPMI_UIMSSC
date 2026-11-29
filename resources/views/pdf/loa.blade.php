<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Letter of Acceptance - {{ $application->application_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 25mm 20mm 20mm 20mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #1a1a1a;
            font-size: 11pt;
            line-height: 1.45;
        }
        .header-table {
            width: 100%;
            border-bottom: 2.5px solid #0f172a;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .logo-col {
            width: 85px;
            text-align: left;
            vertical-align: middle;
        }
        .header-text {
            text-align: center;
            vertical-align: middle;
        }
        .inst-kemenag {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .inst-univ {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #065f46;
            margin: 2px 0;
            letter-spacing: 0.5px;
        }
        .inst-office {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #1e293b;
            margin: 0;
        }
        .inst-address {
            font-size: 8pt;
            color: #475569;
            margin-top: 4px;
            line-height: 1.3;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 10.5pt;
        }
        .title-section {
            text-align: center;
            margin: 20px 0 25px 0;
        }
        .loa-title {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 1px;
            color: #0f172a;
        }
        .loa-subtitle {
            font-size: 10pt;
            color: #475569;
            margin-top: 4px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 20px 0;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }
        .data-table td {
            padding: 6px 12px;
            font-size: 10.5pt;
            vertical-align: top;
        }
        .data-table .label {
            width: 32%;
            font-weight: bold;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
        }
        .data-table .separator {
            width: 3%;
            border-bottom: 1px solid #e2e8f0;
        }
        .data-table .value {
            width: 65%;
            color: #0f172a;
            border-bottom: 1px solid #e2e8f0;
        }
        p {
            margin: 0 0 12px 0;
            text-align: justify;
            text-justify: inter-word;
        }
        .signature-table {
            width: 100%;
            margin-top: 35px;
            page-break-inside: avoid;
        }
        .qr-section {
            width: 45%;
            text-align: left;
            vertical-align: bottom;
        }
        .sign-section {
            width: 55%;
            text-align: center;
            vertical-align: bottom;
        }
        .qr-box {
            display: inline-block;
            padding: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
        }
        .qr-box img {
            width: 90px;
            height: 90px;
            display: block;
        }
        .qr-note {
            font-size: 7.5pt;
            color: #64748b;
            margin-top: 4px;
            line-height: 1.2;
        }
        .stamp-signature-wrapper {
            position: relative;
            height: 80px;
            margin: 10px 0;
        }
        .digital-stamp {
            display: inline-block;
            border: 2px dashed #065f46;
            color: #065f46;
            padding: 8px 16px;
            font-size: 9pt;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 6px;
            letter-spacing: 0.5px;
        }
        .signer-name {
            font-weight: bold;
            font-size: 11pt;
            text-decoration: underline;
            color: #0f172a;
        }
        .signer-role {
            font-size: 9.5pt;
            color: #475569;
        }
        .watermark {
            position: fixed;
            top: 40%;
            left: 20%;
            transform: rotate(-35deg);
            font-size: 55pt;
            color: rgba(6, 95, 70, 0.04);
            font-weight: bold;
            z-index: -1000;
            text-transform: uppercase;
            letter-spacing: 5px;
        }
    </style>
</head>
<body>
    <div class="watermark">UINSSC ADMISSION</div>

    <!-- Official Letterhead -->
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="logo-col">
                @if(extension_loaded('gd') && file_exists(public_path('images/uin-logo.png')))
                    <img src="{{ public_path('images/uin-logo.png') }}" style="width: 75px; height: auto;" alt="UINSSC">
                @endif
            </td>
            <td class="header-text">
                <div class="inst-kemenag">MINISTRY OF RELIGIOUS AFFAIRS OF THE REPUBLIC OF INDONESIA</div>
                <div class="inst-univ">STATE ISLAMIC UNIVERSITY OF SIBER SYEKH NURJATI CIREBON</div>
                <div class="inst-office">INTERNATIONAL OFFICE AND PARTNERSHIP (IOP)</div>
                <div class="inst-address">
                    Jl. Perjuangan, Sunyaragi, Kesambi, Cirebon City, West Java 45132, Republic of Indonesia<br>
                    Website: https://iop.uinssc.ac.id &bull; Email: international@uinssc.ac.id
                </div>
            </td>
        </tr>
    </table>

    <!-- Letter Metadata -->
    <table class="meta-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 60%;">
                <strong>Ref. No:</strong> {{ $application->loa_number ?? ('B-' . str_pad($application->id, 4, '0', STR_PAD_LEFT) . '/Un.24/R.IOP/PP.00.9/' . date('Y')) }}<br>
                <strong>Attachment:</strong> Official Letter of Acceptance (LoA)
            </td>
            <td style="width: 40%; text-align: right; vertical-align: top;">
                Cirebon, {{ $application->loa_issued_at ? $application->loa_issued_at->translatedFormat('F d, Y') : now()->translatedFormat('F d, Y') }}
            </td>
        </tr>
    </table>

    <!-- Title -->
    <div class="title-section">
        <div class="loa-title">OFFICIAL LETTER OF ACCEPTANCE</div>
        <div class="loa-subtitle">ACADEMIC INTAKE: {{ $period ? $period->academic_year . ' (' . $period->semester . ' Intake)' : 'ACADEMIC YEAR ' . date('Y') . '/' . (date('Y')+1) }}</div>
    </div>

    <!-- Body Content -->
    <p>Dear <strong>{{ $application->full_name }}</strong>,</p>

    <p>
        On behalf of the Admission Committee and International Office and Partnership (IOP) of State Islamic University (UIN) Siber Syekh Nurjati Cirebon, Indonesia, we are pleased to officially inform you that you have successfully satisfied all required academic and administrative criteria, and have been <strong>ACCEPTED</strong> into our degree program.
    </p>

    <!-- Applicant Admitted Data Table -->
    <table class="data-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="label">Full Name</td>
            <td class="separator">:</td>
            <td class="value"><strong>{{ $application->full_name }}</strong></td>
        </tr>
        <tr>
            <td class="label">Registration / App. No</td>
            <td class="separator">:</td>
            <td class="value font-mono">{{ $application->application_number }}</td>
        </tr>
        <tr>
            <td class="label">Passport / ID Number</td>
            <td class="separator">:</td>
            <td class="value">{{ $application->passport_number ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Nationality / Country</td>
            <td class="separator">:</td>
            <td class="value">{{ $application->country_of_origin ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Degree Level</td>
            <td class="separator">:</td>
            <td class="value">{{ $application->degree_level ?? 'Bachelor Degree (S1)' }}</td>
        </tr>
        <tr>
            <td class="label">Admitted Study Program</td>
            <td class="separator">:</td>
            <td class="value"><strong>{{ $application->studyProgram?->name ?? 'Undergraduate Program' }}</strong></td>
        </tr>
        <tr>
            <td class="label">Scholarship / Financial Scheme</td>
            <td class="separator">:</td>
            <td class="value" style="color: #065f46; font-weight: bold;">
                {{ $application->scholarship_scheme ?? 'Full International Excellence Scholarship' }}
            </td>
        </tr>
    </table>

    <p>
        This official Letter of Acceptance certifies that you are eligible to pursue your higher education at UIN Siber Syekh Nurjati Cirebon. You are authorized to present this official document to the Ministry of Law and Human Rights, Indonesian Embassy/Consulate General abroad, and Immigration Authorities for the issuance of your Indonesian Student Visa (VITAS / Study Permit).
    </p>

    <p>
        Please report to the International Office upon your arrival in Indonesia to complete your biometric verification, student registration, and academic orientation. We warmly welcome you to our international academic community.
    </p>

    <!-- Signatures and QR Code -->
    <table class="signature-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="qr-section">
                <div class="qr-box">
                    <img src="{{ $qrCodeDataUri }}" alt="Verification QR Code">
                </div>
                <div class="qr-note">
                    <strong>Scan to Verify Legitimacy</strong><br>
                    Secured Digital Document Authenticator<br>
                    Hash: {{ substr($application->loa_hash ?? 'UINSSC', 0, 16) }}...
                </div>
            </td>
            <td class="sign-section">
                <div>Director of International Office &amp; Partnership</div>
                <div>UIN Siber Syekh Nurjati Cirebon</div>

                <div class="stamp-signature-wrapper">
                    <div class="digital-stamp">
                        &bull; VALIDATED &bull;<br>
                        INTERNATIONAL OFFICE<br>
                        UINSSC CIREBON
                    </div>
                </div>

                <div class="signer-name">Dr. Lala Bumela, M.Pd.</div>
                <div class="signer-role">Head of International Office &amp; Partnership<br>NIP. 198208152011011011</div>
            </td>
        </tr>
    </table>
</body>
</html>
