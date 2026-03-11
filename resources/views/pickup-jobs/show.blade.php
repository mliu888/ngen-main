@extends('layouts.app')

@section('title', 'Pickup Job #{{ $pickupJob->id }}')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="bi bi-truck"></i> Pickup Job #{{ $pickupJob->id }}
            <span class="badge bg-{{ $pickupJob->status_color }} ms-2" style="font-size:.7em;">
                {{ $pickupJob->status_label }}
            </span>
        </h1>
        <p class="text-muted mb-0">Created {{ $pickupJob->created_at->format('M j, Y g:i A') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('driver.show', $pickupJob) }}" class="btn btn-outline-secondary" target="_blank">
            <i class="bi bi-phone"></i> Driver View
        </a>
        <a href="{{ route('pickup-jobs.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    {{-- Left column --}}
    <div class="col-lg-8">

        {{-- Customer --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white"><h6 class="mb-0"><i class="bi bi-person"></i> Customer</h6></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label class="text-muted small">Name</label>
                        <p class="mb-0"><strong>{{ $pickupJob->customer_name }}</strong></p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small">Phone</label>
                        <p class="mb-0"><a href="tel:{{ $pickupJob->customer_phone }}">{{ $pickupJob->customer_phone }}</a></p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small">Pickup Address</label>
                        <p class="mb-0">{{ $pickupJob->customer_address ?: '—' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Vehicle --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-car-front"></i> Vehicle</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="text-muted small">Vehicle</label>
                        <p class="mb-0"><strong>{{ $pickupJob->vehicle_description }}</strong></p>
                        @if($pickupJob->vehicle_color)
                            <small class="text-muted">{{ $pickupJob->vehicle_color }}</small>
                        @endif
                    </div>
                    <div class="col-md-3">
                        <label class="text-muted small">License Plate</label>
                        <p class="mb-0">{{ $pickupJob->vehicle_license_plate ?: '—' }}</p>
                    </div>
                    <div class="col-md-5">
                        <label class="text-muted small">VIN</label>
                        <p class="mb-0" style="font-family:monospace;letter-spacing:1px;">
                            {{ $pickupJob->vehicle_vin ?: '—' }}
                        </p>
                    </div>
                    @if($pickupJob->vehicle_mileage)
                    <div class="col-md-3">
                        <label class="text-muted small">Mileage (at pickup)</label>
                        <p class="mb-0">{{ number_format($pickupJob->vehicle_mileage) }} mi</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Rims --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-circle"></i> Rim &amp; Wheel Details</h6></div>
            <div class="card-body">
                @if($pickupJob->rim_count || $pickupJob->rim_size || $pickupJob->rim_description)
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="text-muted small">Qty</label>
                        <p class="mb-0 fw-bold">{{ $pickupJob->rim_count ?? '—' }}</p>
                    </div>
                    <div class="col-md-2">
                        <label class="text-muted small">Size</label>
                        <p class="mb-0 fw-bold">{{ $pickupJob->rim_size ?: '—' }}</p>
                    </div>
                    <div class="col-md-3">
                        <label class="text-muted small">Bolt Pattern</label>
                        <p class="mb-0">{{ $pickupJob->rim_bolt_pattern ?: '—' }}</p>
                    </div>
                    <div class="col-md-2">
                        <label class="text-muted small">Offset</label>
                        <p class="mb-0">{{ $pickupJob->rim_offset ?: '—' }}</p>
                    </div>
                    <div class="col-md-3">
                        <label class="text-muted small">Material</label>
                        <p class="mb-0">{{ $pickupJob->rim_material ? ucfirst(str_replace('_',' ',$pickupJob->rim_material)) : '—' }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small">Condition</label>
                        @php
                        $condColor = ['unknown'=>'secondary','good'=>'success','fair'=>'warning','damaged'=>'danger','severe'=>'dark'];
                        @endphp
                        <p class="mb-0">
                            <span class="badge bg-{{ $condColor[$pickupJob->rim_condition] ?? 'secondary' }}">
                                {{ ucfirst($pickupJob->rim_condition) }}
                            </span>
                        </p>
                    </div>
                    @if($pickupJob->rim_description)
                    <div class="col-12">
                        <label class="text-muted small">Description / Notes</label>
                        <p class="mb-0">{{ $pickupJob->rim_description }}</p>
                    </div>
                    @endif
                    @if($pickupJob->rim_damage_notes)
                    <div class="col-12">
                        <label class="text-muted small">Damage Notes</label>
                        <div class="border rounded p-2 bg-light">{{ $pickupJob->rim_damage_notes }}</div>
                    </div>
                    @endif
                </div>
                @else
                    <p class="text-muted mb-0">Rim details not yet filled in — driver will complete at pickup.</p>
                @endif
            </div>
        </div>

        {{-- Pricing / Line Items --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-receipt me-1"></i>Pricing</h6>
                <a href="{{ route('pickup-jobs.invoice', $pickupJob) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-printer me-1"></i>Print Invoice
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('pickup-jobs.update-pricing', $pickupJob) }}" method="POST" id="pricingForm">
                    @csrf @method('PATCH')

                    <div id="lineItems">
                        @foreach(($pickupJob->line_items ?? []) as $i => $item)
                        <div class="line-item row g-2 mb-2 align-items-center">
                            <div class="col-md-5">
                                <input type="text" name="line_items[{{ $i }}][desc]" class="form-control form-control-sm"
                                       placeholder="Description" value="{{ $item['desc'] }}">
                            </div>
                            <div class="col-md-2">
                                <input type="number" name="line_items[{{ $i }}][qty]" class="form-control form-control-sm qty-input"
                                       placeholder="Qty" step="0.5" value="{{ $item['qty'] }}" min="0">
                            </div>
                            <div class="col-md-3">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="line_items[{{ $i }}][unit_price]" class="form-control price-input"
                                           placeholder="0.00" step="0.01" value="{{ $item['unit_price'] }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-1 text-end fw-bold line-total">${{ number_format($item['total'],2) }}</div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-line">×</button>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-sm btn-outline-secondary mb-3" id="addLine">
                        <i class="bi bi-plus"></i> Add Line Item
                    </button>

                    <div class="row g-2 justify-content-end">
                        <div class="col-md-5">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted small">Subtotal</span>
                                <span id="displaySubtotal">${{ number_format($pickupJob->subtotal,2) }}</span>
                            </div>
                            <div class="d-flex gap-2 mb-1 align-items-center">
                                <label class="text-muted small mb-0" style="white-space:nowrap;">Discount ($)</label>
                                <input type="number" name="discount_amount" class="form-control form-control-sm"
                                       step="0.01" min="0" value="{{ $pickupJob->discount_amount }}" id="discountInput">
                            </div>
                            <div class="d-flex gap-2 mb-1 align-items-center">
                                <label class="text-muted small mb-0" style="white-space:nowrap;">Tax Rate (%)</label>
                                <input type="number" name="tax_rate" class="form-control form-control-sm"
                                       step="0.01" min="0" max="100" value="{{ $pickupJob->tax_rate }}" id="taxRateInput">
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted small">Tax</span>
                                <span id="displayTax">${{ number_format($pickupJob->tax_amount,2) }}</span>
                            </div>
                            <hr class="my-1">
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span id="displayTotal" style="color:var(--primary-color);">${{ number_format($pickupJob->total_amount,2) }}</span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm mt-3">
                        <i class="bi bi-save me-1"></i>Save Pricing
                    </button>
                </form>
            </div>
        </div>

        {{-- Driver Notes --}}
        @if($pickupJob->driver_notes)
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-chat-left-text"></i> Driver Notes</h6></div>
            <div class="card-body">
                <p class="mb-0">{{ $pickupJob->driver_notes }}</p>
            </div>
        </div>
        @endif

        {{-- Photos --}}
        @if($pickupJob->photos && count($pickupJob->photos) > 0)
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-images"></i> Pickup Photos</h6></div>
            <div class="card-body">
                <div class="row g-2">
                    @foreach($pickupJob->photos as $photo)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ Storage::url($photo) }}" target="_blank">
                            <img src="{{ Storage::url($photo) }}" class="img-fluid rounded" style="aspect-ratio:1;object-fit:cover;">
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>

    {{-- Right sidebar --}}
    <div class="col-lg-4">

        {{-- Timeline --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-clock-history"></i> Timeline</h6></div>
            <div class="card-body p-3">
                @php
                $steps = [
                    ['label'=>'Job Created',   'time'=>$pickupJob->created_at,       'done'=>true],
                    ['label'=>'Dispatched',    'time'=>null,                          'done'=>in_array($pickupJob->status,['dispatched','en_route','picked_up','in_shop','completed'])],
                    ['label'=>'Scheduled Pickup','time'=>$pickupJob->scheduled_pickup,'done'=>$pickupJob->scheduled_pickup !== null],
                    ['label'=>'Picked Up',     'time'=>$pickupJob->actual_pickup_at,  'done'=>$pickupJob->actual_pickup_at !== null],
                    ['label'=>'In Shop',       'time'=>$pickupJob->in_shop_at,        'done'=>$pickupJob->in_shop_at !== null],
                    ['label'=>'Completed',     'time'=>null,                          'done'=>$pickupJob->status === 'completed'],
                ];
                @endphp
                @foreach($steps as $step)
                <div class="d-flex gap-2 mb-2">
                    <div style="width:20px;text-align:center;">
                        @if($step['done'])
                            <i class="bi bi-check-circle-fill text-success"></i>
                        @else
                            <i class="bi bi-circle text-muted"></i>
                        @endif
                    </div>
                    <div>
                        <div class="fw-semibold" style="font-size:.85rem;">{{ $step['label'] }}</div>
                        @if($step['time'])
                            <div class="text-muted" style="font-size:.75rem;">{{ $step['time']->format('M j, g:i A') }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Status Update --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-flag"></i> Update Status</h6></div>
            <div class="card-body">
                <form action="{{ route('pickup-jobs.update-status', $pickupJob) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-2" required>
                        @foreach(['pending','dispatched','en_route','picked_up','in_shop','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $pickupJob->status === $s ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_',' ',$s)) }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
            </div>
        </div>

        {{-- Assign Driver --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-person-badge"></i> Driver</h6></div>
            <div class="card-body">
                <form action="{{ route('pickup-jobs.assign-driver', $pickupJob) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="assigned_driver_id" class="form-select mb-2" required>
                        <option value="">— Select Driver —</option>
                        @foreach($drivers as $d)
                        <option value="{{ $d->id }}" {{ $pickupJob->assigned_driver_id == $d->id ? 'selected' : '' }}>
                            {{ $d->name }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-outline-primary w-100">Assign &amp; Dispatch</button>
                </form>
            </div>
        </div>

        {{-- Payment --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-credit-card me-1"></i>Payment</h6>
                @php
                $payColors = ['unpaid'=>'danger','partial'=>'warning','paid'=>'success'];
                $payColor  = $payColors[$pickupJob->payment_status] ?? 'secondary';
                @endphp
                <span class="badge bg-{{ $payColor }}">{{ ucfirst($pickupJob->payment_status) }}</span>
            </div>
            <div class="card-body">
                @if($pickupJob->total_amount > 0)
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Total Due</span>
                    <strong>${{ number_format($pickupJob->total_amount, 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted small">Paid</span>
                    <strong class="text-success">${{ number_format($pickupJob->amount_paid, 2) }}</strong>
                </div>
                @else
                <p class="text-muted small">No pricing set — add line items above first.</p>
                @endif

                @php $valorEnabled = \App\Models\AppSetting::bool('valor_enabled'); @endphp

                @if($pickupJob->valorTransaction && $pickupJob->valorTransaction->isApproved())
                {{-- Valor EMV paid — show card details + void/refund buttons --}}
                @php $vt = $pickupJob->valorTransaction; @endphp
                <div class="alert alert-success py-2 mb-2" style="font-size:.82rem;">
                    <i class="bi bi-credit-card-fill me-1"></i>
                    <strong>{{ $vt->getFormattedCardNumber() }}</strong>
                    @if($vt->auth_code) &nbsp;· Auth: <code>{{ $vt->auth_code }}</code> @endif
                </div>
                <div class="d-flex gap-2">
                    @if($vt->canBeVoided())
                    <button class="btn btn-outline-warning btn-sm flex-fill" onclick="valorVoid({{ $vt->id }})">
                        <i class="bi bi-x-circle me-1"></i>Void
                    </button>
                    @endif
                    @if($vt->canBeRefunded())
                    <button class="btn btn-outline-danger btn-sm flex-fill" onclick="valorRefund({{ $vt->id }}, {{ $vt->amount }})">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Refund
                    </button>
                    @endif
                </div>
                @else
                <form action="{{ route('pickup-jobs.record-payment', $pickupJob) }}" method="POST" id="manualPaymentForm">
                    @csrf @method('PATCH')
                    <select name="payment_method" class="form-select form-select-sm mb-2" id="paymentMethodSelect" required>
                        <option value="">— Payment Method —</option>
                        <option value="cash"        {{ $pickupJob->payment_method == 'cash'        ? 'selected':'' }}>💵 Cash</option>
                        <option value="credit_card" {{ $pickupJob->payment_method == 'credit_card' ? 'selected':'' }}>💳 Credit Card / EMV</option>
                        <option value="debit_card"  {{ $pickupJob->payment_method == 'debit_card'  ? 'selected':'' }}>💳 Debit Card</option>
                        <option value="check"       {{ $pickupJob->payment_method == 'check'       ? 'selected':'' }}>📄 Check</option>
                        <option value="ach"         {{ $pickupJob->payment_method == 'ach'         ? 'selected':'' }}>🏦 ACH / Bank Transfer</option>
                        @if($valorEnabled)
                        <option value="valor_emv"   {{ $pickupJob->payment_method == 'valor_emv'   ? 'selected':'' }}>💳 Valor EMV (Terminal)</option>
                        @endif
                        <option value="other"       {{ $pickupJob->payment_method == 'other'       ? 'selected':'' }}>Other</option>
                    </select>
                    <div class="input-group input-group-sm mb-2" id="amountGroup">
                        <span class="input-group-text">$</span>
                        <input type="number" name="amount_paid" id="amountPaidInput" class="form-control" step="0.01" min="0"
                               value="{{ $pickupJob->amount_paid ?: ($pickupJob->total_amount ?: '') }}"
                               placeholder="Amount paid">
                    </div>
                    <input type="text" name="payment_notes" class="form-control form-control-sm mb-2"
                           placeholder="Notes (last 4, check #, etc.)" value="{{ $pickupJob->payment_notes }}">
                    <button type="submit" class="btn btn-success btn-sm w-100" id="recordPayBtn">
                        <i class="bi bi-check-circle me-1"></i>Record Payment
                    </button>
                    @if($valorEnabled)
                    <button type="button" class="btn btn-primary btn-sm w-100 mt-2 d-none" id="chargeTerminalBtn"
                            onclick="startValorPayment()">
                        <i class="bi bi-credit-card me-1"></i>Charge Terminal
                    </button>
                    @endif
                </form>

                @if($pickupJob->payment_status === 'paid')
                <div class="alert alert-success py-2 mt-2 mb-0" style="font-size:.8rem;">
                    <i class="bi bi-check-circle-fill me-1"></i>Paid in full via {{ ucwords(str_replace('_',' ',$pickupJob->payment_method)) }}
                </div>
                @endif
                @endif
            </div>
        </div>

        {{-- Signatures --}}
        @if($pickupJob->pickup_signature || $pickupJob->dropoff_signature)
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-pen me-1"></i>Signatures</h6></div>
            <div class="card-body">
                @if($pickupJob->pickup_signature)
                <div class="mb-2">
                    <div class="text-muted small mb-1">Pickup Signature</div>
                    <img src="{{ Storage::url($pickupJob->pickup_signature) }}" class="img-fluid border rounded" style="max-height:80px;">
                </div>
                @endif
                @if($pickupJob->dropoff_signature)
                <div>
                    <div class="text-muted small mb-1">Drop-off Signature</div>
                    <img src="{{ Storage::url($pickupJob->dropoff_signature) }}" class="img-fluid border rounded" style="max-height:80px;">
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Referral Source --}}
        @if($pickupJob->referralSource)
        <div class="card shadow-sm mb-4 border-info">
            <div class="card-header" style="background:#cff4fc;"><h6 class="mb-0"><i class="bi bi-people me-1"></i>Referred By</h6></div>
            <div class="card-body">
                <div class="fw-semibold">{{ $pickupJob->referralSource->name }}</div>
                @if($pickupJob->referralSource->contact_name)
                <div class="small text-muted">{{ $pickupJob->referralSource->contact_name }}</div>
                @endif
                @if($pickupJob->referralSource->email)
                <div class="small"><a href="mailto:{{ $pickupJob->referralSource->email }}">{{ $pickupJob->referralSource->email }}</a></div>
                @endif
                @if($pickupJob->referralSource->phone)
                <div class="small"><a href="tel:{{ $pickupJob->referralSource->phone }}">{{ $pickupJob->referralSource->phone }}</a></div>
                @endif

                @if($pickupJob->approval_status === 'pending_approval')
                <div class="alert alert-warning py-2 mt-2 mb-2" style="font-size:.82rem;">
                    <i class="bi bi-shield-exclamation me-1"></i> Awaiting approval before dispatch
                </div>
                <form action="{{ route('pickup-jobs.update-status', $pickupJob) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="pending">
                    <input type="hidden" name="approval_status" value="approved">
                    <button type="submit" class="btn btn-success btn-sm w-100">
                        <i class="bi bi-check-circle me-1"></i>Approve &amp; Allow Dispatch
                    </button>
                </form>
                @elseif($pickupJob->approval_status === 'approved')
                <span class="badge mt-2" style="background:#d1e7dd;color:#0a3622;"><i class="bi bi-check2 me-1"></i>Approved</span>
                @endif

                @if($pickupJob->tracking_token)
                <hr class="my-2">
                <div class="small text-muted mb-1">Partner tracking link:</div>
                <div class="d-flex gap-1">
                    <a href="{{ url('/track/'.$pickupJob->tracking_token) }}" target="_blank" class="btn btn-sm btn-outline-secondary flex-fill">
                        <i class="bi bi-geo-alt"></i> Track
                    </a>
                    <button class="btn btn-sm btn-outline-secondary"
                            onclick="navigator.clipboard.writeText('{{ url('/track/'.$pickupJob->tracking_token) }}');this.innerHTML='<i class=&quot;bi bi-check2&quot;></i>';"
                            title="Copy tracking link">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </div>
                @endif
            </div>
        </div>
        @elseif($pickupJob->tracking_token)
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-link-45deg me-1"></i>Tracking Link</h6></div>
            <div class="card-body">
                <div class="small text-muted mb-2">Share this link for live status tracking:</div>
                <div class="d-flex gap-1">
                    <a href="{{ url('/track/'.$pickupJob->tracking_token) }}" target="_blank" class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="bi bi-geo-alt me-1"></i>Open Tracker
                    </a>
                    <button class="btn btn-sm btn-outline-secondary"
                            onclick="navigator.clipboard.writeText('{{ url('/track/'.$pickupJob->tracking_token) }}');this.innerHTML='<i class=&quot;bi bi-check2&quot;></i>';"
                            title="Copy link">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </div>
            </div>
        </div>
        @endif

        {{-- Delete --}}
        <div class="card shadow-sm border-danger">
            <div class="card-body">
                <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="bi bi-trash"></i> Delete Job
                </button>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Pickup Job?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">This action cannot be undone.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('pickup-jobs.destroy', $pickupJob) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let lineIdx = {{ count($pickupJob->line_items ?? []) }};

function recalc() {
    let subtotal = 0;
    document.querySelectorAll('.line-item').forEach(row => {
        const qty   = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const tot   = qty * price;
        row.querySelector('.line-total').textContent = '$' + tot.toFixed(2);
        subtotal += tot;
    });
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    const taxRate  = parseFloat(document.getElementById('taxRateInput').value) || 0;
    const taxAmt   = (subtotal - discount) * (taxRate / 100);
    const total    = subtotal - discount + taxAmt;

    document.getElementById('displaySubtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('displayTax').textContent = '$' + Math.max(0, taxAmt).toFixed(2);
    document.getElementById('displayTotal').textContent = '$' + Math.max(0, total).toFixed(2);
}

document.getElementById('addLine').addEventListener('click', () => {
    const div = document.createElement('div');
    div.className = 'line-item row g-2 mb-2 align-items-center';
    div.innerHTML = `
        <div class="col-md-5"><input type="text" name="line_items[${lineIdx}][desc]" class="form-control form-control-sm" placeholder="Description"></div>
        <div class="col-md-2"><input type="number" name="line_items[${lineIdx}][qty]" class="form-control form-control-sm qty-input" placeholder="1" step="0.5" value="1" min="0"></div>
        <div class="col-md-3"><div class="input-group input-group-sm"><span class="input-group-text">$</span><input type="number" name="line_items[${lineIdx}][unit_price]" class="form-control price-input" placeholder="0.00" step="0.01" min="0"></div></div>
        <div class="col-md-1 text-end fw-bold line-total">$0.00</div>
        <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger remove-line">×</button></div>`;
    document.getElementById('lineItems').appendChild(div);
    div.querySelectorAll('input').forEach(i => i.addEventListener('input', recalc));
    div.querySelector('.remove-line').addEventListener('click', () => { div.remove(); recalc(); });
    lineIdx++;
});

document.querySelectorAll('.line-item input').forEach(i => i.addEventListener('input', recalc));
document.querySelectorAll('.remove-line').forEach(btn => btn.addEventListener('click', () => { btn.closest('.line-item').remove(); recalc(); }));
document.getElementById('discountInput').addEventListener('input', recalc);
document.getElementById('taxRateInput').addEventListener('input', recalc);

// ── Valor EMV payment flow ────────────────────────────────────────────────
@if(\App\Models\AppSetting::bool('valor_enabled'))
const payMethodSel = document.getElementById('paymentMethodSelect');
const chargeBtn    = document.getElementById('chargeTerminalBtn');
const recordBtn    = document.getElementById('recordPayBtn');

if (payMethodSel) {
    payMethodSel.addEventListener('change', function () {
        if (this.value === 'valor_emv') {
            chargeBtn && chargeBtn.classList.remove('d-none');
            recordBtn && recordBtn.classList.add('d-none');
        } else {
            chargeBtn && chargeBtn.classList.add('d-none');
            recordBtn && recordBtn.classList.remove('d-none');
        }
    });
}

let valorPollInterval = null;
let valorReqTxnId = null;
let valorEpi = null;

function startValorPayment() {
    const amount = parseFloat(document.getElementById('amountPaidInput').value);
    if (!amount || amount <= 0) {
        alert('Please enter the amount to charge.');
        return;
    }

    fetch('{{ route("payment.valor.initiate") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ pickup_job_id: {{ $pickupJob->id }}, amount })
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) {
            alert('Error: ' + data.message);
            return;
        }
        valorReqTxnId = data.req_txn_id;
        valorEpi = data.epi;

        document.getElementById('valorAmount').textContent = '$' + amount.toFixed(2);
        document.getElementById('valorEpi').textContent = valorEpi;
        document.getElementById('valorStatusMsg').textContent = 'Waiting for card…';

        new bootstrap.Modal(document.getElementById('valorModal')).show();
        startValorPoll(amount);
    })
    .catch(() => alert('Failed to connect to payment service.'));
}

function startValorPoll(amount) {
    let elapsed = 0;
    valorPollInterval = setInterval(() => {
        elapsed += 3;
        if (elapsed > 90) {
            stopValorPoll();
            document.getElementById('valorStatusMsg').textContent = 'Timed out. Please try again.';
            document.getElementById('valorStatusMsg').style.color = '#dc3545';
            return;
        }

        fetch('{{ route("payment.valor.status") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ req_txn_id: valorReqTxnId, epi: valorEpi, pickup_job_id: {{ $pickupJob->id }}, amount })
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'approved') {
                stopValorPoll();
                bootstrap.Modal.getInstance(document.getElementById('valorModal'))?.hide();
                const card = data.masked_pan || ('**** ' + (data.card_last4 || '????'));
                const auth = data.auth_code || '';
                showToast('Payment approved! Card: ' + card + (auth ? ' | Auth: ' + auth : ''), 'success');
                setTimeout(() => location.reload(), 2000);
            } else if (!data.success) {
                stopValorPoll();
                document.getElementById('valorStatusMsg').textContent = data.message || 'Payment declined.';
                document.getElementById('valorStatusMsg').style.color = '#dc3545';
            }
        })
        .catch(() => {}); // ignore transient errors, keep polling
    }, 3000);
}

function stopValorPoll() {
    if (valorPollInterval) { clearInterval(valorPollInterval); valorPollInterval = null; }
}

function cancelValorPayment() {
    stopValorPoll();
    if (!valorReqTxnId) return;
    fetch('{{ route("payment.valor.cancel") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ req_txn_id: valorReqTxnId, epi: valorEpi })
    }).finally(() => {
        bootstrap.Modal.getInstance(document.getElementById('valorModal'))?.hide();
    });
}

document.getElementById('valorModal')?.addEventListener('hidden.bs.modal', stopValorPoll);

function valorVoid(txnId) {
    if (!confirm('Void this transaction? This cannot be undone.')) return;
    fetch('{{ route("payment.valor.void") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ valor_transaction_id: txnId })
    }).then(r => r.json()).then(data => {
        showToast(data.message, data.success ? 'success' : 'danger');
        if (data.success) setTimeout(() => location.reload(), 1500);
    });
}

function valorRefund(txnId, amount) {
    const refundAmt = prompt('Enter refund amount (max $' + parseFloat(amount).toFixed(2) + '):', parseFloat(amount).toFixed(2));
    if (!refundAmt) return;
    fetch('{{ route("payment.valor.refund") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ valor_transaction_id: txnId, amount: parseFloat(refundAmt), reason: '' })
    }).then(r => r.json()).then(data => {
        showToast(data.message, data.success ? 'success' : 'danger');
        if (data.success) setTimeout(() => location.reload(), 1500);
    });
}

function showToast(msg, type) {
    const t = document.createElement('div');
    t.className = `alert alert-${type} position-fixed bottom-0 end-0 m-3 shadow`;
    t.style.zIndex = 9999;
    t.style.minWidth = '280px';
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 4000);
}
@endif
</script>

{{-- Valor payment polling modal --}}
@if(\App\Models\AppSetting::bool('valor_enabled'))
<div class="modal fade" id="valorModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-credit-card me-2"></i>Waiting for Payment</h5>
            </div>
            <div class="modal-body text-center py-4">
                <div style="font-size:3rem;margin-bottom:1rem;">💳</div>
                <p class="mb-1 fw-semibold">Tap, swipe, or insert card on terminal</p>
                <p class="text-muted small mb-3">Amount: <strong id="valorAmount"></strong> &nbsp;|&nbsp; EPI: <span id="valorEpi" style="font-family:monospace;"></span></p>
                <div class="progress mb-3" style="height:8px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" style="width:100%"></div>
                </div>
                <p id="valorStatusMsg" class="text-muted small mb-0">Waiting…</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-danger" onclick="cancelValorPayment()">
                    <i class="bi bi-x-circle me-1"></i>Cancel Transaction
                </button>
            </div>
        </div>
    </div>
</div>
@endif

@endpush

@endsection
