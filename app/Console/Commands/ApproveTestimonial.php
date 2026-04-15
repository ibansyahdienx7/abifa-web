<?php

namespace App\Console\Commands;

use App\Models\Testimonial;
use Illuminate\Console\Command;

class ApproveTestimonial extends Command
{
    protected $signature = 'testimonial:approve {id? : Testimonial ID} {--all : Approve all pending}';

    protected $description = 'Approve pending testimonial(s) for display on website';

    public function handle(): int
    {
        if ($this->option('all')) {
            $count = Testimonial::where('status', 'pending')->update(['status' => 'approved']);
            $this->info("Approved {$count} testimonial(s).");
            return 0;
        }

        $id = $this->argument('id');
        if (!$id) {
            $this->error('Provide testimonial ID or use --all');
            return 1;
        }

        $t = Testimonial::find($id);
        if (!$t) {
            $this->error("Testimonial #{$id} not found.");
            return 1;
        }

        $t->update(['status' => 'approved']);
        $this->info("Approved testimonial #{$id} from {$t->name}.");
        return 0;
    }
}
