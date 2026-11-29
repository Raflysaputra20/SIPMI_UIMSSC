<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Post;
use App\Models\Requirement;
use App\Models\Schedule;
use App\Models\Scholarship;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Study Programs (UINSSC Cyber Islamic University)
        $programs = [
            [
                'code' => 'TI-S1',
                'name' => 'S1 Teknik Informatika (Informatics Engineering)',
                'faculty' => 'Fakultas Sains dan Teknologi Siber',
                'degree_level' => 'Bachelor',
                'degree_title' => 'Sarjana Komputer (B.Comp.Sc.)',
                'duration' => '4 Years / 8 Semesters',
                'language' => 'English / Indonesian',
                'quota' => 30,
                'description' => 'Cyber-centric computer science program focusing on software architecture, artificial intelligence, and network security.',
            ],
            [
                'code' => 'SI-S1',
                'name' => 'S1 Sistem Informasi (Information Systems)',
                'faculty' => 'Fakultas Sains dan Teknologi Siber',
                'degree_level' => 'Bachelor',
                'degree_title' => 'Sarjana Komputer (B.Comp.Sc.)',
                'duration' => '4 Years / 8 Semesters',
                'language' => 'English / Indonesian',
                'quota' => 25,
                'description' => 'Enterprise business system design, data science, and Islamic fintech development.',
            ],
            [
                'code' => 'PJJ-PAI',
                'name' => 'S1 Pendidikan Agama Islam PJJ (Cyber Distance Learning)',
                'faculty' => 'Fakultas Ilmu Tarbiyah dan Keguruan',
                'degree_level' => 'Cyber PJJ',
                'degree_title' => 'Sarjana Pendidikan (B.Ed.)',
                'duration' => '4 Years / 8 Semesters',
                'language' => 'English / Arabic / Indonesian',
                'quota' => 50,
                'description' => 'Full online distance learning program pioneered by UIN Siber Syekh Nurjati Cirebon for global international students.',
            ],
            [
                'code' => 'MBI-S1',
                'name' => 'S1 Manajemen Bisnis Syariah Internasional (Islamic Business)',
                'faculty' => 'Fakultas Ekonomi dan Bisnis Islam',
                'degree_level' => 'Bachelor',
                'degree_title' => 'Sarjana Manajemen (B.Mgt.)',
                'duration' => '4 Years / 8 Semesters',
                'language' => 'Full English Track',
                'quota' => 35,
                'description' => 'Global halal economy, Islamic banking, ethical entrepreneurship, and international trade.',
            ],
            [
                'code' => 'BSA-S1',
                'name' => 'S1 Bahasa dan Sastra Arab (Arabic Language & Literature)',
                'faculty' => 'Fakultas Ushuluddin dan Adab',
                'degree_level' => 'Bachelor',
                'degree_title' => 'Sarjana Humaniora (B.Hum.)',
                'duration' => '4 Years / 8 Semesters',
                'language' => 'Arabic Track',
                'quota' => 25,
                'description' => 'Comprehensive Arabic linguistics, translation studies, and Islamic classical literature.',
            ],
        ];

        foreach ($programs as $prog) {
            StudyProgram::updateOrCreate(['code' => $prog['code']], $prog);
        }

        // 2. Seed Scholarships
        $scholarships = [
            [
                'title' => 'UINSSC Global Excellence Scholarship',
                'slug' => 'global-excellence-scholarship',
                'coverage' => 'Free enrollment, training of Bahasa Indonesia, tuition fee, examination fee and dormitory.',
                'target_audience' => 'Outstanding international students from around the world.',
                'description' => 'Prestigious full scholarship provided by UIN Siber Syekh Nurjati Cirebon covering academic tuition, Indonesian language preparation, and student residence accommodation.',
                'status' => 'open',
            ],
            [
                'title' => 'Developing Countries Ambassador Scholarship',
                'slug' => 'developing-countries-scholarship',
                'coverage' => '100% Tuition Fee waiver, health insurance, and research publication grant.',
                'target_audience' => 'Applicants from partner developing countries and bilateral agreements.',
                'description' => 'Special aid grant designed to empower talented future leaders from developing nations.',
                'status' => 'open',
            ],
            [
                'title' => 'Cyber Islamic Merit Partial Grant',
                'slug' => 'cyber-islamic-merit-grant',
                'coverage' => '50% Tuition Fee reduction + free access to cyber digital laboratory.',
                'target_audience' => 'Students with proven high school academic achievements or TOEFL score > 500.',
                'description' => 'Merit-based financial aid for competitive international degree programs.',
                'status' => 'open',
            ],
        ];

        foreach ($scholarships as $sch) {
            Scholarship::updateOrCreate(['slug' => $sch['slug']], $sch);
        }

        // 3. Seed Selection Schedules & Active Academic Period
        $activePeriod = AcademicPeriod::updateOrCreate(
            ['academic_year' => '2026/2027', 'semester' => 'Fall'],
            [
                'name' => 'Tahun Akademik 2026/2027 - Fall Intake',
                'start_date' => now()->startOfYear(),
                'end_date' => now()->endOfYear(),
                'is_active' => true,
                'description' => 'Penerimaan Mahasiswa Asing Program Sarjana & Cyber PJJ Tahun Akademik 2026/2027 UIN Siber Syekh Nurjati Cirebon.',
            ]
        );

        // Associate study programs to active period
        $progSync = [];
        foreach (StudyProgram::all() as $p) {
            $progSync[$p->id] = ['quota' => $p->quota, 'is_open' => true];
        }
        $activePeriod->studyPrograms()->sync($progSync);

        // Associate requirements to active period
        $reqSync = [];
        foreach (Requirement::all() as $r) {
            $reqSync[$r->id] = ['is_mandatory' => $r->is_mandatory, 'is_active' => true];
        }
        $activePeriod->requirements()->sync($reqSync);

        $schedules = [
            ['academic_period_id' => $activePeriod->id, 'stage_name' => 'Registration', 'date_label' => '01 Juli - 15 Agustus 2026', 'order_index' => 1, 'is_highlighted' => true],
            ['academic_period_id' => $activePeriod->id, 'stage_name' => 'Portfolio and Interview', 'date_label' => '18 - 25 Agustus 2026', 'order_index' => 2, 'is_highlighted' => false],
            ['academic_period_id' => $activePeriod->id, 'stage_name' => 'Announcement', 'date_label' => '30 Agustus 2026', 'order_index' => 3, 'is_highlighted' => false],
            ['academic_period_id' => $activePeriod->id, 'stage_name' => 'Sending and printing Letter of Acceptance', 'date_label' => '01 - 05 September 2026', 'order_index' => 4, 'is_highlighted' => false],
            ['academic_period_id' => $activePeriod->id, 'stage_name' => 'Fill out personal data and upload documents', 'date_label' => '06 - 15 September 2026', 'order_index' => 5, 'is_highlighted' => false],
            ['academic_period_id' => $activePeriod->id, 'stage_name' => 'Language Courses for Foreign Students', 'date_label' => '20 September - 20 Oktober 2026', 'order_index' => 6, 'is_highlighted' => false],
            ['academic_period_id' => $activePeriod->id, 'stage_name' => 'Introduction to Academic and Student Culture (PBAK)', 'date_label' => '01 - 03 November 2026', 'order_index' => 7, 'is_highlighted' => false],
        ];

        foreach ($schedules as $sched) {
            Schedule::updateOrCreate(
                ['stage_name' => $sched['stage_name'], 'academic_period_id' => $activePeriod->id],
                $sched
            );
        }

        // 4. Seed Posts / IOP News (Matching international.uinssc.ac.id)
        $posts = [
            [
                'title' => 'International Seminar and Workshop on Regenerative Learning in Cyber Era',
                'slug' => 'international-seminar-regenerative-learning',
                'category' => 'Event',
                'author' => 'International Office',
                'thumbnail' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'UIN Siber Syekh Nurjati Cirebon convenes global educators and thought leaders to explore regenerative pedagogies.',
                'content' => 'The International Office of UIN Siber Syekh Nurjati Cirebon successfully organized an International Seminar and Workshop themed "Regenerative Learning in the Cyber Era: Transforming Higher Education for Sustainable Futures". Keynote speakers from leading international universities shared insights on artificial intelligence ethics, hybrid pedagogies, and international collaborative curricula.',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'UIN Siber Cirebon Hosts International Partnership Forum with Asian & Middle Eastern Universities',
                'slug' => 'international-partnership-forum-2026',
                'category' => 'Event',
                'author' => 'KUI Team',
                'thumbnail' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Signing of bilateral academic MoUs and student mobility exchanges for the upcoming 2026/2027 academic year.',
                'content' => 'Strengthening global academic networks, UIN Siber Syekh Nurjati Cirebon held a bilateral partnership forum involving academic delegates from Malaysia, Egypt, Saudi Arabia, and Turkey. The strategic discussions produced student mobility pathways, dual-degree research frameworks, and visiting professor initiatives.',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Cross-Cultural Immersion: International Students Explore Cirebon Sultanate Cultural Heritage',
                'slug' => 'cross-cultural-immersion-cirebon-heritage',
                'category' => 'Event',
                'author' => 'Student Affairs',
                'thumbnail' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Foreign scholars experience the rich historical tapestry of Keraton Kasepuhan and Sunyaragi Water Palace.',
                'content' => 'As part of the Indonesian Cultural Immersion program, foreign scholarship recipients participated in an educational excursion to the historic Keraton Kasepuhan, Sunyaragi Cave, and traditional batik workshops. The program aims to deepen students understanding of harmonious Nusantara civilization.',
                'is_published' => true,
                'published_at' => now()->subDays(9),
            ],
            [
                'title' => 'Official Announcement: International Admission 2026/2027 Guidelines and Scholarship Quota',
                'slug' => 'international-admission-2026-announcement',
                'category' => 'Announcement',
                'author' => 'Admission Committee',
                'thumbnail' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Guidelines, requirements, and full scholarship provisions for foreign applicants are now publicly available.',
                'content' => 'UIN Siber Syekh Nurjati Cirebon officially invites foreign prospective students to register for the 2026/2027 Academic Year. Selected candidates are eligible for the Global Excellence Scholarship covering tuition fees, language immersion, and dormitory facilities across accredited cyber degree programs.',
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Immigration Procedures: Student Visa (C316) and Study Permit Clearance Notice',
                'slug' => 'immigration-procedures-student-visa-c316',
                'category' => 'Announcement',
                'author' => 'International Office',
                'thumbnail' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Important procedural update regarding Indonesian e-Visa C316 processing and academic clearance for overseas scholars.',
                'content' => 'All accepted international candidates must submit valid passport scans and health certificates no later than the specified deadline. The International Office desk will assist students in procuring the official recommendation letter from the Ministry of Religious Affairs (Kemenag) and Directorate General of Immigration.',
                'is_published' => true,
                'published_at' => now()->subDays(18),
            ],
            [
                'title' => 'Call for Papers: International Symposium on Cyber Islamic Studies & Technology',
                'slug' => 'call-for-papers-cyber-islamic-studies',
                'category' => 'Event',
                'author' => 'Editorial Board',
                'thumbnail' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Undergraduate and postgraduate international scholars are invited to present original research papers.',
                'content' => 'UIN Siber Syekh Nurjati Cirebon calls for multidisciplinary research manuscripts focusing on digital transformations in Islamic jurisprudence, artificial intelligence, and smart cyber education. Selected papers will be indexed in internationally reputable conference proceedings.',
                'is_published' => true,
                'published_at' => now()->subDays(24),
            ],
        ];

        foreach ($posts as $p) {
            Post::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 5. Seed Users: Admin & Mahasiswa
        $admin = User::updateOrCreate(
            ['email' => 'admin@uinssc.ac.id'],
            [
                'name' => 'Administrator IOP UINSSC',
                'password' => 'password123',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Also keep admin@univ.ac.id as alias
        User::updateOrCreate(
            ['email' => 'admin@univ.ac.id'],
            [
                'name' => 'Admin International Office',
                'password' => 'password123',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $student = User::updateOrCreate(
            ['email' => 'mahasiswa@uinssc.ac.id'],
            [
                'name' => 'Ahmad Al-Mansoor (International Applicant)',
                'password' => 'password123',
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@univ.ac.id'],
            [
                'name' => 'Johnathan Doe (International Applicant)',
                'password' => 'password123',
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
            ]
        );

        // 6. Seed Sample Application for student
        $prodi = StudyProgram::where('code', 'TI-S1')->first();

        $app = Application::updateOrCreate(
            ['user_id' => $student->id],
            [
                'academic_period_id' => $activePeriod->id,
                'study_program_id' => $prodi?->id,
                'application_number' => 'UINSSC-2026-0001',
                'full_name' => 'Ahmad Al-Mansoor',
                'passport_number' => 'A98765432',
                'country_of_origin' => 'Egypt',
                'phone_number' => '+20 100 123 4567',
                'gender' => 'male',
                'date_of_birth' => '2004-06-15',
                'address' => 'Nasr City, Cairo, Egypt',
                'degree_level' => 'Bachelor',
                'status' => 'under_review',
                'payment_status' => 'waived_scholarship',
                'submitted_at' => now()->subDays(2),
                'admin_notes' => 'Berkas paspor dan ijazah telah lengkap, menunggu jadwal wawancara akademik.',
            ]
        );

        // Seed 3 sample uploaded documents
        $sampleDocs = [
            [
                'document_type' => 'high_school_certificate',
                'file_path' => 'documents/sample_high_school_transcript.pdf',
                'original_name' => 'Al-Azhar_High_School_Certificate.pdf',
                'file_size' => 1240,
                'is_verified' => true,
                'verification_status' => 'approved',
                'admin_note' => 'Ijazah terlegalisasi valid.',
            ],
            [
                'document_type' => 'passport',
                'file_path' => 'documents/sample_passport_scan.pdf',
                'original_name' => 'Passport_Ahmad_Al-Mansoor.pdf',
                'file_size' => 850,
                'is_verified' => true,
                'verification_status' => 'approved',
                'admin_note' => 'Masa berlaku paspor memenuhi syarat (lebih dari 24 bulan).',
            ],
            [
                'document_type' => 'photo',
                'file_path' => 'documents/sample_photo.jpg',
                'original_name' => 'Formal_Photo_4x6.jpg',
                'file_size' => 450,
                'is_verified' => false,
                'verification_status' => 'pending',
                'admin_note' => null,
            ],
        ];

        foreach ($sampleDocs as $doc) {
            ApplicationDocument::updateOrCreate(
                [
                    'application_id' => $app->id,
                    'document_type' => $doc['document_type'],
                ],
                $doc
            );
        }
    }
}
