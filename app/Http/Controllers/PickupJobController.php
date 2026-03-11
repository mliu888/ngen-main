<?php

namespace App\Http\Controllers;

use App\Mail\PickupJobStatusUpdated;
use App\Models\AppSetting;
use App\Models\PickupJob;
use App\Models\ReferralCommission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PickupJobController extends Controller
{
    // ══════════════════════════════════════════════════════════
    // ADMIN — Shop View
    // ══════════════════════════════════════════════════════════

    /**
     * Shop board: all pickup jobs grouped by status
     */
    public function index(Request $request)
    {
        $query = PickupJob::with('assignedDriver')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('driver')) {
            $query->where('assigned_driver_id', $request->driver);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_phone', 'like', "%{$s}%")
                  ->orWhere('vehicle_make', 'like', "%{$s}%")
                  ->orWhere('vehicle_model', 'like', "%{$s}%")
                  ->orWhere('vehicle_license_plate', 'like', "%{$s}%");
            });
        }

        $jobs = $query->paginate(30);

        // Counts for status tabs
        $counts = [
            'all'        => PickupJob::count(),
            'pending'    => PickupJob::where('status', 'pending')->count(),
            'dispatched' => PickupJob::where('status', 'dispatched')->count(),
            'en_route'   => PickupJob::where('status', 'en_route')->count(),
            'picked_up'  => PickupJob::where('status', 'picked_up')->count(),
            'in_shop'    => PickupJob::where('status', 'in_shop')->count(),
            'completed'  => PickupJob::where('status', 'completed')->count(),
        ];

        $drivers = User::orderBy('name')->get();

        return view('pickup-jobs.index', compact('jobs', 'counts', 'drivers'));
    }

    /**
     * Create form
     */
    public function create()
    {
        $drivers = User::orderBy('name')->get();
        return view('pickup-jobs.create', compact('drivers'));
    }

    /**
     * Store new pickup job
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'nullable|string|max:500',
            'vehicle_year'     => 'nullable|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'vehicle_make'     => 'nullable|string|max:100',
            'vehicle_model'    => 'nullable|string|max:100',
            'vehicle_color'    => 'nullable|string|max:50',
            'vehicle_vin'      => 'nullable|string|size:17',
            'vehicle_license_plate' => 'nullable|string|max:20',
            'service_type'           => 'required|string|max:255',
            'rim_count'              => 'nullable|integer|min:1|max:8',
            'rim_size'               => 'nullable|string|max:50',
            'rim_description'        => 'nullable|string|max:500',
            'assigned_driver_id'     => 'nullable|exists:users,id',
            'scheduled_pickup'       => 'nullable|date',
            'expected_completion_at' => 'nullable|date',
            'admin_notes'            => 'nullable|string|max:1000',
        ]);

        $validated['tracking_token'] = Str::uuid()->toString();

        $job = PickupJob::create($validated);

        // Auto-dispatch if driver assigned
        if ($job->assigned_driver_id) {
            $job->update(['status' => 'dispatched']);
        }

        return redirect()->route('pickup-jobs.index')
            ->with('success', "Pickup job #{$job->id} created for {$job->customer_name}.");
    }

    /**
     * Admin detail view
     */
    public function show(PickupJob $pickupJob)
    {
        $drivers = User::orderBy('name')->get();
        return view('pickup-jobs.show', compact('pickupJob', 'drivers'));
    }

    /**
     * Update status (admin)
     */
    public function updateStatus(Request $request, PickupJob $pickupJob)
    {
        $validated = $request->validate([
            'status'          => 'required|in:pending,dispatched,en_route,picked_up,in_shop,completed,cancelled',
            'approval_status' => 'nullable|in:pending_approval,approved',
        ]);

        $previousStatus = $pickupJob->status;
        $updates = ['status' => $validated['status']];

        if (isset($validated['approval_status'])) {
            $updates['approval_status'] = $validated['approval_status'];
        }

        if ($validated['status'] === 'in_shop' && !$pickupJob->in_shop_at) {
            $updates['in_shop_at'] = now();
        }

        $pickupJob->update($updates);

        $this->maybeSendReferralNotification($pickupJob->fresh(), $previousStatus);

        return redirect()->back()->with('success', 'Status updated.');
    }

    /**
     * Send email notification to referring partner when status changes.
     */
    private function maybeSendReferralNotification(PickupJob $job, string $previousStatus): void
    {
        if ($job->status === $previousStatus) {
            return;
        }

        $source = $job->referralSource;
        if (!$source || !$source->notify_on_updates || !$source->email) {
            return;
        }

        $settingKey = match($job->status) {
            'dispatched' => 'referral_notify_on_dispatch',
            'picked_up'  => 'referral_notify_on_pickup',
            'in_shop'    => 'referral_notify_on_in_shop',
            'completed'  => 'referral_notify_on_completed',
            default      => null,
        };

        if ($settingKey && AppSetting::bool($settingKey, true)) {
            Mail::to($source->email)->send(new PickupJobStatusUpdated($job, $previousStatus));
        }
    }

    /**
     * Assign driver (admin AJAX)
     */
    public function assignDriver(Request $request, PickupJob $pickupJob)
    {
        $validated = $request->validate([
            'assigned_driver_id' => 'required|exists:users,id',
        ]);

        $pickupJob->update([
            'assigned_driver_id' => $validated['assigned_driver_id'],
            'status' => 'dispatched',
        ]);

        return redirect()->back()->with('success', 'Driver assigned and job dispatched.');
    }

    /**
     * Update line items and pricing (admin)
     */
    public function updatePricing(Request $request, PickupJob $pickupJob)
    {
        $validated = $request->validate([
            'line_items'        => 'nullable|array',
            'line_items.*.desc' => 'nullable|string|max:255',
            'line_items.*.qty'  => 'nullable|numeric|min:0',
            'line_items.*.unit_price' => 'nullable|numeric|min:0',
            'tax_rate'          => 'nullable|numeric|min:0|max:100',
            'discount_amount'   => 'nullable|numeric|min:0',
        ]);

        // Build clean line items
        $items = [];
        foreach ($validated['line_items'] ?? [] as $item) {
            if (!empty($item['desc'])) {
                $qty   = (float)($item['qty'] ?? 1);
                $price = (float)($item['unit_price'] ?? 0);
                $items[] = [
                    'desc'       => $item['desc'],
                    'qty'        => $qty,
                    'unit_price' => $price,
                    'total'      => round($qty * $price, 2),
                ];
            }
        }

        $subtotal  = array_sum(array_column($items, 'total'));
        $taxRate   = (float)($validated['tax_rate'] ?? 0);
        $discount  = (float)($validated['discount_amount'] ?? 0);
        $taxAmount = round(($subtotal - $discount) * ($taxRate / 100), 2);
        $total     = round($subtotal - $discount + $taxAmount, 2);

        $pickupJob->update([
            'line_items'      => $items,
            'subtotal'        => $subtotal,
            'tax_rate'        => $taxRate,
            'tax_amount'      => $taxAmount,
            'discount_amount' => $discount,
            'total_amount'    => $total,
        ]);

        return redirect()->back()->with('success', 'Pricing updated.');
    }

    /**
     * Record a payment (admin or driver)
     */
    public function recordPayment(Request $request, PickupJob $pickupJob)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,credit_card,debit_card,check,ach,other',
            'amount_paid'    => 'required|numeric|min:0',
            'payment_notes'  => 'nullable|string|max:500',
        ]);

        $total      = (float)$pickupJob->total_amount;
        $amountPaid = (float)$validated['amount_paid'];

        if ($total > 0) {
            $status = $amountPaid >= $total ? 'paid' : ($amountPaid > 0 ? 'partial' : 'unpaid');
        } else {
            $status = $amountPaid > 0 ? 'paid' : 'unpaid';
        }

        $pickupJob->update([
            'payment_method' => $validated['payment_method'],
            'amount_paid'    => $amountPaid,
            'payment_status' => $status,
            'payment_notes'  => $validated['payment_notes'] ?? null,
        ]);

        // Auto-create commission when fully paid and job has a referral source with commission
        if ($status === 'paid') {
            $source = $pickupJob->referralSource;
            if ($source && $source->commission_type !== 'none' && !$pickupJob->commission) {
                $commissionAmount = $source->calculateCommission((float) $pickupJob->total_amount);
                if ($commissionAmount > 0) {
                    ReferralCommission::create([
                        'referral_source_id' => $source->id,
                        'pickup_job_id'      => $pickupJob->id,
                        'job_revenue'        => $pickupJob->total_amount,
                        'amount'             => $commissionAmount,
                        'status'             => 'pending',
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Payment recorded — status: ' . ucfirst($status));
    }

    /**
     * Save a signature (pickup or dropoff) — called from driver mobile view
     */
    public function saveSignature(Request $request, PickupJob $pickupJob)
    {
        if ($pickupJob->assigned_driver_id && $pickupJob->assigned_driver_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'type'      => 'required|in:pickup,dropoff',
            'signature' => 'required|string', // base64 PNG data URI
        ]);

        // Decode and store
        $data = $validated['signature'];
        if (strpos($data, 'data:image/png;base64,') === 0) {
            $data = substr($data, strlen('data:image/png;base64,'));
        }
        $binary   = base64_decode($data);
        $filename = 'signatures/' . $pickupJob->id . '_' . $validated['type'] . '_' . time() . '.png';
        Storage::disk('public')->put($filename, $binary);

        $field = $validated['type'] === 'pickup' ? 'pickup_signature' : 'dropoff_signature';
        $pickupJob->update([$field => $filename]);

        return response()->json(['ok' => true, 'path' => $filename]);
    }

    /**
     * Printable invoice view
     */
    public function invoice(PickupJob $pickupJob)
    {
        return view('pickup-jobs.invoice', compact('pickupJob'));
    }

    /**
     * Delete pickup job
     */
    public function destroy(PickupJob $pickupJob)
    {
        $pickupJob->delete();
        return redirect()->route('pickup-jobs.index')->with('success', 'Pickup job deleted.');
    }

    // ══════════════════════════════════════════════════════════
    // DRIVER — Mobile View
    // ══════════════════════════════════════════════════════════

    /**
     * Driver's mobile home — shows their assigned jobs
     */
    public function driverIndex()
    {
        $activeJobs = PickupJob::forDriver(Auth::id())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderByRaw("FIELD(status,'en_route','dispatched','picked_up','in_shop','pending')")
            ->get();

        $completedToday = PickupJob::forDriver(Auth::id())
            ->where('status', 'completed')
            ->whereDate('updated_at', today())
            ->count();

        return view('driver.index', compact('activeJobs', 'completedToday'));
    }

    /**
     * Driver job detail + intake form
     */
    public function driverShow(PickupJob $pickupJob)
    {
        // Only allow driver to see their own jobs (or unassigned)
        if ($pickupJob->assigned_driver_id && $pickupJob->assigned_driver_id !== Auth::id()) {
            abort(403, 'This job is not assigned to you.');
        }

        return view('driver.show', compact('pickupJob'));
    }

    /**
     * Driver saves vehicle/rim details and updates status
     */
    public function driverUpdate(Request $request, PickupJob $pickupJob)
    {
        if ($pickupJob->assigned_driver_id && $pickupJob->assigned_driver_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'vehicle_year'          => 'nullable|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'vehicle_make'          => 'nullable|string|max:100',
            'vehicle_model'         => 'nullable|string|max:100',
            'vehicle_color'         => 'nullable|string|max:50',
            'vehicle_vin'           => 'nullable|string|size:17',
            'vehicle_license_plate' => 'nullable|string|max:20',
            'vehicle_mileage'       => 'nullable|integer|min:0',
            'rim_count'             => 'nullable|integer|min:1|max:8',
            'rim_size'              => 'nullable|string|max:50',
            'rim_bolt_pattern'      => 'nullable|string|max:30',
            'rim_offset'            => 'nullable|string|max:15',
            'rim_material'          => 'nullable|string|max:50',
            'rim_description'        => 'nullable|string|max:500',
            'rim_condition'          => 'nullable|in:unknown,good,fair,damaged,severe',
            'rim_damage_notes'       => 'nullable|string|max:500',
            'driver_notes'           => 'nullable|string|max:1000',
            'expected_completion_at' => 'nullable|date',
            'status'                 => 'required|in:en_route,picked_up,in_shop',
            // Per-wheel arrays
            'wheels'                 => 'nullable|array',
            'wheels.*.position'      => 'nullable|string|max:20',
            'wheels.*.size'          => 'nullable|string|max:30',
            'wheels.*.condition'     => 'nullable|in:unknown,good,fair,damaged,severe',
            'wheels.*.notes'         => 'nullable|string|max:200',
        ]);

        $updates = $validated;

        if ($validated['status'] === 'picked_up' && !$pickupJob->actual_pickup_at) {
            $updates['actual_pickup_at'] = now();
        }
        if ($validated['status'] === 'in_shop' && !$pickupJob->in_shop_at) {
            $updates['in_shop_at'] = now();
        }

        // Build wheel_details from per-wheel form arrays
        if (!empty($validated['wheels'])) {
            $wheels = array_values(array_filter($validated['wheels'], fn($w) =>
                !empty($w['position']) || !empty($w['size']) || !empty($w['notes'])
            ));
            $updates['wheel_details'] = $wheels;
        }
        unset($updates['wheels']);

        // Handle photo uploads
        if ($request->hasFile('photos')) {
            $existing = $pickupJob->photos ?? [];
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('pickup_photos', 'public');
                $existing[] = $path;
            }
            $updates['photos'] = $existing;
        }

        $previousStatus = $pickupJob->status;

        $pickupJob->update($updates);

        $this->maybeSendReferralNotification($pickupJob->fresh(), $previousStatus);

        return redirect()->route('driver.index')
            ->with('success', 'Job updated — status: ' . $pickupJob->fresh()->status_label);
    }
}
