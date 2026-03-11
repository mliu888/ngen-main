@extends('layouts.app')
@section('title', $referralSource->name . ' — Partner Detail')

@push('styles')
<style>
    .stat-tile { background:white; border-radius:12px; padding:18px 20px; box-shadow:0 2px 8px rgba(0,0,0,.06); text-align:center; border-top:4px solid var(--primary-color); }
    .stat-tile .num { font-size:2rem; font-weight:900; color:var(--secondary-color); line-height:1; }
    .stat-tile .lbl { font-size:.72rem; text-transform:uppercase; letter-spacing:.5px; color:#999; margin-top:4px; }
    .qr-card { background:white; border-radius:16px; padding:24px; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,.06); }
    .url-pill { font-family:monospace; font-size:.78rem; background:#f8f9fa; border-radius:8px; padding:8px 12px; word-break:break-all; color:#444; display:block; margin:10px 0; }
    .commission-row td { vertical-align:middle; }
    .status-pill { border-radius:20px; padding:3px 10px; font-size:.72rem; font-weight:700; }
    .status-pending  { background:#fff3cd; color:#856404; }
    .status-approved { background:#cff4fc; color:#0c5460; }
    .status-paid     { background:#d1e7dd; color:#0a3622; }
    .job-status-badge { border-radius:20px; padding:3px 8px; font-size:.7rem; font-weight:700; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('settings.referrals.index') }}">Referral Partners</a></li>
                <li class="breadcrumb-item active">{{ $referralSource->name }}</li>
            </ol>
        </nav>
        <h2 class="mb-0">{{ $referralSource->name }}
            @if(!$referralSource->is_active)
                <span class="badge bg-secondary ms-2" style="font-size:.6em;">Inactive</span>
            @endif
        </h2>
        @if($referralSource->contact_name)
            <p class="text-muted mb-0">{{ $referralSource->contact_name }}</p>
        @endif
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('settings.referrals.card', $referralSource) }}" target="_blank" class="btn btn-primary">
            <i class="bi bi-printer me-1"></i>Print Referral Card
        </a>
        <a href="{{ $referralSource->referral_url }}" target="_blank" class="btn btn-outline-secondary">
            <i class="bi bi-box-arrow-up-right me-1"></i>Open Partner Form
        </a>
        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal">
            <i class="bi bi-pencil me-1"></i>Edit
        </button>
    </div>
</div>

{{-- ── Stats Row ── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="stat-tile">
            <div class="num">{{ $stats['total_jobs'] }}</div>
            <div class="lbl">Total Jobs</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-tile" style="border-top-color:#28a745;">
            <div class="num" style="color:#28a745;">{{ $stats['active'] }}</div>
            <div class="lbl">Active</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-tile" style="border-top-color:#17a2b8;">
            <div class="num" style="color:#17a2b8;">{{ $stats['completed'] }}</div>
            <div class="lbl">Completed</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-tile" style="border-top-color:#6f42c1;">
            <div class="num" style="color:#6f42c1;">${{ number_format($stats['total_revenue'], 0) }}</div>
            <div class="lbl">Revenue</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-tile" style="border-top-color:#fd7e14;">
            <div class="num" style="color:#fd7e14;">${{ number_format($stats['commission_pending'], 0) }}</div>
            <div class="lbl">Comm. Owed</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-tile" style="border-top-color:#adb5bd;">
            <div class="num" style="color:#adb5bd;">${{ number_format($stats['commission_paid'], 0) }}</div>
            <div class="lbl">Comm. Paid</div>
        </div>
    </div>
</div>

<div class="row g-4">

{{-- ── Left: QR + Info ── --}}
<div class="col-lg-4">

    {{-- QR + Referral URL --}}
    <div class="qr-card mb-4">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($referralSource->referral_url) }}"
             style="width:200px;height:200px;border-radius:8px;" alt="QR Code">
        <span class="url-pill">{{ $referralSource->referral_url }}</span>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <button class="btn btn-sm btn-outline-primary" onclick="copyUrl('{{ $referralSource->referral_url }}', this)">
                <i class="bi bi-clipboard me-1"></i>Copy URL
            </button>
            <a href="https://api.qrserver.com/v1/create-qr-code/?size=600x600&data={{ urlencode($referralSource->referral_url) }}"
               download="qr-{{ $referralSource->slug }}.png" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-download me-1"></i>Download QR
            </a>
            <a href="{{ route('settings.referrals.card', $referralSource) }}" target="_blank" class="btn btn-sm btn-primary">
                <i class="bi bi-printer me-1"></i>Print Card
            </a>
        </div>
    </div>

    {{-- Partner Info --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold"><i class="bi bi-building me-2"></i>Partner Info</div>
        <div class="card-body">
            @if($referralSource->email)
            <div class="mb-2 small"><i class="bi bi-envelope text-muted me-2"></i><a href="mailto:{{ $referralSource->email }}">{{ $referralSource->email }}</a></div>
            @endif
            @if($referralSource->phone)
            <div class="mb-2 small"><i class="bi bi-telephone text-muted me-2"></i><a href="tel:{{ $referralSource->phone }}">{{ $referralSource->phone }}</a></div>
            @endif
            @if($referralSource->company_address)
            <div class="mb-2 small"><i class="bi bi-geo-alt text-muted me-2"></i>{{ $referralSource->company_address }}</div>
            @endif
            @if($referralSource->company_website)
            <div class="mb-2 small"><i class="bi bi-globe text-muted me-2"></i><a href="{{ $referralSource->company_website }}" target="_blank">{{ $referralSource->company_website }}</a></div>
            @endif

            <hr>
            <div class="small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Status</span>
                    <span>
                        @if($referralSource->is_active)
                            <span class="badge" style="background:#d1e7dd;color:#0a3622;">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Approval Required</span>
                    <span>{{ $referralSource->requires_approval ? '✅ Yes' : '—' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Email Updates</span>
                    <span>{{ $referralSource->notify_on_updates ? '✅ Yes' : '—' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Commission</span>
                    <span class="fw-semibold">{{ $referralSource->commission_label }}</span>
                </div>
            </div>

            @if($referralSource->notes)
            <hr>
            <div class="text-muted small">{{ $referralSource->notes }}</div>
            @endif
        </div>
    </div>

    {{-- Commission Summary --}}
    @if($referralSource->commission_type !== 'none')
    <div class="card border-warning">
        <div class="card-header fw-semibold bg-warning bg-opacity-10">
            <i class="bi bi-cash-coin me-2"></i>Commission Summary
        </div>
        <div class="card-body">
            @php
                $pending  = $commissions->where('status', 'pending');
                $approved = $commissions->where('status', 'approved');
                $paid     = $commissions->where('status', 'paid');
            @endphp
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Pending Review</span>
                <span class="fw-semibold">${{ number_format($pending->sum('amount'), 2) }} <small class="text-muted">({{ $pending->count() }})</small></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Approved</span>
                <span class="fw-semibold text-info">${{ number_format($approved->sum('amount'), 2) }} <small class="text-muted">({{ $approved->count() }})</small></span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted small">Paid Out</span>
                <span class="fw-semibold text-success">${{ number_format($paid->sum('amount'), 2) }} <small class="text-muted">({{ $paid->count() }})</small></span>
            </div>

            @if($pending->count() + $approved->count() > 0)
            <form action="{{ route('settings.referrals.pay-all', $referralSource) }}" method="POST">
                @csrf
                <input type="text" name="notes" class="form-control form-control-sm mb-2"
                       placeholder="Payment note (check #, transfer ID…)">
                <button type="submit" class="btn btn-success btn-sm w-100"
                        onclick="return confirm('Mark all {{ $pending->count() + $approved->count() }} open commissions as paid?')">
                    <i class="bi bi-check-all me-1"></i>Pay All Open
                    (${{ number_format($pending->sum('amount') + $approved->sum('amount'), 2) }})
                </button>
            </form>
            @else
            <div class="text-success small text-center"><i class="bi bi-check-circle-fill me-1"></i>All commissions paid</div>
            @endif
        </div>
    </div>
    @endif

</div>

{{-- ── Right: Jobs + Commissions tabs ── --}}
<div class="col-lg-8">
    <ul class="nav nav-tabs mb-3" id="partnerTabs">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabJobs">
                <i class="bi bi-truck me-1"></i>Jobs <span class="badge bg-secondary ms-1">{{ $stats['total_jobs'] }}</span>
            </button>
        </li>
        @if($referralSource->commission_type !== 'none')
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabCommissions">
                <i class="bi bi-cash-coin me-1"></i>Commissions
                @if($stats['commission_pending'] > 0)
                <span class="badge bg-warning text-dark ms-1">${{ number_format($stats['commission_pending'], 0) }}</span>
                @endif
            </button>
        </li>
        @endif
    </ul>

    <div class="tab-content">

        {{-- Jobs Tab --}}
        <div class="tab-pane fade show active" id="tabJobs">
            <div class="card">
                <div class="card-body p-0">
                    @if($jobs->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-truck" style="font-size:2.5rem;display:block;margin-bottom:12px;"></i>
                        <p>No jobs from this partner yet. Share their referral link to get started.</p>
                    </div>
                    @else
                    <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Revenue</th>
                                <th>Commission</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($jobs as $job)
                        @php
                        $statusColors = [
                            'pending'    => '#e2e3e5,#333',
                            'dispatched' => '#fff3cd,#856404',
                            'en_route'   => '#cff4fc,#0c5460',
                            'picked_up'  => '#cfe2ff,#084298',
                            'in_shop'    => '#d1e7dd,#0a3622',
                            'completed'  => '#1a1a1a,white',
                            'cancelled'  => '#f8d7da,#721c24',
                        ];
                        [$bg, $col] = explode(',', $statusColors[$job->status] ?? '#e2e3e5,#333');
                        @endphp
                        <tr>
                            <td class="text-muted small">#{{ $job->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $job->customer_name }}</div>
                                <div class="small text-muted">{{ $job->customer_phone }}</div>
                            </td>
                            <td class="small">{{ $job->vehicle_description }}</td>
                            <td class="small">{{ Str::limit($job->service_type, 30) }}</td>
                            <td>
                                <span class="job-status-badge" style="background:{{ $bg }};color:{{ $col }};">
                                    {{ $job->status_label }}
                                </span>
                            </td>
                            <td class="small">
                                @if($job->total_amount > 0)
                                    ${{ number_format($job->total_amount, 2) }}
                                    @if($job->payment_status === 'paid')
                                        <span class="text-success small"><i class="bi bi-check-circle-fill"></i></span>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="small">
                                @if($job->commission)
                                    <span class="status-pill status-{{ $job->commission->status }}">
                                        ${{ number_format($job->commission->amount, 2) }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pickup-jobs.show', $job) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                    </div>
                    <div class="p-3">
                        {{ $jobs->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Commissions Tab --}}
        @if($referralSource->commission_type !== 'none')
        <div class="tab-pane fade" id="tabCommissions">
            <div class="card">
                <div class="card-body p-0">
                    @if($commissions->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-cash-coin" style="font-size:2.5rem;display:block;margin-bottom:12px;"></i>
                        <p>No commissions yet. They are created automatically when a referred job is paid in full.</p>
                    </div>
                    @else
                    <table class="table commission-row mb-0">
                        <thead>
                            <tr>
                                <th>Job</th>
                                <th>Job Revenue</th>
                                <th>Commission</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($commissions as $comm)
                        <tr>
                            <td>
                                <a href="{{ route('pickup-jobs.show', $comm->pickup_job_id) }}" class="small">#{{ $comm->pickup_job_id }}</a>
                                @if($comm->pickupJob)
                                <div class="small text-muted">{{ $comm->pickupJob->customer_name }}</div>
                                @endif
                            </td>
                            <td>${{ number_format($comm->job_revenue, 2) }}</td>
                            <td class="fw-bold">${{ number_format($comm->amount, 2) }}</td>
                            <td><span class="status-pill status-{{ $comm->status }}">{{ ucfirst($comm->status) }}</span></td>
                            <td class="small text-muted">
                                {{ $comm->created_at->format('M j, Y') }}
                                @if($comm->paid_at)
                                    <br>Paid {{ $comm->paid_at->format('M j, Y') }}
                                @endif
                            </td>
                            <td>
                                @if($comm->status === 'pending')
                                <form action="{{ route('settings.commissions.approve', $comm) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-info">Approve</button>
                                </form>
                                @endif
                                @if(in_array($comm->status, ['pending','approved']))
                                <form action="{{ route('settings.commissions.pay', $comm) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success">Mark Paid</button>
                                </form>
                                @endif
                                @if($comm->notes)
                                <div class="small text-muted mt-1">{{ $comm->notes }}</div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

</div>

{{-- ── Edit Modal ── --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Partner — {{ $referralSource->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('settings.referrals.update', $referralSource) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Shop / Company Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ $referralSource->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Name</label>
                            <input type="text" name="contact_name" class="form-control" value="{{ $referralSource->contact_name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $referralSource->email }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ $referralSource->phone }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Address</label>
                            <input type="text" name="company_address" class="form-control" value="{{ $referralSource->company_address }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Website</label>
                            <input type="url" name="company_website" class="form-control" value="{{ $referralSource->company_website }}" placeholder="https://…">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Internal Notes</label>
                            <textarea name="notes" class="form-control" rows="2">{{ $referralSource->notes }}</textarea>
                        </div>

                        <div class="col-12"><hr class="my-1"><h6 class="text-muted" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Commission Settings</h6></div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Commission Type</label>
                            <select name="commission_type" class="form-select">
                                <option value="none"       {{ $referralSource->commission_type === 'none'       ? 'selected':'' }}>No Commission</option>
                                <option value="percentage" {{ $referralSource->commission_type === 'percentage' ? 'selected':'' }}>Percentage of Job</option>
                                <option value="flat"       {{ $referralSource->commission_type === 'flat'       ? 'selected':'' }}>Flat Amount per Job</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Rate (% or $)</label>
                            <input type="number" name="commission_rate" class="form-control" step="0.01" min="0" value="{{ $referralSource->commission_rate }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Commission Notes</label>
                            <input type="text" name="commission_notes" class="form-control" value="{{ $referralSource->commission_notes }}" placeholder="e.g. Paid monthly">
                        </div>

                        <div class="col-12"><hr class="my-1"><h6 class="text-muted" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Settings</h6></div>

                        <div class="col-12 d-flex gap-4 flex-wrap">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $referralSource->is_active ? 'checked':'' }}>
                                <label class="form-check-label">Active</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="requires_approval" value="1" {{ $referralSource->requires_approval ? 'checked':'' }}>
                                <label class="form-check-label">Require Approval</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notify_on_updates" value="1" {{ $referralSource->notify_on_updates ? 'checked':'' }}>
                                <label class="form-check-label">Email Status Updates</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Partner Logo (optional)</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            @if($referralSource->logo_path)
                            <img src="{{ Storage::url($referralSource->logo_path) }}" style="height:40px;margin-top:6px;border-radius:4px;">
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <form action="{{ route('settings.referrals.destroy', $referralSource) }}" method="POST" class="d-inline ms-2"
                          onsubmit="return confirm('Delete this partner? Their historical jobs will be preserved.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Delete Partner</button>
                    </form>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyUrl(url, btn) {
    navigator.clipboard.writeText(url).then(() => {
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Copied!';
        setTimeout(() => btn.innerHTML = '<i class="bi bi-clipboard me-1"></i>Copy URL', 2000);
    });
}
</script>
@endpush

@endsection
