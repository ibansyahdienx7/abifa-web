<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ClearOldLogsCommand extends Command
{
    protected $signature = 'logs:clear-old
                            {--hours=24 : Delete log files older than this many hours}';

    protected $description = 'Clear or delete log files in storage/logs older than 24 hours';

    public function handle(): int
    {
        $logPath = storage_path('logs');
        $hours = (int) $this->option('hours');
        $cutoff = now()->subHours($hours);

        if (! File::isDirectory($logPath)) {
            $this->warn('Logs directory does not exist.');

            return 0;
        }

        $deleted = 0;

        foreach (File::files($logPath) as $file) {
            $lastModified = \DateTime::createFromFormat('U', (string) $file->getMTime());
            if ($lastModified === false) {
                continue;
            }

            if ($lastModified < $cutoff) {
                File::delete($file->getPathname());
                $this->line("Deleted: {$file->getFilename()}");
                $deleted++;
            }
        }

        $laravelLog = $logPath.DIRECTORY_SEPARATOR.'laravel.log';
        $cleared = false;
        if (File::exists($laravelLog)) {
            File::put($laravelLog, '');
            $this->line('Cleared: laravel.log');
            $cleared = true;
        }

        $this->info('Done. Deleted '.$deleted.' old file(s).'.($cleared ? ' laravel.log cleared.' : ''));

        return 0;
    }
}
