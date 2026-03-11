@extends('layouts.app')
@section('title', 'Referral Partners')

@push('styles')
<style>
    .partner-row { transition: background .1s; }
    .partner-row:hover { background: #f8f9fa; }
    .qr-thumb { width:60px; height:60px; border-radius:6px; border:1px solid #dee2e6; }
    .commission-badge { border-radius:20px; padding:3px 9px; font-size:.72rem; font-weight:700; }
    .stat-mini { text-align:center; }
    .stat-mini .n { font-size:1.2rem; font-weight:800; line-height:1; }
    .stat-mini .l { font-size:.65rem; text-transform:uppercase; color:#aaa; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('settings.index') }}">Settings</a></li>
                <li class="breadcrumb-item active">Referral Partners</li>
            </ol>
        </nav>
        <h2 class="mb-0">Referral Partners</h2>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle me-1"></i>Add Partner
    </button>
</div>

@if($sources->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-people" style="font-size:3.5rem;display:block;margin-bottom:16px;color:#dee2e6;"></i>
        <h5 class="mb-2">No Referral Partners Yet</h5>
        <p class="mb-4">Add body shops, dealers, or tech partners. Each gets a unique referral URL and printable business cards with a QR code.</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle me-1"></i>Add First Partner
        </button>
    </div>
</div>
@else
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:70px;">QR</th>
                    <th>Partner</th>
                    <th class="text-center">Jobs</th>
                    <th class="text-center">Completed</th>
                    <th>Commission</th>
                    <th>Owed</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($sources as $src)
            <tr class="partner-row">
                <td>
                    <a href="{{ route('settings.referrals.show', $src) }}">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&margin=1&data={{ urlencode($src->referral_url) }}"
                             class="qr-thumb" alt="QR">
                    </a>
                </td>
                <td>
                    <a href="{{ route('settings.referrals.show', $src) }}" class="text-decoration-none">
                        <div class="fw-semibold text-dark">{{ $src->name }}</div>
                    </a>
                    @if($src->contact_name)<div class="small text-muted">{{ $src->contact_name }}</div>@endif
                    @if($src->email)<div class="small text-muted">{{ $src->email }}</div>@endif
                </td>
                <td class="text-center"><span class="badge bg-secondary">{{ $src->pickup_jobs_count }}</span></td>
                <td class="text-center"><span class="badge" style="background:#d1e7dd;color:#0a3622;">{{ $src->completed_count }}</span></td>
                <td>
                    @if($src->commission_type !== 'none')
                        <span class="commission-badge" style="background:#fff3cd;color:#856404;">
                            {{ $src->commission_label }}
                        </span>
                    @else
                        <span class="text-muted small">None</span>
                    @endif
                </td>
                <td>
                    @if($src->pending_commission > 0)
                        <span class="commission-badge" style="background:#fde8e8;color:#b91c1c;">
                            ${{ number_format($src->pending_commission, 2) }}
                        </span>
                    @else
                        <span class="text-muted small">—</span>
                    @endif
                </td>
                <td>
                    @if($src->is_active)
                        <span class="badge" style="background:#d1e7dd;color:#0a3622;">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('settings.referrals.show', $src) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye me-1"></i>View
                        </a>
                        <a href="{{ route('settings.referrals.card', $src) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Print cards">
                            <i class="bi bi-printer"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-secondary" onclick="copyUrl('{{ $src->referral_url }}', this)" title="Copy referral URL">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
@endif

{{-- ── Add Partner Modal ── --}}
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Add Referral Partner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('settings.referrals.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Shop / Company Name *</label>
                            <input type="text" name="name" class="form-control" required
                                   placeholder="ABC Body Shop" value="{{ old('name') }}">
                            <div class="form-text">Generates their unique referral URL automatically.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Name</label>
                            <input type="text" name="contact_name" class="form-control"
                                   placeholder="John Smith" value="{{ old('contact_name') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Notification Email</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="john@bodyshop.com" value="{{ old('email') }}">
                            <div class="form-text">Receives job status updates.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                   placeholder="901-555-0100" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Address</label>
                            <input type="text" name="company_address" class="form-control"
                                   placeholder="123 Main St, Memphis, TN" value="{{ old('company_address') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Website</label>
                            <input type="url" name="company_website" class="form-control"
                                   placeholder="https://…" value="{{ old('company_website') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Internal Notes</label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="Partner since 2024, preferred customer…">{{ old('notes') }}</textarea>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <h6 class="text-muted mb-3" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Commission</h6>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Commission Type</label>
                            <select name="commission_type" class="form-select" id="commTypeSelect">
                                <option value="none"       {{ old('commission_type','none') === 'none'       ? 'selected':'' }}>No Commission</option>
                                <option value="percentage" {{ old('commission_type','none') === 'percentage' ? 'selected':'' }}>% of Job Revenue</option>
                                <option value="flat"       {{ old('commission_type','none') === 'flat'       ? 'selected':'' }}>Flat $ per Job</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="commRateWrap" style="display:none;">
                            <label class="form-label fw-semibold" id="commRateLabel">Rate</label>
                            <div class="input-group">
                                <span class="input-group-text" id="commRatePrefix">%</span>
                                <input type="number" name="commission_rate" class="form-control" step="0.01" min="0"
                                       placeholder="0.00" value="{{ old('commission_rate') }}">
                            </div>
                        </div>
                        <div class="col-md-4" id="commNotesWrap" style="display:none;">
                            <label class="form-label fw-semibold">Notes</label>
                            <input type="text" name="commission_notes" class="form-control"
                                   placeholder="Paid monthly, check…" value="{{ old('commission_notes') }}">
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <div class="d-flex gap-4 flex-wrap">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" checked>
                                    <label class="form-check-label" for="isActive">Active</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="requires_approval" value="1" id="reqApproval">
                                    <label class="form-check-label" for="reqApproval">Require Admin Approval</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="notify_on_updates" value="1" id="notifyUpd" checked>
                                    <label class="form-check-label" for="notifyUpd">Email Status Updates</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Partner</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyUrl(url, btn) {
    navigator.clipboard.writeText(url).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2"></i>';
        setTimeout(() => btn.innerHTML = orig, 2000);
    });
}

// Commission type toggle
const commTypeSelect = document.getElementById('commTypeSelect');
const commRateWrap   = document.getElementById('commRateWrap');
const commNotesWrap  = document.getElementById('commNotesWrap');
const commRatePrefix = document.getElementById('commRatePrefix');

function updateCommFields() {
    const val = commTypeSelect.value;
    commRateWrap.style.display  = val !== 'none' ? '' : 'none';
    commNotesWrap.style.display = val !== 'none' ? '' : 'none';
    commRatePrefix.textContent  = val === 'percentage' ? '%' : '$';
}
commTypeSelect.addEventListener('change', updateCommFields);
updateCommFields();

// Auto-open modal if validation failed
@if($errors->any())
    new bootstrap.Modal(document.getElementById('addModal')).show();
@endif
</script>
@endpush

@endsection
