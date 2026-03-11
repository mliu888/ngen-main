@extends('layouts.app')
@section('title', 'App Settings')

@section('content')
<div class="page-header">
    <h2>Settings</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Settings</li>
        </ol>
    </nav>
</div>

<div class="row g-4">

{{-- ── General Settings ── --}}
<div class="col-lg-6">
<div class="card">
    <div class="card-header">
        <i class="bi bi-gear me-2"></i>General Settings
    </div>
    <div class="card-body">
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf @method('PATCH')

            <div class="mb-3">
                <label class="form-label fw-semibold">Shop Name</label>
                <input type="text" name="shop_name" class="form-control"
                       value="{{ $settings->get('shop_name','Russell Tire') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Shop Phone</label>
                <input type="text" name="shop_phone" class="form-control"
                       value="{{ $settings->get('shop_phone','') }}" placeholder="901-357-2348">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Admin Notification Email</label>
                <input type="email" name="admin_notification_email" class="form-control"
                       value="{{ $settings->get('admin_notification_email','') }}"
                       placeholder="admin@russelltireshop.com">
                <div class="form-text">Receives email alerts for new jobs and referrals.</div>
            </div>

            <hr>
            <h6 class="text-muted mb-3" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Approval Workflow</h6>

            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="default_requires_approval" value="1" id="reqApproval"
                       {{ $settings->get('default_requires_approval','0') == '1' ? 'checked' : '' }}>
                <label class="form-check-label" for="reqApproval">
                    <strong>Require approval before dispatching referral jobs</strong>
                    <div class="text-muted" style="font-size:.8rem;">When enabled, new jobs from referral partners must be approved by an admin before a driver is dispatched.</div>
                </label>
            </div>

            <hr>
            <h6 class="text-muted mb-3" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Referral Notification Triggers</h6>
            <p class="text-muted small mb-3">Choose which status changes trigger an email to the referring shop:</p>

            @php
            $triggers = [
                'referral_notify_on_dispatch'  => 'When driver is dispatched',
                'referral_notify_on_pickup'    => 'When wheels are picked up',
                'referral_notify_on_in_shop'   => 'When wheels arrive at shop',
                'referral_notify_on_completed' => 'When job is completed',
            ];
            @endphp

            @foreach($triggers as $key => $label)
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" id="{{ $key }}"
                       {{ $settings->get($key,'1') == '1' ? 'checked' : '' }}>
                <label class="form-check-label" for="{{ $key }}">{{ $label }}</label>
            </div>
            @endforeach

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
</div>

{{-- ── Referral Partners ── --}}
<div class="col-lg-6">
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-2"></i>Referral Partners</span>
        <a href="{{ route('settings.referrals.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-gear me-1"></i>Manage Partners
        </a>
    </div>
    <div class="card-body p-0">
        @php $refSources = \App\Models\ReferralSource::withCount('pickupJobs')->latest()->take(5)->get(); @endphp

        @if($refSources->isEmpty())
        <div class="text-center py-4 text-muted">
            <i class="bi bi-people" style="font-size:2rem;display:block;margin-bottom:10px;"></i>
            <p class="mb-1">No referral partners yet.</p>
            <small>Add body shops, tech partners, or dealers to get a shareable pickup request URL and QR code.</small>
        </div>
        @else
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Partner</th>
                    <th>Jobs</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($refSources as $src)
                <tr>
                    <td>
                        <strong>{{ $src->name }}</strong>
                        @if($src->contact_name)<br><small class="text-muted">{{ $src->contact_name }}</small>@endif
                    </td>
                    <td><span class="badge bg-secondary">{{ $src->pickup_jobs_count }}</span></td>
                    <td>
                        @if($src->is_active)
                            <span class="badge" style="background:#d1e7dd;color:#0a3622;">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('settings.referrals.index') }}" class="btn btn-sm btn-outline-secondary">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

{{-- Quick access links --}}
<div class="card mt-3">
    <div class="card-header"><i class="bi bi-link-45deg me-2"></i>Quick Links</div>
    <div class="card-body">
        <div class="d-flex flex-column gap-2">
            <a href="{{ url('/check-in') }}" target="_blank" class="btn btn-outline-secondary">
                <i class="bi bi-tablet me-2"></i>Self Check-In Kiosk <i class="bi bi-box-arrow-up-right ms-1" style="font-size:.7rem;"></i>
            </a>
            <a href="{{ route('pickup-jobs.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-truck me-2"></i>Pickup Jobs Board
            </a>
            <a href="{{ url('/driver') }}" class="btn btn-outline-secondary">
                <i class="bi bi-phone me-2"></i>Driver Mobile View
            </a>
        </div>
    </div>
</div>
</div>

</div>

{{-- ── Payment Gateways ── --}}
<div class="col-12">
<div class="card mt-2">
    <div class="card-header">
        <i class="bi bi-credit-card me-2"></i>Payment Gateways
    </div>
    <div class="card-body">
        <form action="{{ route('settings.payment') }}" method="POST">
            {{-- route: PATCH /settings/payment-settings --}}
            @csrf @method('PATCH')

            <div class="row g-4">

                {{-- Valor EMV --}}
                <div class="col-lg-6">
                    <h6 class="fw-bold mb-3" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.5px;color:#666;">
                        <i class="bi bi-terminal me-1"></i>Valor EMV (Terminal)
                    </h6>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="valor_enabled" value="1" id="valorEnabled"
                               {{ $settings->get('valor_enabled','0') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="valorEnabled">Enable Valor EMV</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Environment</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="valor_sandbox" value="1" id="valorSandbox"
                                       {{ $settings->get('valor_sandbox','1') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="valorSandbox">Sandbox</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="valor_sandbox" value="0" id="valorProduction"
                                       {{ $settings->get('valor_sandbox','1') == '0' ? 'checked' : '' }}>
                                <label class="form-check-label" for="valorProduction">Production</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">App ID</label>
                        <input type="text" name="valor_app_id" class="form-control form-control-sm"
                               value="{{ $settings->get('valor_app_id','') }}" placeholder="Valor App ID">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">App Key</label>
                        <input type="text" name="valor_app_key" class="form-control form-control-sm"
                               value="{{ $settings->get('valor_app_key','') }}" placeholder="Valor App Key">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Default EPI (Terminal ID)</label>
                        <input type="text" name="valor_default_epi" class="form-control form-control-sm"
                               value="{{ $settings->get('valor_default_epi','') }}" placeholder="Terminal EPI">
                    </div>
                </div>

                {{-- MX Merchant --}}
                <div class="col-lg-6">
                    <h6 class="fw-bold mb-3" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.5px;color:#666;">
                        <i class="bi bi-arrow-repeat me-1"></i>MX Merchant (Refunds / Voids)
                    </h6>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="mx_enabled" value="1" id="mxEnabled"
                               {{ $settings->get('mx_enabled','0') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="mxEnabled">Enable MX Merchant</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Merchant ID</label>
                        <input type="text" name="mx_merchant_id" class="form-control form-control-sm"
                               value="{{ $settings->get('mx_merchant_id','') }}" placeholder="MX Merchant ID">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Consumer Key</label>
                        <input type="text" name="mx_consumer_key" class="form-control form-control-sm"
                               value="{{ $settings->get('mx_consumer_key','') }}" placeholder="Consumer Key">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Consumer Secret</label>
                        <input type="password" name="mx_consumer_secret" class="form-control form-control-sm"
                               value="{{ $settings->get('mx_consumer_secret','') }}" placeholder="Consumer Secret">
                    </div>
                </div>

            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Save Payment Settings
                </button>
            </div>
        </form>
    </div>
</div>
</div>

</div>
@endsection
