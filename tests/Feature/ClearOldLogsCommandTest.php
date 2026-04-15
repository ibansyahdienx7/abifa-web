<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ClearOldLogsCommandTest extends TestCase
{
    public function test_logs_clear_old_command_clears_laravel_log(): void
    {
        $logPath = storage_path('logs');
        $laravelLog = $logPath.DIRECTORY_SEPARATOR.'laravel.log';

        if (! File::isDirectory($logPath)) {
            $this->markTestSkipped('Logs directory does not exist');
        }

        File::put($laravelLog, 'some old log content');

        $this->assertStringContainsString('some old log content', File::get($laravelLog));

        $this->artisan('logs:clear-old')
            ->assertSuccessful();

        $this->assertSame('', File::get($laravelLog));
    }

    public function test_logs_clear_old_command_exits_successfully_when_log_dir_missing(): void
    {
        $this->artisan('logs:clear-old')
            ->assertSuccessful();
    }
}
