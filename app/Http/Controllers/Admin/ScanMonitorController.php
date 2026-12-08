<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Scan;
use Illuminate\View\View;

class ScanMonitorController extends Controller
{
    public function __invoke(Event $event): View
    {
        $scans = Scan::query()
            ->where('event_id', $event->id)
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return view('admin.events.scans', compact('event', 'scans'));
    }
}