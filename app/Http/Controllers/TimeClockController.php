<?php

namespace App\Http\Controllers;

use App\Models\TimeClockEntry;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimeClockController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $currentEntry = $user->currentClockEntry;
        $recentEntries = $user->timeClockEntries()->latest()->limit(10)->get();

        $stats = [
            'hours_today' => round($user->timeClockEntries()->whereDate('clock_in', today())->sum('total_minutes') / 60, 2),
            'hours_this_week' => round($user->timeClockEntries()->where('clock_in', '>=', now()->startOfWeek())->sum('total_minutes') / 60, 2),
            'earnings_this_week' => $user->timeClockEntries()->where('clock_in', '>=', now()->startOfWeek())->sum('pay_amount'),
        ];

        $activeWorkOrders = MaintenanceRecord::where('assigned_technician_id', $user->id)
            ->whereIn('status', ['in_progress'])
            ->with('vehicle.customer')
            ->get();

        return view('timeclock.index', compact('currentEntry', 'recentEntries', 'stats', 'activeWorkOrders'));
    }

    public function clockIn(Request $request)
    {
        $user = Auth::user();

        if ($user->isClockedIn()) {
            return back()->with('error', 'You are already clocked in');
        }

        TimeClockEntry::create([
            'user_id' => $user->id,
            'maintenance_record_id' => $request->maintenance_record_id,
            'clock_in' => now(),
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Clocked in successfully');
    }

    public function clockOut(Request $request)
    {
        $user = Auth::user();
        $entry = $user->currentClockEntry;

        if (!$entry) {
            return back()->with('error', 'You are not clocked in');
        }

        $entry->notes = $request->filled('notes') ? $entry->notes . "\n" . $request->notes : $entry->notes;
        $entry->clockOut();

        return back()->with('success', 'Clocked out successfully. Time worked: ' . $entry->duration);
    }

    public function history(Request $request)
    {
        $user = Auth::user();

        $query = $user->timeClockEntries()->latest();

        if ($request->filled('start_date')) {
            $query->where('clock_in', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('clock_in', '<=', $request->end_date . ' 23:59:59');
        }

        $entries = $query->paginate(50);

        $totals = [
            'total_hours' => round($entries->sum('total_minutes') / 60, 2),
            'total_pay' => $entries->sum('pay_amount'),
        ];

        return view('timeclock.history', compact('entries', 'totals'));
    }
}
