<?php

namespace App\Jobs;

use App\Enums\ScanProcessingStatus;
use App\Models\Scan;
use App\Services\ScanProcessor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessRfidScanJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $scanId) {}

    public function handle(ScanProcessor $processor): void
    {
        $scan = Scan::query()->find($this->scanId);

        if ($scan === null) {
            return;
        }

        if ($scan->processing_status === ScanProcessingStatus::Duplicate) {
            return;
        }

        $processor->process($scan);
    }
}