<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class KaleidoscopeController extends Controller
{
    /**
     * Display the Kaleidoscope retrospective gallery page.
     */
    public function index(Request $request): View
    {
        $items = $this->getKaleidoscopeItems();

        // Optional filter from query string (e.g. ?year=2025 or ?category=MoUs)
        $initialFilter = $request->query('filter', 'all');

        $reports = $this->getAnnualReports();

        $stats = [
            'total_milestones' => count($items),
            'partner_countries' => 24,
            'international_mous' => 38,
            'global_delegations' => 18,
        ];

        return view('kaleidoscope', [
            'items' => $items,
            'initialFilter' => $initialFilter,
            'reports' => $reports,
            'stats' => $stats,
        ]);
    }

    /**
     * Download or view the annual kaleidoscope report booklet.
     */
    public function downloadReport(Request $request, ?string $year = '2025'): Response
    {
        $year = in_array($year, ['2024', '2025'], true) ? $year : '2025';
        $filename = "UINSSC_International_Kaleidoscope_Report_{$year}.pdf";

        // Minimal valid PDF binary string with UINSSC International Office cover note
        $pdfContent = "%PDF-1.4\n" .
            "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n" .
            "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n" .
            "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n" .
            "4 0 obj << /Length 210 >> stream\n" .
            "BT\n" .
            "/F1 20 Tf\n" .
            "50 720 Td\n" .
            "(UIN Siber Syekh Nurjati Cirebon - International Office) Tj\n" .
            "/F1 14 Tf\n" .
            "0 -40 Td\n" .
            "(Annual International Kaleidoscope Report {$year}) Tj\n" .
            "0 -30 Td\n" .
            "(A Retrospective of International Milestones and Global Partnerships) Tj\n" .
            "ET\n" .
            "endstream\n" .
            "endobj\n" .
            "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >> endobj\n" .
            "xref\n" .
            "0 6\n" .
            "0000000000 65535 f \n" .
            "0000000009 00000 n \n" .
            "0000000058 00000 n \n" .
            "0000000115 00000 n \n" .
            "0000000244 00000 n \n" .
            "0000000507 00000 n \n" .
            "trailer << /Size 6 /Root 1 0 R >>\n" .
            "startxref\n" .
            "585\n" .
            "%%EOF";

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Retrieve curated milestone items merged with any database kaleidoscope posts.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getKaleidoscopeItems(): array
    {
        $curated = [
            [
                'id' => 1,
                'title' => 'Welcoming Inbound Foreign Students Batch 2025',
                'category' => 'Delegations',
                'year' => '2025',
                'date' => 'January 15, 2025',
                'location' => 'Main Auditorium & Cyber Campus Hall',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
                'thumbnail' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80',
                'description' => 'The International Office warmly welcomed 42 foreign scholarship recipients from 14 countries in an immersive campus orientation and cultural exchange.',
                'highlights' => 'Cross-cultural integration, campus cyber facilities tour, and academic advisor onboarding.',
                'featured' => true,
            ],
            [
                'id' => 2,
                'title' => 'MoU Signing with Middle East Universities Consortium',
                'category' => 'MoUs',
                'year' => '2025',
                'date' => 'February 08, 2025',
                'location' => 'Cairo & Riyadh Bilateral Summit',
                'image' => 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=1200&q=80',
                'thumbnail' => 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=800&q=80',
                'description' => 'Formal bilateral pact signing for dual-degree digital Islamic studies and joint Scopus-indexed research initiatives with partner institutions in Egypt and Saudi Arabia.',
                'highlights' => '5 institutional MoUs signed, joint research funding, and international cyber curriculum.',
                'featured' => false,
            ],
            [
                'id' => 3,
                'title' => 'International Cultural Night & Global Heritage Festival',
                'category' => 'Cultural Events',
                'year' => '2025',
                'date' => 'March 20, 2025',
                'location' => 'UINSSC Cultural Amphitheater',
                'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',
                'thumbnail' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80',
                'description' => 'A vibrant evening showcasing world dances, international culinary booths, and traditional costumes presented by foreign students from across 4 continents.',
                'highlights' => '18 cultural booths, 350+ attendees, international student music ensembles.',
                'featured' => false,
            ],
            [
                'id' => 4,
                'title' => 'Southeast Asia Cyber Higher Education Leadership Forum',
                'category' => 'Delegations',
                'year' => '2025',
                'date' => 'April 14, 2025',
                'location' => 'Cyber Convention Center UINSSC',
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',
                'thumbnail' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80',
                'description' => 'Hosting over 120 international university leaders to pioneer borderless Islamic distance learning standards across the ASEAN region.',
                'highlights' => 'Keynote speeches from SEAMEO directors and ASEAN cyber university rectors.',
                'featured' => true,
            ],
            [
                'id' => 5,
                'title' => 'Strategic MoU with European Digital Learning Network',
                'category' => 'MoUs',
                'year' => '2024',
                'date' => 'November 14, 2024',
                'location' => 'Amsterdam / Hybrid Conference',
                'image' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
                'thumbnail' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80',
                'description' => 'Establishing collaborative curriculum benchmarking and faculty exchange programs with digital education innovators in the Netherlands and Germany.',
                'highlights' => 'Co-teaching masterclasses, exchange grant quotas, and AI-assisted pedagogy research.',
                'featured' => false,
            ],
            [
                'id' => 6,
                'title' => 'International Student Batik & Cirebonese Heritage Immersion',
                'category' => 'Cultural Events',
                'year' => '2024',
                'date' => 'October 05, 2024',
                'location' => 'Trusmi Cultural Village & Sunyaragi Cave',
                'image' => 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=1200&q=80',
                'thumbnail' => 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=800&q=80',
                'description' => 'Foreign scholars immersing in the authentic heritage of Cirebonese Megamendung batik drawing and traditional palace architectural history.',
                'highlights' => 'Hands-on wax canting session, local gastronomy tasting, and royal palace tour.',
                'featured' => false,
            ],
            [
                'id' => 7,
                'title' => 'Global Academic Delegation from Al-Azhar University Cairo',
                'category' => 'Delegations',
                'year' => '2024',
                'date' => 'August 22, 2024',
                'location' => 'Rectorate Executive Meeting Room',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1200&q=80',
                'thumbnail' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80',
                'description' => 'High-level professorial visit exploring ancient Islamic manuscript digitization and joint publication protocols in world-class journals.',
                'highlights' => 'Rare manuscript exhibition, joint scholarly lecture, and academic credit transfer framework.',
                'featured' => false,
            ],
            [
                'id' => 8,
                'title' => 'Cross-Border Research Alliance Pact with Universiti Malaya',
                'category' => 'MoUs',
                'year' => '2024',
                'date' => 'June 18, 2024',
                'location' => 'Kuala Lumpur, Malaysia',
                'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
                'thumbnail' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80',
                'description' => 'Signing of a multi-year research grant consortium addressing borderless education, moderate Islamic ethics, and sustainable community empowerment.',
                'highlights' => 'Joint publication grant of $45,000 USD, doctoral supervision co-advising.',
                'featured' => false,
            ],
            [
                'id' => 9,
                'title' => 'Global Youth Interfaith & Cultural Goodwill Gathering',
                'category' => 'Cultural Events',
                'year' => '2024',
                'date' => 'April 28, 2024',
                'location' => 'Sunyaragi Historical Landmark Park',
                'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80',
                'thumbnail' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80',
                'description' => 'Youth delegates and foreign scholars uniting to celebrate peaceful coexistence, religious tolerance, and harmonious intercultural youth cooperation.',
                'highlights' => 'Interfaith peace declaration, tree planting initiative, cross-cultural youth forum.',
                'featured' => false,
            ],
        ];

        // Fetch from dedicated Kaleidoscope CMS model if populated
        try {
            $dbKaleidoscopes = \App\Models\Kaleidoscope::where('is_published', true)->orderBy('year', 'desc')->get();
            if ($dbKaleidoscopes->isNotEmpty()) {
                $cmsItems = $dbKaleidoscopes->map(function ($k) {
                    return [
                        'id' => $k->id,
                        'title' => $k->title,
                        'category' => $k->category,
                        'year' => $k->year,
                        'date' => $k->created_at->format('F d, Y'),
                        'location' => 'UIN Siber Syekh Nurjati Cirebon',
                        'image' => $k->image_url,
                        'thumbnail' => $k->image_url,
                        'description' => $k->description ?? 'Documented milestone and strategic international achievement.',
                        'highlights' => $k->highlights ?? 'International achievement published by IOP UINSSC.',
                        'featured' => false,
                    ];
                })->toArray();

                return array_merge($cmsItems, $curated);
            }
        } catch (\Throwable $e) {
            // Keep curated items in case of DB connection differences
        }

        // Also merge any published posts categorized as 'kaleidoscope'
        try {
            $dbPosts = Post::published()
                ->where('category', 'kaleidoscope')
                ->latest('published_at')
                ->get();

            foreach ($dbPosts as $post) {
                $year = $post->published_at ? $post->published_at->format('Y') : date('Y');
                $date = $post->published_at ? $post->published_at->format('F d, Y') : date('F d, Y');

                $curated[] = [
                    'id' => 1000 + $post->id,
                    'title' => $post->title,
                    'category' => 'Delegations',
                    'year' => $year,
                    'date' => $date,
                    'location' => 'UINSSC International Office',
                    'image' => $post->thumbnail_url,
                    'thumbnail' => $post->thumbnail_url,
                    'description' => $post->excerpt ?: 'Documented international milestone and strategic academic achievement at UIN Siber Syekh Nurjati Cirebon.',
                    'highlights' => 'Official institutional milestone published by IOP UINSSC.',
                    'featured' => false,
                ];
            }
        } catch (\Throwable $e) {
            // Keep curated items in case of DB connection differences
        }

        return $curated;
    }

    /**
     * Get metadata for annual kaleidoscope report booklets.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getAnnualReports(): array
    {
        return [
            [
                'year' => '2025',
                'title' => 'Annual International Kaleidoscope Report 2025',
                'subtitle' => 'Empowering Cyber Islamic Education & Global Institutional Synergy',
                'pages' => 56,
                'file_size' => '24.5 MB',
                'release_date' => 'December 2025',
                'cover_image' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80',
                'download_url' => route('kaleidoscope.report.download', ['year' => '2025']),
                'highlights' => [
                    '42 Inbound foreign scholarship students onboarded',
                    '5 Global MoUs across Middle East & Southeast Asia',
                    'Keynote hosting of ASEAN Cyber Leadership Summit',
                    'Full international accreditation milestones',
                ],
                'is_latest' => true,
            ],
            [
                'year' => '2024',
                'title' => 'Annual International Kaleidoscope Report 2024',
                'subtitle' => 'Pioneering Global Synergies & Cross-Border Educational Mobility',
                'pages' => 48,
                'file_size' => '18.2 MB',
                'release_date' => 'December 2024',
                'cover_image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=800&q=80',
                'download_url' => route('kaleidoscope.report.download', ['year' => '2024']),
                'highlights' => [
                    'Establishment of IOP Cyber Global Center',
                    'Bilateral research alliance with Malaysian & European universities',
                    'Annual Batik & Cirebon cultural immersion for foreign scholars',
                ],
                'is_latest' => false,
            ],
        ];
    }
}
