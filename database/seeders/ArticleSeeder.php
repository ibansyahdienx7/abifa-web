<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleAttachment;
use App\Models\ArticleCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'LIMS', 'slug' => 'lims', 'description' => 'Laboratory Information Management System'],
            ['name' => 'GxP & Compliance', 'slug' => 'gxp-compliance', 'description' => 'Good Practice and regulatory compliance'],
            ['name' => 'CSV & Validation', 'slug' => 'csv-validation', 'description' => 'Computer System Validation'],
            ['name' => 'Industry Insights', 'slug' => 'industry-insights', 'description' => 'Pharmaceutical and laboratory industry'],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $c = ArticleCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
            $categoryIds[$cat['slug']] = $c->id;
        }

        $imagePaths = ['assets/img/iconlogo.png', 'assets/img/mockup-3.png'];
        $articlesData = [
            [
                'category' => 'lims',
                'title' => 'Understanding LIMS: Benefits for Modern Laboratories',
                'excerpt' => 'A comprehensive guide to how Laboratory Information Management Systems streamline workflows, ensure data integrity, and support compliance in regulated environments.',
                'body' => "Laboratory Information Management Systems (LIMS) have become essential for laboratories that need to manage samples, results, and compliance in one integrated platform.\n\nKey benefits include:\n\n- Centralized data management and traceability\n- Automated workflows reducing human error\n- Support for 21 CFR Part 11 and EU GMP Annex 11\n- Integration with instruments and ERP systems\n- Real-time reporting and dashboards\n\nImplementing a LIMS requires careful planning, validation (CSV), and change management. Partnering with experienced consultants helps ensure a smooth go-live and long-term success.",
                'attachments_count' => 2,
            ],
            [
                'category' => 'gxp-compliance',
                'title' => 'GxP Compliance in Pharmaceutical Manufacturing',
                'excerpt' => 'Explore the fundamentals of Good Manufacturing Practice (GMP), Good Distribution Practice (GDP), and how they apply to pharmaceutical and biotech operations.',
                'body' => "GxP refers to a set of regulations and guidelines that ensure products are safe, consistent, and of high quality. In pharmaceutical manufacturing, GMP (Good Manufacturing Practice) is the cornerstone.\n\nCritical areas include:\n\n- Documented procedures and training\n- Equipment qualification (IQ/OQ/PQ)\n- Change control and deviation management\n- Data integrity (ALCOA+)\n- Supplier and audit management\n\nRegular internal and external audits help maintain compliance. Our team supports clients with gap assessments, remediation, and ongoing compliance strategy.",
                'attachments_count' => 1,
            ],
            [
                'category' => 'csv-validation',
                'title' => 'Computer System Validation (CSV) Best Practices',
                'excerpt' => 'Best practices for validating computerized systems in regulated environments, from risk assessment to UAT and ongoing monitoring.',
                'body' => "Computer System Validation (CSV) is required by FDA 21 CFR Part 11 and EU GMP Annex 11 when using electronic records and signatures.\n\nA typical CSV lifecycle includes:\n\n1. Validation Plan and Risk Assessment\n2. User Requirements Specification (URS)\n3. Design and Configuration\n4. Installation Qualification (IQ)\n5. Operational Qualification (OQ)\n6. Performance Qualification (PQ)\n7. User Acceptance Testing (UAT)\n8. Go-Live and Periodic Review\n\nRisk-based validation focuses effort where it matters most. We help clients define pragmatic validation strategies that meet regulatory expectations without unnecessary overhead.",
                'attachments_count' => 3,
            ],
            [
                'category' => 'industry-insights',
                'title' => 'Trends in Pharmaceutical Quality Management',
                'excerpt' => 'An overview of current trends in quality management systems, digital transformation, and continuous improvement in the pharmaceutical sector.',
                'body' => "The pharmaceutical industry is evolving with digitalization, quality culture, and integrated QMS approaches.\n\nTrends we see:\n\n- Cloud-based QMS and LIMS adoption\n- Data analytics and real-time monitoring\n- Stronger focus on quality culture and training\n- Integration of QMS with manufacturing and supply chain\n- Regulatory emphasis on data integrity and lifecycle management\n\nStaying ahead requires investment in both technology and people. We support organizations in selecting and implementing solutions that align with these trends.",
                'attachments_count' => 2,
            ],
            [
                'category' => 'lims',
                'title' => 'Sample Management in LIMS: From Receipt to Disposal',
                'excerpt' => 'How LIMS supports the complete sample lifecycle, including tracking, storage, testing, and disposal in compliance with SOPs.',
                'body' => "Sample management is at the heart of laboratory operations. A well-configured LIMS ensures every sample is traceable from receipt to final disposition.\n\nKey capabilities:\n\n- Barcode/RFID labeling and scanning\n- Chain of custody and location tracking\n- Storage management (freezers, stability chambers)\n- Test scheduling and result entry\n- Retention and disposal workflows\n\nProper sample management reduces mix-ups, supports investigations, and satisfies regulatory requirements. We help design and implement sample workflows that fit your lab's size and complexity.",
                'attachments_count' => 1,
            ],
            [
                'category' => 'gxp-compliance',
                'title' => 'Data Integrity: ALCOA+ Principles Explained',
                'excerpt' => 'A practical guide to ALCOA+ (Attributable, Legible, Contemporaneous, Original, Accurate, plus Complete, Consistent, Enduring, Available) in daily operations.',
                'body' => "Data integrity is a top priority for regulators. ALCOA+ provides a framework for ensuring data is reliable and trustworthy.\n\nALCOA+ means:\n\n- Attributable: who performed the action\n- Legible: readable and permanent\n- Contemporaneous: recorded at the time of the activity\n- Original: first capture or true copy\n- Accurate: correct and consistent\n- Complete: no gaps\n- Consistent: sequence of events\n- Enduring: stored for the retention period\n- Available: accessible when needed\n\nImplementing ALCOA+ involves procedures, training, and system design. We assist with gap assessments and remediation plans.",
                'attachments_count' => 2,
            ],
            [
                'category' => 'csv-validation',
                'title' => 'IQ OQ PQ: Qualification of Laboratory Equipment',
                'excerpt' => 'Understanding Installation, Operational, and Performance Qualification for laboratory instruments and systems.',
                'body' => "Equipment qualification ensures that instruments and systems are correctly installed, operate as intended, and perform consistently for their intended use.\n\nIQ (Installation Qualification): Verifies correct installation, environment, and documentation.\n\nOQ (Operational Qualification): Verifies that the equipment operates according to specifications across defined ranges.\n\nPQ (Performance Qualification): Verifies that the equipment performs as required in routine use with actual samples and methods.\n\nDocumentation should be clear, traceable, and aligned with risk. We support qualification protocols and execution for a wide range of laboratory equipment.",
                'attachments_count' => 3,
            ],
            [
                'category' => 'industry-insights',
                'title' => 'Biopharmaceutical Manufacturing: Quality Considerations',
                'excerpt' => 'Specific quality and compliance considerations for biopharmaceutical and biologics manufacturing.',
                'body' => "Biopharmaceutical manufacturing involves living cells and complex processes. Quality systems must address variability, aseptic processing, and traceability.\n\nConsiderations include:\n\n- Cell bank qualification and stability\n- Process validation and control strategies\n- Contamination control and monitoring\n- Single-use systems and validation\n- Supply chain and cold chain\n\nRegulatory expectations continue to evolve. We help biopharma clients navigate GMP and validation requirements for both clinical and commercial production.",
                'attachments_count' => 1,
            ],
            [
                'category' => 'lims',
                'title' => 'LIMS Integration with ERP and Instruments',
                'excerpt' => 'How to integrate LIMS with ERP, instruments, and other systems to create a connected laboratory and business workflow.',
                'body' => "Integration is key to getting full value from a LIMS. Connected systems reduce manual entry, improve data flow, and support real-time decisions.\n\nCommon integrations:\n\n- ERP: Purchase orders, materials, batch records\n- Instruments: Direct data capture (SDMS), bidirectional control\n- ELN: Electronic lab notebook linkage\n- DMS: Document management\n- CMMS: Maintenance and calibration\n\nIntegration projects require clear interfaces, validation, and change control. We support interface design, testing, and ongoing support.",
                'attachments_count' => 2,
            ],
            [
                'category' => 'gxp-compliance',
                'title' => 'Preparing for FDA and EMA Inspections',
                'excerpt' => 'Practical tips for preparing your quality system and site for regulatory inspections.',
                'body' => "Regulatory inspections can be stressful, but thorough preparation and a culture of compliance make a significant difference.\n\nPreparation steps:\n\n- Self-inspection and gap closure\n- Document and record readiness\n- Training and awareness\n- Designated inspection team and room\n- Clear escalation and response procedures\n\nDuring the inspection, be transparent, answer only what is asked, and provide requested documents promptly. Post-inspection, address observations with robust CAPA. We offer inspection readiness assessments and mock inspections.",
                'attachments_count' => 1,
            ],
            [
                'category' => 'industry-insights',
                'title' => 'Food & Beverage Laboratory Compliance',
                'excerpt' => 'Quality and compliance requirements for laboratories in the food and beverage industry.',
                'body' => "Food and beverage laboratories must meet safety and quality standards such as ISO 17025, FSMA, and customer audits.\n\nKey areas:\n\n- Method validation and verification\n- Proficiency testing and QC\n- Sample and batch traceability\n- Allergen and pathogen testing\n- Environmental monitoring\n\nA LIMS can centralize sample tracking, results, and reporting for food labs. We support implementation and validation of LIMS in food and beverage settings.",
                'attachments_count' => 2,
            ],
            [
                'category' => 'csv-validation',
                'title' => 'Electronic Signatures and 21 CFR Part 11',
                'excerpt' => 'Requirements for electronic records and electronic signatures under FDA 21 CFR Part 11.',
                'body' => "21 CFR Part 11 sets out FDA requirements for electronic records and electronic signatures used in place of paper.\n\nMain requirements include:\n\n- Validation of systems that handle electronic records\n- Ability to generate accurate copies for agency review\n- Protection of records (access control, audit trail)\n- Electronic signature components (identification, intent)\n- Controls for open and closed systems\n\nMany LIMS and QMS platforms offer Part 11-compliant functionality; configuration and validation must align with your procedures. We help clients interpret and implement Part 11 controls.",
                'attachments_count' => 1,
            ],
        ];

        $publishedAt = now()->subDays(30);
        foreach ($articlesData as $data) {
            $slug = Str::slug($data['title']);
            $article = Article::firstOrCreate(
                ['slug' => $slug],
                [
                    'article_category_id' => $categoryIds[$data['category']],
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'body' => $data['body'],
                    'published_at' => $publishedAt,
                ]
            );
            $publishedAt = $publishedAt->subDays(2);

            $count = $data['attachments_count'];
            if ($article->attachments()->count() >= $count) {
                continue;
            }
            $article->attachments()->delete();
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
    }
}
