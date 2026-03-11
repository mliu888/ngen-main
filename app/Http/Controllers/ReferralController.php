<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\PickupJob;
use App\Models\ReferralCommission;
use App\Models\ReferralSource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReferralController extends Controller
{
    // ══════════════════════════════════════════════════════════
    // ADMIN — Partner List
    // ══════════════════════════════════════════════════════════

    public function index()
    {
        $sources = ReferralSource::withCount('pickupJobs')
            ->withCount(['pickupJobs as completed_count' => fn($q) => $q->where('status', 'completed')])
            ->with(['commissions' => fn($q) => $q->whereIn('status', ['pending', 'approved'])])
            ->latest()
            ->get()
            ->each(function ($s) {
                $s->pending_commission = $s->commissions->sum('amount');
            });

        return view('settings.referrals.index', compact('sources'));
    }

    // ══════════════════════════════════════════════════════════
    // ADMIN — Partner Detail
    // ══════════════════════════════════════════════════════════

    public function show(ReferralSource $referralSource)
    {
        $jobs = PickupJob::with('commission')
            ->where('referral_source_id', $referralSource->id)
            ->latest()
            ->paginate(20);

        $commissions = ReferralCommission::with('pickupJob')
            ->where('referral_source_id', $referralSource->id)
            ->latest()
            ->get();

        $stats = [
            'total_jobs'      => PickupJob::where('referral_source_id', $referralSource->id)->count(),
            'completed'       => PickupJob::where('referral_source_id', $referralSource->id)->where('status', 'completed')->count(),
            'active'          => PickupJob::where('referral_source_id', $referralSource->id)->whereNotIn('status', ['completed','cancelled'])->count(),
            'total_revenue'   => PickupJob::where('referral_source_id', $referralSource->id)->where('payment_status', 'paid')->sum('total_amount'),
            'commission_pending' => $commissions->whereIn('status', ['pending', 'approved'])->sum('amount'),
            'commission_paid'    => $commissions->where('status', 'paid')->sum('amount'),
        ];

        return view('settings.referrals.show', compact('referralSource', 'jobs', 'commissions', 'stats'));
    }

    // ══════════════════════════════════════════════════════════
    // ADMIN — CRUD
    // ══════════════════════════════════════════════════════════

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:200',
            'contact_name'      => 'nullable|string|max:200',
            'email'             => 'nullable|email|max:200',
            'phone'             => 'nullable|string|max:30',
            'company_address'   => 'nullable|string|max:300',
            'company_website'   => 'nullable|url|max:200',
            'notes'             => 'nullable|string|max:1000',
            'is_active'         => 'boolean',
            'requires_approval' => 'boolean',
            'notify_on_updates' => 'boolean',
            'commission_type'   => 'nullable|in:none,percentage,flat',
            'commission_rate'   => 'nullable|numeric|min:0',
            'commission_notes'  => 'nullable|string|max:500',
        ]);

        $slug = Str::slug($validated['name']);
        $base = $slug; $i = 2;
        while (ReferralSource::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        $validated['slug']              = $slug;
        $validated['is_active']         = $request->boolean('is_active', true);
        $validated['requires_approval'] = $request->boolean('requires_approval');
        $validated['notify_on_updates'] = $request->boolean('notify_on_updates', true);
        $validated['commission_type']   = $validated['commission_type'] ?? 'none';

        $source = ReferralSource::create($validated);

        return redirect()->route('settings.referrals.show', $source)
            ->with('success', 'Partner created. Share their referral URL or print their card below.');
    }

    public function update(Request $request, ReferralSource $referralSource)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:200',
            'contact_name'      => 'nullable|string|max:200',
            'email'             => 'nullable|email|max:200',
            'phone'             => 'nullable|string|max:30',
            'company_address'   => 'nullable|string|max:300',
            'company_website'   => 'nullable|url|max:200',
            'notes'             => 'nullable|string|max:1000',
            'is_active'         => 'boolean',
            'requires_approval' => 'boolean',
            'notify_on_updates' => 'boolean',
            'commission_type'   => 'nullable|in:none,percentage,flat',
            'commission_rate'   => 'nullable|numeric|min:0',
            'commission_notes'  => 'nullable|string|max:500',
            'logo'              => 'nullable|image|max:2048',
        ]);

        $validated['is_active']         = $request->boolean('is_active');
        $validated['requires_approval'] = $request->boolean('requires_approval');
        $validated['notify_on_updates'] = $request->boolean('notify_on_updates');
        $validated['commission_type']   = $validated['commission_type'] ?? 'none';

        if ($request->hasFile('logo')) {
            if ($referralSource->logo_path) {
                Storage::disk('public')->delete($referralSource->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('partner_logos', 'public');
        }
        unset($validated['logo']);

        $referralSource->update($validated);

        return redirect()->route('settings.referrals.show', $referralSource)
            ->with('success', 'Partner updated.');
    }

    public function destroy(ReferralSource $referralSource)
    {
        $referralSource->delete();
        return redirect()->route('settings.referrals.index')
            ->with('success', 'Partner deleted.');
    }

    // ══════════════════════════════════════════════════════════
    // ADMIN — Printable Referral Card
    // ══════════════════════════════════════════════════════════

    public function printCard(ReferralSource $referralSource)
    {
        $shopName  = AppSetting::get('shop_name', 'Russell Tire');
        $shopPhone = AppSetting::get('shop_phone', '901-357-2348');
        return view('settings.referrals.card', compact('referralSource', 'shopName', 'shopPhone'));
    }

    // ══════════════════════════════════════════════════════════
    // ADMIN — Commission Management
    // ══════════════════════════════════════════════════════════

    public function approveCommission(ReferralCommission $commission)
    {
        $commission->update(['status' => 'approved', 'approved_at' => now()]);
        return redirect()->back()->with('success', 'Commission approved.');
    }

    public function payCommission(Request $request, ReferralCommission $commission)
    {
        $request->validate(['notes' => 'nullable|string|max:300']);

        $commission->update([
            'status'  => 'paid',
            'paid_at' => now(),
            'paid_by' => Auth::id(),
            'notes'   => $request->input('notes', $commission->notes),
        ]);

        return redirect()->back()->with('success', 'Commission marked as paid.');
    }

    public function payAllCommissions(Request $request, ReferralSource $referralSource)
    {
        $request->validate(['notes' => 'nullable|string|max:300']);

        $count = ReferralCommission::where('referral_source_id', $referralSource->id)
            ->whereIn('status', ['pending', 'approved'])
            ->update([
                'status'  => 'paid',
                'paid_at' => now(),
                'paid_by' => Auth::id(),
                'notes'   => $request->input('notes', 'Bulk payment'),
            ]);

        return redirect()->back()->with('success', "Marked {$count} commissions as paid.");
    }

    // ══════════════════════════════════════════════════════════
    // PUBLIC — Referral Pickup Request Form
    // ══════════════════════════════════════════════════════════

    public function showForm(ReferralSource $referralSource)
    {
        if (!$referralSource->is_active) abort(404);
        return view('referral.form', compact('referralSource'));
    }

    public function submitForm(Request $request, ReferralSource $referralSource)
    {
        if (!$referralSource->is_active) abort(404);

        $validated = $request->validate([
            'customer_name'         => 'required|string|max:255',
            'customer_phone'        => 'required|string|max:20',
            'pickup_location_type'  => 'nullable|in:shop,customer',
            'customer_address'      => 'nullable|string|max:500',
            'scheduled_pickup'      => 'nullable|date|after:now',
            'vehicle_year'          => 'nullable|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'vehicle_make'          => 'nullable|string|max:100',
            'vehicle_model'         => 'nullable|string|max:100',
            'vehicle_color'         => 'nullable|string|max:50',
            'vehicle_license_plate' => 'nullable|string|max:20',
            'vehicle_drivable'      => 'nullable|in:yes,no',
            'service_type'          => 'required|string|max:500',
            'rim_count'             => 'nullable|integer|min:1|max:20',
            'rim_size'              => 'nullable|string|max:50',
            'rims_on_vehicle'       => 'nullable|in:on,off',
            'driver_notes'          => 'nullable|string|max:1000',
            'shop_contact_name'     => 'nullable|string|max:255',
        ]);

        $requiresApproval = $referralSource->requires_approval
            || AppSetting::bool('default_requires_approval');

        // Remove UI-only fields not stored directly on the model
        unset($validated['pickup_location_type']);

        // Fold shop contact name into admin notes for driver visibility
        if (!empty($validated['shop_contact_name'])) {
            $contactNote = 'Shop contact: ' . $validated['shop_contact_name'];
            $validated['admin_notes'] = !empty($validated['admin_notes'])
                ? $contactNote . "\n" . $validated['admin_notes']
                : $contactNote;
        }
        unset($validated['shop_contact_name']);

        $job = PickupJob::create(array_merge($validated, [
            'referral_source_id' => $referralSource->id,
            'tracking_token'     => Str::uuid()->toString(),
            'status'             => 'pending',
            'approval_status'    => $requiresApproval ? 'pending_approval' : null,
        ]));

        return redirect()->route('referral.thanks', [
            'referralSource' => $referralSource->slug,
            'token'          => $job->tracking_token,
        ]);
    }

    public function thanks(Request $request, ReferralSource $referralSource)
    {
        $job = $request->query('token')
            ? PickupJob::where('tracking_token', $request->query('token'))->first()
            : null;
        return view('referral.success', compact('referralSource', 'job'));
    }

    // ══════════════════════════════════════════════════════════
    // PUBLIC — Job Tracking Page
    // ══════════════════════════════════════════════════════════

    public function trackJob(string $token)
    {
        $job = PickupJob::with('referralSource', 'assignedDriver')
            ->where('tracking_token', $token)
            ->firstOrFail();

        return view('track.show', compact('job'));
    }
}
