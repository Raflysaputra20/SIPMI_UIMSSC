<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the Living in Cirebon practical guide page.
     */
    public function livingInCirebon(Request $request): View
    {
        $dormitoryFacilities = [
            'Fully furnished single & twin air-conditioned rooms',
            'High-speed fiber optic Wi-Fi across all student zones',
            '24/7 campus security & biometric access control',
            'Shared modern pantry, kitchenettes & refrigerator',
            'Coin laundry & dedicated drying area',
            'Spacious Islamic prayer halls & silent study lounges',
        ];

        $livingCostEstimates = [
            ['item' => 'Campus Dormitory / Month', 'range_idr' => 'Rp 600.000 - Rp 950.000', 'range_usd' => '$40 - $65'],
            ['item' => 'Daily Meals & Halal Food / Month', 'range_idr' => 'Rp 1.200.000 - Rp 1.800.000', 'range_usd' => '$80 - $120'],
            ['item' => 'Campus Bus & Local Transit / Month', 'range_idr' => 'Rp 150.000 - Rp 300.000', 'range_usd' => '$10 - $20'],
            ['item' => 'Mobile Data & Miscellaneous / Month', 'range_idr' => 'Rp 200.000 - Rp 350.000', 'range_usd' => '$15 - $25'],
            ['item' => 'Estimated Total Monthly Living Cost', 'range_idr' => 'Rp 2.150.000 - Rp 3.400.000', 'range_usd' => '$145 - $230'],
        ];

        return view('pages.living-in-cirebon', [
            'dormitoryFacilities' => $dormitoryFacilities,
            'livingCostEstimates' => $livingCostEstimates,
        ]);
    }

    /**
     * Display the Document Center & Downloads page.
     */
    public function downloads(Request $request): View
    {
        $documents = [
            [
                'id' => 'statement-not-married',
                'title' => 'Statement Letter of Not Getting Married Template',
                'description' => 'Mandatory declaration template for international scholarship applicants confirming single status during study.',
                'category' => 'Admission Templates',
                'format' => 'DOCX',
                'size' => '42 KB',
                'updated_at' => 'January 2026',
                'icon' => 'doc',
                'slug' => 'statement-letter-not-married',
            ],
            [
                'id' => 'statement-finish-study',
                'title' => 'Statement Letter of Finishing Study on Time Template',
                'description' => 'Official student commitment letter to complete undergraduate/graduate programs within statutory period.',
                'category' => 'Admission Templates',
                'format' => 'DOCX',
                'size' => '38 KB',
                'updated_at' => 'January 2026',
                'icon' => 'doc',
                'slug' => 'statement-letter-finishing-study-on-time',
            ],
            [
                'id' => 'admission-guidelines',
                'title' => 'International Admission Guidelines 2026/2027',
                'description' => 'Complete handbook covering degree programs, scholarship eligibility, study permit, visa flow, and curriculum.',
                'category' => 'Guidelines & Policies',
                'format' => 'PDF',
                'size' => '4.8 MB',
                'updated_at' => 'October 2025',
                'icon' => 'pdf',
                'slug' => 'international-admission-guidelines-2026-2027',
            ],
            [
                'id' => 'mou-draft',
                'title' => 'Draft Memorandum of Understanding (MoU) for Universities',
                'description' => 'Standard bilateral agreement framework for university leadership, dual degree programs, and academic exchanges.',
                'category' => 'Partnership & Mobility',
                'format' => 'PDF',
                'size' => '1.2 MB',
                'updated_at' => 'August 2025',
                'icon' => 'pdf',
                'slug' => 'draft-memorandum-of-understanding-mou',
            ],
        ];

        // Fetch dynamic documents from database
        $dbDocs = \App\Models\DownloadDocument::where('is_active', true)->latest()->get();

        if ($dbDocs->isNotEmpty()) {
            $documents = $dbDocs->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'title' => $doc->title,
                    'description' => $doc->description ?? 'Official institutional document published by International Office UINSSC.',
                    'category' => $doc->category,
                    'format' => $doc->file_type,
                    'size' => $doc->file_size,
                    'updated_at' => $doc->updated_at->format('F Y'),
                    'icon' => strtolower($doc->file_type) === 'docx' ? 'doc' : 'pdf',
                    'slug' => $doc->slug,
                ];
            })->toArray();
        }

        return view('pages.downloads', [
            'documents' => $documents,
        ]);
    }

    /**
     * Trigger download for official documents.
     */
    public function downloadFile(string $slug): mixed
    {
        $dbDoc = \App\Models\DownloadDocument::where('slug', $slug)->first();
        if ($dbDoc) {
            $dbDoc->increment('download_count');
            if ($dbDoc->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($dbDoc->file_path)) {
                return \Illuminate\Support\Facades\Storage::disk('public')->download($dbDoc->file_path, "UINSSC_{$dbDoc->title}.{$dbDoc->file_type}");
            }
        }

        $isDocx = str_contains($slug, 'not-married') || str_contains($slug, 'finishing-study');
        $extension = $isDocx ? 'docx' : 'pdf';
        $filename = "UINSSC_{$slug}.{$extension}";

        if ($isDocx) {
            $content = "PK\x03\x04\x14\x00\x00\x00\x08\x00" . "UINSSC Official Template Document: {$slug}";
            $contentType = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        } else {
            $content = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n4 0 obj << /Length 120 >> stream\nBT /F1 16 Tf 50 720 Td (UINSSC International Office - {$slug}) Tj ET\nendstream\nendobj\n5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >> endobj\nxref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000244 00000 n \n0000000417 00000 n \ntrailer << /Size 6 /Root 1 0 R >>\nstartxref\n495\n%%EOF";
            $contentType = 'application/pdf';
        }

        return response($content, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Display the Frequently Asked Questions (FAQ) page.
     */
    public function faq(Request $request): View
    {
        $faqs = [
            [
                'category' => 'Scholarship & Financial Aid',
                'question' => 'Does the international scholarship cover living expenses and accommodation?',
                'answer' => 'Yes, our Full Global Scholarship covers 100% of tuition fees, on-campus student dormitory accommodation, monthly living stipend allowances, and international student health insurance throughout the statutory study period. Partial scholarships may cover tuition waivers only.',
            ],
            [
                'category' => 'Visa, Study Permit & Immigration',
                'question' => 'What is the procedure for obtaining an Indonesian student visa (Study Permit / VITAS)?',
                'answer' => 'Once you receive an official Letter of Acceptance (LoA) from UINSSC, our International Office team will assist you directly with the Ministry of Higher Education & Culture (Kemendikbudristek) for Study Permit issuance and the Directorate General of Immigration for the electronic Visa (e-Visa / VITAS Index C316). We provide complete step-by-step guidance before your departure.',
            ],
            [
                'category' => 'Cyber University & Online Learning',
                'question' => 'Can international students complete all lectures online (Borderlessly)?',
                'answer' => 'As the First State Cyber Islamic University in Indonesia (UIN Siber), we offer dual flexible learning pathways. Several undergraduate and postgraduate programs are delivered 100% borderlessly via our state-of-the-art Learning Management System (LMS) with asynchronous lectures and interactive video conferences. On-campus residential programs are also fully available for students pursuing immersive cultural experiences in Cirebon.',
            ],
            [
                'category' => 'Academic & Language Requirements',
                'question' => 'Do I need to be fluent in Bahasa Indonesia prior to admission?',
                'answer' => 'No. Proof of English proficiency (TOEFL/IELTS or equivalent) or Arabic (for Islamic Studies) is accepted for international admission. During your first academic year, UINSSC provides an intensive Indonesian Language for Foreign Speakers (BIPA - Bahasa Indonesia bagi Penutur Asing) preparatory program free of charge.',
            ],
            [
                'category' => 'Living in Cirebon & Campus Life',
                'question' => 'Is Cirebon safe and conducive for international scholars and their families?',
                'answer' => 'Cirebon is renowned as a peaceful, culturally rich coastal city with very low crime rates and a welcoming Muslim community. The cost of living is significantly more affordable than Jakarta or Surabaya, with complete modern conveniences, high-speed rail connections to Jakarta (2.5 hours), and nearby halal culinary centers.',
            ],
        ];

        return view('pages.faq', [
            'faqs' => $faqs,
        ]);
    }
}
