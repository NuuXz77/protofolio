<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\MenuItem;
use App\Models\PortfolioCategory;
use App\Models\Project;
use App\Models\ServiceResult;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\Testimonial;
use App\Models\Experience;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@wisnu.dev'],
            [
                'name' => 'Wisnu Admin',
                'role' => 'admin',
                'password' => 'password',
            ]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'seo'],
            ['value' => [
                'title' => 'Wisnu.dev | Pengembang Web Fullstack',
                'description' => 'Website portofolio dan CMS untuk layanan pengembangan web fullstack.',
            ]]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'navbar'],
            ['value' => [
                'logo_text' => 'Wisnu.dev',
                'cta_text' => 'Hubungi Saya',
                'cta_link' => '#contact',
            ]]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'hero'],
            ['value' => [
                'headline' => 'Teknisi Service HP, Laptop, dan Komputer',
                'subheadline' => 'Fokus utama saya adalah service perangkat, lalu pengembangan web sebagai keahlian pendukung.',
                'roles' => ['Teknisi Service HP/Laptop/Komputer', 'Pengembang Web', 'Engineer DevOps', 'Dukungan IT'],
                'primary_cta_text' => 'Lihat Proyek',
                'primary_cta_link' => '#projects',
                'secondary_cta_text' => 'Unduh CV',
                'secondary_cta_link' => '#',
                'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=1200&q=80',
            ]]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'about'],
            ['value' => [
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=80',
                'title' => 'Dari bisnis digital ke engineering produk yang berdampak',
                'description' => '<p>Perjalanan saya dimulai dari bisnis produk digital, lalu berkembang ke pengembangan aplikasi web dan pengelolaan deployment produksi.</p><p>Saya telah mengerjakan beberapa aplikasi web, merancang layanan backend, dan menangani alur rilis ke server.</p>',
                'stats' => [
                    ['label' => 'Proyek Terdeliver', 'value' => '7+'],
                    ['label' => 'Pengalaman', 'value' => '5 Tahun'],
                    ['label' => 'Penguasaan Teknologi', 'value' => 'Multi Stack'],
                ],
            ]]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'contact_info'],
            ['value' => [
                'email' => 'wisnu.dev@example.com',
                'whatsapp' => '+62 812-3456-7890',
                'linkedin' => 'https://www.linkedin.com',
                'github' => 'https://github.com',
            ]]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'footer'],
            ['value' => [
                'tagline' => 'Terbuka untuk freelance & kolaborasi',
                'copyright' => 'Dibuat dengan presisi.',
                'cta' => 'Terbuka untuk freelance & kolaborasi',
                'socials' => [
                    ['label' => 'GitHub', 'link' => 'https://github.com'],
                    ['label' => 'LinkedIn', 'link' => 'https://www.linkedin.com'],
                    ['label' => 'Email', 'link' => 'mailto:wisnu.dev@example.com'],
                ],
            ]]
        );

        foreach ([
            ['label' => 'Beranda', 'href' => '#home', 'sort_order' => 1],
            ['label' => 'Tentang', 'href' => '#about', 'sort_order' => 2],
            ['label' => 'Keahlian', 'href' => '#skills', 'sort_order' => 3],
            ['label' => 'Proyek', 'href' => '#projects', 'sort_order' => 4],
            ['label' => 'Hasil Service', 'href' => '#service-results', 'sort_order' => 5],
            ['label' => 'Pengalaman', 'href' => '#experience', 'sort_order' => 6],
            ['label' => 'Jurnal', 'href' => '/journal', 'sort_order' => 7],
            ['label' => 'Kontak', 'href' => '#contact', 'sort_order' => 8],
        ] as $menu) {
            MenuItem::query()->updateOrCreate(
                ['label' => $menu['label']],
                $menu + ['is_visible' => true]
            );
        }

        foreach ([
            [
                'slug' => 'perbaikan-iphone-mati-total',
                'title' => 'Perbaikan iPhone Mati Total',
                'device_name' => 'iPhone XR',
                'device_type' => 'HP',
                'issue' => 'Perangkat tidak mau menyala dan tidak merespons saat di-charge.',
                'solution' => 'Pemeriksaan jalur power, pembersihan konektor, dan penggantian komponen pendukung pada bagian power.',
                'before_image_path' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=1200&q=80',
                'after_image_path' => 'https://images.unsplash.com/photo-1512499617640-c2f999098c9d?auto=format&fit=crop&w=1200&q=80',
                'completed_at' => now()->subDays(5),
                'notes' => 'Unit kembali normal dan sudah dilakukan uji charge.',
                'sort_order' => 1,
            ],
            [
                'slug' => 'service-laptop-overheat',
                'title' => 'Service Laptop Overheat',
                'device_name' => 'Asus VivoBook',
                'device_type' => 'Laptop',
                'issue' => 'Laptop cepat panas dan performa menurun saat dipakai kerja berat.',
                'solution' => 'Pembersihan debu internal, penggantian thermal paste, dan pengecekan kipas pendingin.',
                'before_image_path' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=1200&q=80',
                'after_image_path' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1200&q=80',
                'completed_at' => now()->subDays(3),
                'notes' => 'Suhu turun stabil setelah perawatan.',
                'sort_order' => 2,
            ],
        ] as $serviceResult) {
            ServiceResult::query()->updateOrCreate(
                ['title' => $serviceResult['title']],
                $serviceResult + ['is_visible' => true]
            );
        }

        $journalCategories = [
            ['name' => 'Engineering', 'slug' => 'engineering', 'description' => 'Catatan teknis dan wawasan arsitektur.'],
            ['name' => 'DevOps', 'slug' => 'devops', 'description' => 'Perjalanan deployment dan infrastruktur.'],
            ['name' => 'Catatan Harian', 'slug' => 'daily-log', 'description' => 'Progress harian dan catatan kerja.'],
        ];

        foreach ($journalCategories as $categoryData) {
            ArticleCategory::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }

        foreach ([
            ['name' => 'Next.js', 'category' => 'Frontend', 'level' => 92, 'icon' => 'layout-template', 'sort_order' => 1],
            ['name' => 'React', 'category' => 'Frontend', 'level' => 90, 'icon' => 'component', 'sort_order' => 2],
            ['name' => 'Laravel', 'category' => 'Backend', 'level' => 95, 'icon' => 'server-cog', 'sort_order' => 3],
            ['name' => 'MySQL', 'category' => 'Database', 'level' => 90, 'icon' => 'database', 'sort_order' => 4],
            ['name' => 'Docker', 'category' => 'DevOps', 'level' => 86, 'icon' => 'container', 'sort_order' => 5],
            ['name' => 'Teknisi Service HP/Laptop/Komputer', 'category' => 'Teknisi', 'level' => 88, 'icon' => 'wrench', 'sort_order' => 6],
        ] as $skill) {
            Skill::query()->updateOrCreate(
                ['name' => $skill['name']],
                $skill + ['is_visible' => true]
            );
        }

        $projectCategories = [
            ['name' => 'Sistem HR & Absensi', 'slug' => 'hr-attendance', 'description' => 'Absensi, manajemen karyawan, dan alur cuti.', 'sort_order' => 1],
            ['name' => 'Sistem Manajemen Pendidikan', 'slug' => 'education-management', 'description' => 'Sistem ketertiban siswa dan informasi akademik.', 'sort_order' => 2],
            ['name' => 'Sistem Produksi & POS', 'slug' => 'production-pos', 'description' => 'Produksi, inventori, dan kasir.', 'sort_order' => 3],
            ['name' => 'Website Company Profile', 'slug' => 'company-profile', 'description' => 'Website perusahaan dan manajemen konten.', 'sort_order' => 4],
            ['name' => 'Platform Rental & Booking', 'slug' => 'rental-booking', 'description' => 'Transaksi sewa, booking, dan pembayaran.', 'sort_order' => 5],
        ];

        $projectCategoryMap = [];

        foreach ($projectCategories as $category) {
            $model = PortfolioCategory::query()->updateOrCreate(
                ['type' => 'project', 'slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'sort_order' => $category['sort_order'],
                    'is_visible' => true,
                ]
            );

            $projectCategoryMap[$category['slug']] = $model;
        }

        foreach ([
            [
                'title' => 'Kusen (Kudu Absen)',
                'category_slug' => 'hr-attendance',
                'description' => 'Platform absensi digital dengan face recognition, validasi lokasi, alur pengajuan cuti, dan manajemen karyawan berdasarkan divisi serta jabatan.',
                'tech_stack' => ['Laravel', 'Tailwind CSS', 'Livewire', 'DaisyUI', 'PHP 8.2'],
                'demo_link' => '#',
                'github_link' => '#',
                'is_featured' => true,
                'sort_order' => 1,
                'image_path' => 'https://picsum.photos/seed/kusen-pplg/1200/800',
            ],
            [
                'title' => 'Siska (Sistem Informasi Ketertiban Siswa)',
                'category_slug' => 'education-management',
                'description' => 'Sistem manajemen ketertiban siswa dengan akses multi-role, pencatatan pelanggaran via barcode/manual, penilaian kelas, dan laporan siap ekspor.',
                'tech_stack' => ['Laravel', 'Tailwind CSS', 'Livewire', 'DaisyUI', 'PHP 8.2'],
                'demo_link' => '#',
                'github_link' => '#',
                'is_featured' => true,
                'sort_order' => 2,
                'image_path' => 'https://picsum.photos/seed/siska-pplg/1200/800',
            ],
            [
                'title' => 'Rosemary',
                'category_slug' => 'production-pos',
                'description' => 'Platform terintegrasi untuk perencanaan produksi, pergerakan stok, transaksi kasir POS, pembelian, dan pencatatan waste dengan kontrol berbasis role.',
                'tech_stack' => ['Laravel 12', 'Livewire 3', 'Tailwind CSS 4', 'DaisyUI 5', 'MySQL', 'ApexCharts', 'Spatie Permission'],
                'demo_link' => '#',
                'github_link' => '#',
                'is_featured' => true,
                'sort_order' => 3,
                'image_path' => 'https://picsum.photos/seed/rosemary-pplg/1200/800',
            ],
            [
                'title' => 'Compro TMS',
                'category_slug' => 'company-profile',
                'description' => 'Website company profile dinamis dengan CMS terpusat, dukungan chatbot, publikasi lowongan, dan dashboard analitik admin untuk operasional konten.',
                'tech_stack' => ['Laravel 10', 'Tailwind CSS', 'Vite', 'AdminLTE 3', 'Chart.js', 'MySQL'],
                'demo_link' => '#',
                'github_link' => '#',
                'is_featured' => false,
                'sort_order' => 4,
                'image_path' => 'https://picsum.photos/seed/compro-tms/1200/800',
            ],
            [
                'title' => 'Sewa Motor (UJIKOM)',
                'category_slug' => 'rental-booking',
                'description' => 'Aplikasi web sewa motor dengan alur booking, proses pembayaran, manajemen pengembalian, dashboard berbasis role, dan laporan bagi hasil.',
                'tech_stack' => ['Laravel 12', 'Livewire 3', 'Volt', 'Tailwind CSS 4', 'DaisyUI 5', 'Mary UI', 'MySQL'],
                'demo_link' => '#',
                'github_link' => '#',
                'is_featured' => true,
                'sort_order' => 5,
                'image_path' => 'https://picsum.photos/seed/sewa-motor-ujikom/1200/800',
            ],
        ] as $project) {
            $category = $projectCategoryMap[$project['category_slug']] ?? null;

            Project::query()->updateOrCreate(
                ['title' => $project['title']],
                [
                    'slug' => Str::slug($project['title']),
                    'description' => $project['description'],
                    'tech_stack' => $project['tech_stack'],
                    'image_path' => $project['image_path'],
                    'demo_link' => $project['demo_link'],
                    'github_link' => $project['github_link'],
                    'category' => $category?->slug ?? $project['category_slug'],
                    'category_id' => $category?->id,
                    'is_featured' => $project['is_featured'],
                    'is_visible' => true,
                    'sort_order' => $project['sort_order'],
                ]
            );
        }

        $engineeringCategory = ArticleCategory::query()->where('slug', 'engineering')->first();
        $devopsCategory = ArticleCategory::query()->where('slug', 'devops')->first();
        $dailyCategory = ArticleCategory::query()->where('slug', 'daily-log')->first();

        foreach ([
            [
                'title' => 'Designing a Scalable Laravel Module Structure',
                'slug' => 'designing-a-scalable-laravel-module-structure',
                'excerpt' => 'How I keep a large CMS codebase maintainable with modular Livewire and reusable components.',
                'content' => '<h2>Context</h2><p>As the codebase grows, one of the biggest risks is placing too many responsibilities in a single component.</p><h2>Approach</h2><p>I split each CMS domain into focused Livewire components and shared UI components for consistency.</p><pre><code class="language-php">return view(\'admin.cms.journal.articles-manager\');</code></pre>',
                'tags' => ['laravel', 'livewire', 'architecture'],
                'status' => 'published',
                'visibility' => 'public',
                'published_at' => now()->subDays(6),
                'author_name' => 'Wisnu Admin',
                'read_time' => 4,
                'category_id' => $engineeringCategory?->id,
            ],
            [
                'title' => 'Practical CI/CD Checklist for Portfolio Projects',
                'slug' => 'practical-ci-cd-checklist-for-portfolio-projects',
                'excerpt' => 'A practical deployment checklist to reduce regressions and speed up release confidence.',
                'content' => '<h2>Deployment Flow</h2><p>Small projects still need guardrails: lint, tests, migration checks, and health probes.</p><ul><li>Run tests</li><li>Build assets</li><li>Smoke test key routes</li></ul>',
                'tags' => ['devops', 'ci-cd', 'deployment'],
                'status' => 'published',
                'visibility' => 'public',
                'published_at' => now()->subDays(3),
                'author_name' => 'Wisnu Admin',
                'read_time' => 3,
                'category_id' => $devopsCategory?->id,
            ],
            [
                'title' => 'Internal Notes: Private Delivery Plan',
                'slug' => 'internal-notes-private-delivery-plan',
                'excerpt' => 'Private planning notes for upcoming implementation milestones.',
                'content' => '<h2>Private Notes</h2><p>This content is intended for private preview only.</p><p>Use the generated tokenized URL for controlled access.</p>',
                'tags' => ['private', 'planning'],
                'status' => 'published',
                'visibility' => 'private',
                'published_at' => now()->subDay(),
                'author_name' => 'Wisnu Admin',
                'read_time' => 2,
                'access_token' => Str::random(40),
                'category_id' => $dailyCategory?->id,
            ],
        ] as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article + [
                    'thumbnail_path' => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1200&q=80',
                    'content' => $article['content'],
                    'view_count' => 0,
                ]
            );
        }

        foreach ([
            ['title' => 'Pengembangan Web', 'description' => 'Aplikasi web custom yang scalable dari konsep sampai deployment.', 'icon' => 'code-xml', 'sort_order' => 1],
            ['title' => 'Pengembangan API', 'description' => 'Arsitektur API yang aman untuk integrasi dan dashboard.', 'icon' => 'waypoints', 'sort_order' => 2],
            ['title' => 'Deployment & DevOps', 'description' => 'Deployment yang siap otomatis dan optimasi infrastruktur.', 'icon' => 'rocket', 'sort_order' => 3],
            ['title' => 'Dukungan IT', 'description' => 'Troubleshooting dan dukungan operasional yang andal.', 'icon' => 'shield-check', 'sort_order' => 4],
        ] as $service) {
            Service::query()->updateOrCreate(
                ['title' => $service['title']],
                $service + ['is_visible' => true]
            );
        }

        foreach ([
            ['year' => '2024 - Sekarang', 'role' => 'Pengembang Web (Proyek)', 'company' => 'Freelance', 'description' => 'Membangun aplikasi web production-grade dengan Laravel dan stack frontend modern.', 'sort_order' => 1],
            ['year' => '2022 - Sekarang', 'role' => 'DevOps & Deployment', 'company' => 'Freelance', 'description' => 'Mengelola pipeline CI/CD, provisioning server, dan deployment produksi.', 'sort_order' => 2],
            ['year' => '2019 - Sekarang', 'role' => 'Penjual Produk Digital', 'company' => 'Mandiri', 'description' => 'Menjalankan bisnis produk digital dengan perbaikan produk berbasis data.', 'sort_order' => 3],
        ] as $experience) {
            Experience::query()->updateOrCreate(
                ['role' => $experience['role']],
                $experience + ['is_visible' => true]
            );
        }

        foreach ([
            ['name' => 'Arif Nugraha', 'role' => 'Founder Startup', 'message' => 'Arsitekturnya rapi dan pengerjaannya sangat baik.', 'sort_order' => 1],
            ['name' => 'Dina Prameswari', 'role' => 'Manajer Operasional', 'message' => 'Proses deployment kami jadi lebih terstruktur dan stabil.', 'sort_order' => 2],
        ] as $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial + ['is_visible' => true]
            );
        }

        // Keep multilingual CMS defaults aligned with the latest dynamic schema.
        $this->call(PortfolioCmsI18nSeeder::class);
    }
}
