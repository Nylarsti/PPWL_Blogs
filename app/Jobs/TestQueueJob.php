<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class TestQueueJob implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('TestQueueJob berhasil dijalankan!');
    }

    /**
     * Handle job failure.
     */
    public function failed(?Throwable $exception): void
    {
        $jobId = $this->job?->getJobId() ?? 'unknown';

        Log::error('TestQueueJob gagal dijalankan!', [
            'job_id' => $jobId,
            'error' => $exception?->getMessage(),
        ]);
    }
}