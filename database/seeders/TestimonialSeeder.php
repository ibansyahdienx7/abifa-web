<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Dr. Ahmad Wijaya',
                'email' => 'ahmad@pharma.co.id',
                'company' => 'PT Pharma Indonesia',
                'position' => 'QA Manager',
                'rating' => 5,
                'message' => 'LIMS implementation by Abifa has significantly improved our laboratory efficiency. The team\'s expertise in GxP and CSV made the validation process smooth and compliant.',
                'status' => 'approved',
            ],
            [
                'name' => 'Maria Santos',
                'email' => 'maria@biolab.com',
                'company' => 'BioLab Solutions',
                'position' => 'Lab Director',
                'rating' => 5,
                'message' => 'Professional consulting and training. Our team now has a solid understanding of data integrity and ALCOA+ requirements. Highly recommended for regulated industries.',
                'status' => 'approved',
            ],
            [
                'name' => 'Budi Hartono',
                'email' => 'budi@foodcorp.co.id',
                'company' => 'Food & Beverages Corp',
                'position' => 'Quality Assurance',
                'rating' => 4,
                'message' => 'Excellent LIMS support and ongoing training. The system has helped us streamline batch release and maintain compliance with BPOM requirements.',
                'status' => 'approved',
            ],
        ];

        if (Testimonial::count() === 0) {
            foreach ($items as $item) {
                Testimonial::create($item);
            }
        }
    }
}
