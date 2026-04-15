<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleAttachment;
use App\Models\ArticleCategory;
use App\Models\ArticleComment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'LIMS',
                'name_en' => 'LIMS',
                'slug' => 'lims',
                'description' => 'Laboratory Information Management System',
                'description_en' => 'Laboratory Information Management System',
            ],
            [
                'name' => 'GxP & Compliance',
                'name_en' => 'GxP & Compliance',
                'slug' => 'gxp-compliance',
                'description' => 'Good Practice dan kepatuhan regulasi',
                'description_en' => 'Good Practice and regulatory compliance',
            ],
            [
                'name' => 'CSV & Validation',
                'name_en' => 'CSV & Validation',
                'slug' => 'csv-validation',
                'description' => 'Computer System Validation',
                'description_en' => 'Computer System Validation',
            ],
            [
                'name' => 'Industry Insights',
                'name_en' => 'Industry Insights',
                'slug' => 'industry-insights',
                'description' => 'Insight industri laboratorium dan farmasi',
                'description_en' => 'Pharmaceutical and laboratory industry insights',
            ],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $c = ArticleCategory::firstOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'name_en' => $cat['name_en'],
                    'description' => $cat['description'],
                    'description_en' => $cat['description_en'],
                ]
            );
            $updates = [];
            if ((string) ($c->name_en ?? '') === '' && (string) ($cat['name_en'] ?? '') !== '') {
                $updates['name_en'] = $cat['name_en'];
            }
            if ((string) ($c->description_en ?? '') === '' && (string) ($cat['description_en'] ?? '') !== '') {
                $updates['description_en'] = $cat['description_en'];
            }
            if (! empty($updates)) {
                $c->update($updates);
            }
            $categoryIds[$cat['slug']] = $c->id;
        }

        $imagePaths = ['assets/img/iconlogo.png', 'assets/img/mockup-3.png'];
        $categoryNameToSlug = [
            'LIMS' => 'lims',
            'GxP & Compliance' => 'gxp-compliance',
            'CSV & Validation' => 'csv-validation',
            'Industry Insights' => 'industry-insights',
        ];

        $idMessages = require lang_path('id/messages.php');
        $enMessages = require lang_path('en/messages.php');
        $idHardcoded = data_get($idMessages, 'articles_page.hardcoded', []);
        $enHardcoded = data_get($enMessages, 'articles_page.hardcoded', []);

        $articlesData = [];
        foreach ($idHardcoded as $key => $dataId) {
            if (! is_array($dataId) || empty($dataId['slug']) || empty($dataId['title']) || empty($dataId['body'])) {
                continue;
            }
            $dataEn = is_array($enHardcoded[$key] ?? null) ? $enHardcoded[$key] : [];
            $catName = (string) ($dataId['category'] ?? '');
            $catSlug = $categoryNameToSlug[$catName] ?? 'industry-insights';
            $articlesData[] = [
                'slug' => $dataId['slug'],
                'category' => $catSlug,
                'title' => $dataId['title'],
                'title_en' => $dataEn['title'] ?? null,
                'excerpt' => $dataId['excerpt'] ?? null,
                'excerpt_en' => $dataEn['excerpt'] ?? null,
                'body' => $dataId['body'],
                'body_en' => $dataEn['body'] ?? null,
                'attachments_count' => 1,
            ];
        }

        $articlesData[] = [
            'slug' => 'apa-itu-lims-dan-manfaatnya',
            'category' => 'lims',
            'title' => 'Apa itu LIMS dan manfaatnya',
            'title_en' => 'What is LIMS and what are its benefits?',
            'excerpt' => 'Penjelasan singkat tentang LIMS (Laboratory Information Management System) dan manfaatnya untuk efisiensi, traceability, serta compliance laboratorium.',
            'excerpt_en' => 'A short explanation of LIMS (Laboratory Information Management System) and its benefits for efficiency, traceability, and laboratory compliance.',
            'body' => "LIMS (Laboratory Information Management System) adalah sistem untuk mengelola data dan proses laboratorium, mulai dari penerimaan sampel, pengujian, hingga pelaporan hasil.\n\nManfaat utama LIMS:\n\n- Traceability end-to-end (chain of custody, audit trail)\n- Mengurangi kesalahan manual dan mempercepat workflow\n- Data terpusat untuk QC, stability, dan batch release\n- Mendukung integritas data (ALCOA+) dan kebutuhan GxP\n- Memudahkan pelaporan dan kesiapan audit\n\nUntuk memilih dan mengimplementasikan LIMS dengan sukses, pastikan kebutuhan pengguna (URS) jelas, lakukan validasi (CSV) bila diperlukan, serta siapkan training untuk user.",
            'body_en' => "LIMS (Laboratory Information Management System) is a system used to manage laboratory data and processes, from sample receipt and testing to reporting.\n\nKey benefits of a LIMS:\n\n- End-to-end traceability (chain of custody, audit trail)\n- Reduced manual errors and faster workflows\n- Centralized data for QC, stability, and batch release\n- Support for data integrity (ALCOA+) and GxP needs\n- Easier reporting and audit readiness\n\nTo implement LIMS successfully, define clear user requirements (URS), perform validation (CSV) when required, and prepare user training.",
            'attachments_count' => 1,
        ];

        $articlesData[] = [
            'slug' => 'perbedaan-lims-vs-excel',
            'category' => 'lims',
            'title' => 'Perbedaan LIMS vs Excel',
            'title_en' => 'LIMS vs Excel: What is the difference?',
            'excerpt' => 'Excel cocok untuk kebutuhan sederhana, tetapi LIMS dirancang untuk workflow terkontrol, audit trail, dan compliance. Ini ringkasannya.',
            'excerpt_en' => 'Excel works for simple use cases, but LIMS is built for controlled workflows, audit trails, and compliance. Here is the summary.',
            'body' => "Banyak laboratorium memulai dengan Excel untuk pencatatan. Namun ketika volume sampel meningkat dan audit semakin ketat, Excel sering menjadi bottleneck.\n\nPerbedaan utama LIMS vs Excel:\n\n- Kontrol akses & audit trail: LIMS menyediakan kontrol user, role, dan jejak perubahan yang lebih kuat\n- Workflow: LIMS dapat mengatur status sampel, approval, OOS/OOT, dan integrasi instrumen\n- Traceability: LIMS memudahkan pelacakan sampel, batch, reagent, serta chain of custody\n- Compliance: lebih siap untuk GxP dan integritas data (ALCOA+)\n- Skalabilitas: LIMS lebih stabil untuk data besar dan kebutuhan multi-site\n\nJika Excel masih dipakai, gunakan sebagai temporary solution dan lakukan assessment kebutuhan sebelum migrasi ke LIMS.",
            'body_en' => "Many laboratories start with Excel for recordkeeping. But as sample volume grows and audits become stricter, Excel often becomes a bottleneck.\n\nKey differences between LIMS and Excel:\n\n- Access control & audit trails: LIMS provides stronger user/role controls and change history\n- Workflow: LIMS manages sample statuses, approvals, OOS/OOT, and instrument integrations\n- Traceability: easier tracking for samples, batches, reagents, and chain of custody\n- Compliance: better alignment with GxP and data integrity (ALCOA+)\n- Scalability: more reliable for large datasets and multi-site operations\n\nIf you still use Excel, treat it as a temporary solution and perform a requirements assessment before migrating to LIMS.",
            'attachments_count' => 1,
        ];

        $articlesData[] = [
            'slug' => 'cara-memilih-lims-untuk-laboratorium',
            'category' => 'industry-insights',
            'title' => 'Cara memilih LIMS untuk laboratorium',
            'title_en' => 'How to choose a LIMS for your laboratory',
            'excerpt' => 'Panduan memilih vendor LIMS: mulai dari URS, demo, integrasi instrumen, sampai validasi dan biaya implementasi.',
            'excerpt_en' => 'A guide to selecting a LIMS vendor: from URS and demos to instrument integration, validation, and implementation cost.',
            'body' => "Memilih LIMS bukan hanya soal fitur, tetapi kecocokan dengan proses kerja, regulasi, dan kesiapan organisasi.\n\nChecklist memilih LIMS:\n\n1. Definisikan URS (User Requirements Specification) dan scope (QC, stability, micro, water lab, dsb.)\n2. Pastikan dukungan compliance: audit trail, e-signature, role-based access\n3. Evaluasi integrasi: instrumen (HPLC/GC), ERP, QMS, dan reporting\n4. Tanyakan strategi implementasi: konfigurasi, migrasi data, training, support\n5. Untuk industri teregulasi, siapkan rencana validasi (CSV) berbasis risiko\n6. Bandingkan total cost: lisensi, implementasi, maintenance, dan perubahan\n\nVendor yang baik biasanya mampu memberi roadmap implementasi, contoh dokumentasi, dan referensi proyek yang relevan.",
            'body_en' => "Choosing a LIMS is not only about features; it must fit your workflows, regulations, and organizational readiness.\n\nLIMS selection checklist:\n\n1. Define URS (User Requirements Specification) and scope (QC, stability, micro, water lab, etc.)\n2. Confirm compliance support: audit trails, e-signatures, role-based access\n3. Evaluate integrations: instruments (HPLC/GC), ERP, QMS, and reporting\n4. Ask about implementation approach: configuration, data migration, training, support\n5. For regulated industries, prepare a risk-based validation (CSV) plan\n6. Compare total cost: licenses, implementation, maintenance, and change requests\n\nA strong vendor can provide an implementation roadmap, sample documentation, and relevant project references.",
            'attachments_count' => 1,
        ];

        $articlesData[] = [
            'slug' => 'apa-itu-data-integrity-alcoa-plus',
            'category' => 'gxp-compliance',
            'title' => 'Apa itu data integrity (ALCOA+)',
            'title_en' => 'What is data integrity (ALCOA+)?',
            'excerpt' => 'ALCOA+ adalah prinsip integritas data untuk memastikan data laboratorium dapat dipercaya dan memenuhi kebutuhan audit.',
            'excerpt_en' => 'ALCOA+ is a data integrity principle set to ensure laboratory data is trustworthy and audit-ready.',
            'body' => "Data integrity adalah praktik untuk memastikan data lengkap, akurat, dan dapat dipercaya sepanjang siklus hidupnya. Dalam industri teregulasi, data integrity merupakan fokus utama auditor dan regulator.\n\nALCOA+ berarti:\n\n- Attributable: jelas siapa yang melakukan\n- Legible: terbaca dan permanen\n- Contemporaneous: dicatat saat kegiatan terjadi\n- Original: data asli atau true copy\n- Accurate: akurat dan konsisten\n- Complete: lengkap tanpa gap\n- Consistent: urutan peristiwa konsisten\n- Enduring: tersimpan selama masa retensi\n- Available: mudah diakses saat diperlukan\n\nSistem seperti LIMS membantu menerapkan ALCOA+ melalui kontrol akses, audit trail, workflow approval, dan pelaporan yang terstandar.",
            'body_en' => "Data integrity is the practice of ensuring data is complete, accurate, and trustworthy throughout its lifecycle. In regulated industries, data integrity is a key focus during audits and inspections.\n\nALCOA+ stands for:\n\n- Attributable: clear who performed the action\n- Legible: readable and permanent\n- Contemporaneous: recorded at the time of the activity\n- Original: original data or true copy\n- Accurate: accurate and consistent\n- Complete: complete without gaps\n- Consistent: consistent sequence of events\n- Enduring: stored for the retention period\n- Available: easily accessible when needed\n\nSystems like LIMS help implement ALCOA+ through access controls, audit trails, workflow approvals, and standardized reporting.",
            'attachments_count' => 1,
        ];

        Article::withoutEvents(function () use ($articlesData, $categoryIds, $imagePaths) {
            $publishedAt = now()->subDays(30);
            foreach ($articlesData as $data) {
                $slug = $data['slug'] ?? Str::slug((string) ($data['title'] ?? ''));
                $article = Article::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'article_category_id' => $categoryIds[$data['category']],
                        'title' => $data['title'],
                        'title_en' => $data['title_en'] ?? null,
                        'excerpt' => $data['excerpt'],
                        'excerpt_en' => $data['excerpt_en'] ?? null,
                        'body' => $data['body'],
                        'body_en' => $data['body_en'] ?? null,
                        'published_at' => $publishedAt,
                    ]
                );
                $updateFields = [];
                if ((string) ($article->title_en ?? '') === '' && (string) ($data['title_en'] ?? '') !== '') {
                    $updateFields['title_en'] = $data['title_en'];
                }
                if ((string) ($article->excerpt_en ?? '') === '' && (string) ($data['excerpt_en'] ?? '') !== '') {
                    $updateFields['excerpt_en'] = $data['excerpt_en'];
                }
                if ((string) ($article->body_en ?? '') === '' && (string) ($data['body_en'] ?? '') !== '') {
                    $updateFields['body_en'] = $data['body_en'];
                }
                if (! empty($updateFields)) {
                    $article->update($updateFields);
                }

                if ((int) ($article->likes_count ?? 0) <= 0) {
                    $seed = abs(crc32((string) $article->slug));
                    $article->likes_count = 8 + ($seed % 97);
                    $article->save();
                }

                if ($article->comments()->count() === 0) {
                    $seed = abs(crc32((string) $article->slug));
                    $baseDate = $article->published_at ? $article->published_at->copy() : now()->subDays(10);
                    $comments = [
                        [
                            'author_name' => 'Anonim',
                            'author_name_en' => 'Anonymous',
                            'body' => 'Artikelnya membantu. Bisa minta demo dan estimasi harga LIMS untuk kebutuhan lab kami?',
                            'body_en' => 'Helpful article. Can we request a demo and a pricing estimate for our lab use case?',
                        ],
                        [
                            'author_name' => 'Anonim '.(2 + ($seed % 3)),
                            'author_name_en' => 'Anonymous '.(2 + ($seed % 3)),
                            'body' => 'Penjelasannya jelas, terutama soal workflow dan audit trail. Terima kasih.',
                            'body_en' => 'Clear explanation, especially about workflows and audit trails. Thank you.',
                        ],
                        [
                            'author_name' => 'Anonim '.(5 + ($seed % 4)),
                            'author_name_en' => 'Anonymous '.(5 + ($seed % 4)),
                            'body' => 'Kalau untuk industri teregulasi, apakah wajib CSV? Ada contoh dokumen URS?',
                            'body_en' => 'For regulated industries, is CSV mandatory? Do you have a sample URS document?',
                        ],
                    ];
                    $take = 2 + ($seed % 2);
                    for ($i = 0; $i < $take; $i++) {
                        $createdAt = $baseDate->copy()->addDays(2 + $i)->addMinutes(($seed % 120) + ($i * 17));
                        ArticleComment::create([
                            'article_id' => $article->id,
                            'author_name' => $comments[$i]['author_name'],
                            'author_name_en' => $comments[$i]['author_name_en'],
                            'body' => $comments[$i]['body'],
                            'body_en' => $comments[$i]['body_en'],
                            'created_at' => $createdAt,
                            'updated_at' => $createdAt,
                        ]);
                    }
                }
                $publishedAt = $publishedAt->subDays(2);

                $count = $data['attachments_count'];
                if ($article->attachments()->count() > 0) {
                    continue;
                }
                for ($i = 0; $i < $count; $i++) {
                    $path = $imagePaths[$i % count($imagePaths)];
                    if (! array_key_exists($i, $imagePaths) && count($imagePaths) === 2) {
                        $path = $imagePaths[$i % 2];
                    }
                    ArticleAttachment::create([
                        'article_id' => $article->id,
                        'path' => $path,
                        'original_name' => 'attachment-'.($i + 1).'.png',
                        'type' => 'image',
                        'sort_order' => $i,
                    ]);
                }
            }
        });
    }
}
