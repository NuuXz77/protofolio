<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\SiteSetting;
use App\Support\LocalizedContent;
use Illuminate\Database\Seeder;

class PortfolioCmsI18nSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['key' => 'seo'],
            [
                'value' => [
                    'title' => LocalizedContent::pack('Wisnu.dev | Pengembang Web Fullstack', 'Wisnu.dev | Pengembang Web Fullstack'),
                    'description' => LocalizedContent::pack(
                        'Portofolio dan website CMS untuk layanan pengembangan web fullstack.',
                        'Portofolio dan website CMS untuk layanan pengembangan web fullstack.'
                    ),
                    'keywords' => LocalizedContent::pack(
                        'pengembang web fullstack, pengembang laravel, engineer devops, portofolio',
                        'pengembang web fullstack, pengembang laravel, engineer devops, portofolio'
                    ),
                ],
                'type' => 'json',
            ]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'navbar'],
            [
                'value' => [
                    'logo_text' => LocalizedContent::pack('Wisnu.dev', 'Wisnu.dev'),
                    'brand_mode' => 'text',
                    'brand_logo_type' => 'image',
                    'brand_logo_icon' => 'sparkles',
                    'brand_logo_image' => null,
                    'cta_text' => LocalizedContent::pack('Hubungi Saya', 'Hubungi Saya'),
                    'cta_link' => '#contact',
                ],
                'type' => 'json',
            ]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'hero'],
            [
                'value' => [
                    'headline' => LocalizedContent::pack(
                        'Teknisi Service HP, Laptop, dan Komputer',
                        'Teknisi Service HP, Laptop, dan Komputer'
                    ),
                    'subheadline' => LocalizedContent::pack(
                        'Fokus utama saya adalah service perangkat, lalu pengembangan web sebagai keahlian pendukung.',
                        'Fokus utama saya adalah service perangkat, lalu pengembangan web sebagai keahlian pendukung.'
                    ),
                    'roles' => [
                        'id' => ['Teknisi Service HP/Laptop/Komputer', 'Pengembang Web', 'Engineer DevOps', 'Dukungan IT'],
                        'en' => ['Teknisi Service HP/Laptop/Komputer', 'Pengembang Web', 'Engineer DevOps', 'Dukungan IT'],
                    ],
                    'primary_cta_text' => LocalizedContent::pack('Lihat Proyek', 'Lihat Proyek'),
                    'primary_cta_link' => '#projects',
                    'secondary_cta_text' => LocalizedContent::pack('Unduh CV', 'Unduh CV'),
                    'secondary_cta_link' => '#',
                    'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=1200&q=80',
                    'secondary_cta_file' => null,
                ],
                'type' => 'json',
            ]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'about'],
            [
                'value' => [
                    'profile_image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=80',
                    'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=80',
                    'title' => LocalizedContent::pack(
                        'Dari bisnis digital ke engineering produk yang berdampak',
                        'Dari bisnis digital ke engineering produk yang berdampak'
                    ),
                    'description' => LocalizedContent::pack(
                        '<p>Perjalanan saya berawal dari bisnis produk digital, lalu berkembang ke pengembangan web aplikasi dan deployment produksi.</p>',
                        '<p>Perjalanan saya berawal dari bisnis produk digital, lalu berkembang ke pengembangan web aplikasi dan deployment produksi.</p>'
                    ),
                    'stats' => [
                        'id' => [
                            ['label' => 'Proyek Terdeliver', 'value' => '7+'],
                            ['label' => 'Pengalaman', 'value' => '5 Tahun'],
                            ['label' => 'Penguasaan Teknologi', 'value' => 'Multi Stack'],
                        ],
                        'en' => [
                            ['label' => 'Proyek Terdeliver', 'value' => '7+'],
                            ['label' => 'Pengalaman', 'value' => '5 Tahun'],
                            ['label' => 'Penguasaan Teknologi', 'value' => 'Multi Stack'],
                        ],
                    ],
                ],
                'type' => 'json',
            ]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'contact_info'],
            [
                'value' => [
                    'email' => 'wisnu.dev@example.com',
                    'whatsapp' => '+62 812-3456-7890',
                    'linkedin' => 'https://www.linkedin.com',
                    'github' => 'https://github.com',
                    'contact_badge' => LocalizedContent::pack('Kontak', 'Kontak'),
                    'contact_title' => LocalizedContent::pack(
                        'Mari bangun sesuatu yang bermakna',
                        'Mari bangun sesuatu yang bermakna'
                    ),
                    'contact_description' => LocalizedContent::pack(
                        'Terbuka untuk freelance dan kolaborasi jangka panjang. Hubungi kapan saja.',
                        'Terbuka untuk freelance dan kolaborasi jangka panjang. Hubungi kapan saja.'
                    ),
                    'form_title' => LocalizedContent::pack('Kirim Pesan', 'Kirim Pesan'),
                    'submit_text' => LocalizedContent::pack('Kirim Pesan', 'Kirim Pesan'),
                ],
                'type' => 'json',
            ]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'footer'],
            [
                'value' => [
                    'tagline' => LocalizedContent::pack('Terbuka untuk freelance & kolaborasi', 'Open for freelance & collaboration'),
                    'copyright' => LocalizedContent::pack('Dirancang dengan presisi.', 'Dirancang dengan presisi.'),
                    'cta' => LocalizedContent::pack('Siap bantu proyek digital Anda', 'Siap bantu proyek digital Anda'),
                    'socials' => [
                        [
                            'label' => LocalizedContent::pack('GitHub', 'GitHub'),
                            'link' => 'https://github.com',
                            'icon' => 'brand-github',
                        ],
                        [
                            'label' => LocalizedContent::pack('LinkedIn', 'LinkedIn'),
                            'link' => 'https://www.linkedin.com',
                            'icon' => 'brand-linkedin',
                        ],
                        [
                            'label' => LocalizedContent::pack('Email', 'Email'),
                            'link' => 'mailto:wisnu.dev@example.com',
                            'icon' => 'mail',
                        ],
                    ],
                ],
                'type' => 'json',
            ]
        );

        SiteSetting::query()->updateOrCreate(
            ['key' => 'landing_sections'],
            [
                'value' => [
                    'about_badge' => LocalizedContent::pack('Tentang Saya', 'About Me'),
                    'skills_badge' => LocalizedContent::pack('Keahlian', 'Keahlian'),
                    'skills_title' => LocalizedContent::pack(
                        'Tumpukan teknologi yang saya gunakan untuk membangun produk andal',
                        'Tumpukan teknologi yang saya gunakan untuk membangun produk andal'
                    ),
                    'projects_badge' => LocalizedContent::pack('Proyek', 'Proyek'),
                    'projects_title' => LocalizedContent::pack(
                        'Pilihan karya lintas produk dan sistem',
                        'Pilihan karya lintas produk dan sistem'
                    ),
                    'featured_badge' => LocalizedContent::pack('Unggulan', 'Unggulan'),
                    'featured_title' => LocalizedContent::pack('Proyek yang ditonjolkan', 'Proyek yang ditonjolkan'),
                    'journal_badge' => LocalizedContent::pack('Jurnal', 'Jurnal'),
                    'journal_title' => LocalizedContent::pack('Catatan dan artikel terbaru', 'Catatan dan artikel terbaru'),
                    'journey_badge' => LocalizedContent::pack('Perjalanan', 'Perjalanan'),
                    'journey_title' => LocalizedContent::pack('Pendidikan & Pengalaman', 'Pendidikan & Pengalaman'),
                    'education_badge' => LocalizedContent::pack('Pendidikan', 'Pendidikan'),
                    'education_title' => LocalizedContent::pack('Riwayat Pendidikan', 'Riwayat Pendidikan'),
                    'experience_badge' => LocalizedContent::pack('Pengalaman', 'Pengalaman'),
                    'experience_title' => LocalizedContent::pack(
                        'Milestone dari bisnis ke engineering',
                        'Milestone dari bisnis ke engineering'
                    ),
                    'services_badge' => LocalizedContent::pack('Layanan', 'Layanan'),
                    'services_title' => LocalizedContent::pack('Cara saya membantu bisnis Anda', 'Cara saya membantu bisnis Anda'),
                    'service_results_badge' => LocalizedContent::pack('Hasil Service', 'Hasil Service'),
                    'service_results_title' => LocalizedContent::pack('Dokumentasi Pengerjaan Service', 'Dokumentasi Pengerjaan Service'),
                    'testimonials_badge' => LocalizedContent::pack('Testimoni', 'Testimoni'),
                    'testimonials_title' => LocalizedContent::pack('Apa kata klien', 'Apa kata klien'),
                ],
                'type' => 'json',
            ]
        );

        $menus = [
            ['label_id' => 'Beranda', 'label_en' => 'Beranda', 'href' => '#home', 'sort_order' => 1],
            ['label_id' => 'Tentang', 'label_en' => 'Tentang', 'href' => '#about', 'sort_order' => 2],
            ['label_id' => 'Pendidikan', 'label_en' => 'Pendidikan', 'href' => '#education', 'sort_order' => 3],
            ['label_id' => 'Keahlian', 'label_en' => 'Keahlian', 'href' => '#skills', 'sort_order' => 4],
            ['label_id' => 'Proyek', 'label_en' => 'Proyek', 'href' => '#projects', 'sort_order' => 5],
            ['label_id' => 'Hasil Service', 'label_en' => 'Hasil Service', 'href' => '#service-results', 'sort_order' => 6],
            ['label_id' => 'Pengalaman', 'label_en' => 'Pengalaman', 'href' => '#experience', 'sort_order' => 7],
            ['label_id' => 'Jurnal', 'label_en' => 'Jurnal', 'href' => '/journal', 'sort_order' => 8],
            ['label_id' => 'Kontak', 'label_en' => 'Kontak', 'href' => '#contact', 'sort_order' => 9],
        ];

        foreach ($menus as $menu) {
            MenuItem::query()->updateOrCreate(
                ['href' => $menu['href']],
                [
                    'label' => json_encode(
                        LocalizedContent::pack($menu['label_id'], $menu['label_en']),
                        JSON_UNESCAPED_UNICODE
                    ),
                    'sort_order' => $menu['sort_order'],
                    'is_visible' => true,
                ]
            );
        }
    }
}
