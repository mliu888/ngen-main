<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice — Job #{{ $pickupJob->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brand:#FF4C1C; }
        body { font-family:'Segoe UI',Tahoma,sans-serif; background:white; color:#1a1a1a; }
        .inv-header { border-bottom:4px solid var(--brand); padding-bottom:20px; margin-bottom:28px; }
        .shop-name { font-size:2rem; font-weight:900; color:var(--brand); }
        .inv-number { font-size:1.4rem; font-weight:700; color:#1a1a1a; }
        .label { font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; color:#999; }
        .info-block { font-size:.9rem; }
        table { font-size:.9rem; }
        thead th { background:#f8f9fa; font-weight:700; }
        .total-row td { font-weight:700; font-size:1rem; }
        .grand-total td { font-weight:900; font-size:1.2rem; color:var(--brand); border-top:3px solid var(--brand); }
        .sig-box { border:1px solid #dee2e6; border-radius:8px; padding:8px; min-height:70px; }
        .paid-stamp { position:absolute; top:0; right:0; background:#d1e7dd; color:#0a3622; border-radius:50%; width:110px; height:110px; display:flex; flex-direction:column; align-items:center; justify-content:center; font-weight:900; font-size:1.2rem; transform:rotate(12deg); border:3px solid #0a3622; line-height:1.2; }
        @media print {
            .no-print { display:none !important; }
            body { font-size:12px; }
        }
    </style>
</head>
<body class="p-4">

<div class="no-print mb-3">
    <button onclick="window.print()" class="btn btn-primary me-2">
        <i class="bi bi-printer"></i> Print / Save PDF
    </button>
    <a href="{{ route('pickup-jobs.show', $pickupJob) }}" class="btn btn-outline-secondary">← Back to Job</a>
</div>

<div class="position-relative">
    {{-- PAID stamp --}}
    @if($pickupJob->payment_status === 'paid')
    <div class="paid-stamp">PAID<span style="font-size:.7rem;">IN FULL</span></div>
    @endif

    {{-- Header --}}
    <div class="inv-header d-flex justify-content-between align-items-end">
        <div>
            <div class="shop-name">{{ \App\Models\AppSetting::get('shop_name','Russell Tire') }}</div>
            <div class="text-muted" style="font-size:.85rem;">{{ \App\Models\AppSetting::get('shop_phone','901-357-2348') }}</div>
        </div>
        <div class="text-end">
            <div class="inv-number">Invoice #{{ $pickupJob->id }}</div>
            <div class="text-muted small">Date: {{ now()->format('M j, Y') }}</div>
            @if($pickupJob->expected_completion_at)
            <div class="text-muted small">Due: {{ $pickupJob->expected_completion_at->format('M j, Y') }}</div>
            @endif
        </div>
    </div>

    {{-- Bill To / Vehicle --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="label mb-1">Bill To</div>
            <div class="info-block">
                <div class="fw-bold">{{ $pickupJob->customer_name }}</div>
                @if($pickupJob->customer_phone)<div>{{ $pickupJob->customer_phone }}</div>@endif
                @if($pickupJob->customer_address)<div>{{ $pickupJob->customer_address }}</div>@endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="label mb-1">Vehicle</div>
            <div class="info-block">
                <div class="fw-bold">{{ $pickupJob->vehicle_description }}</div>
                @if($pickupJob->vehicle_color)<div>Color: {{ $pickupJob->vehicle_color }}</div>@endif
                @if($pickupJob->vehicle_license_plate)<div>Plate: {{ $pickupJob->vehicle_license_plate }}</div>@endif
                @if($pickupJob->vehicle_vin)<div class="text-muted small" style="font-family:monospace;">VIN: {{ $pickupJob->vehicle_vin }}</div>@endif
            </div>
        </div>
    </div>

    {{-- Service --}}
    <div class="mb-3 p-3 bg-light rounded">
        <div class="label">Service</div>
        <div class="fw-semibold">{{ $pickupJob->service_type }}</div>
        @if($pickupJob->rim_count || $pickupJob->rim_size)
        <div class="small text-muted">{{ $pickupJob->rim_count ? $pickupJob->rim_count.'× ' : '' }}{{ $pickupJob->rim_size }}</div>
        @endif
    </div>

    {{-- Line Items --}}
    <table class="table table-bordered mb-4">
        <thead>
            <tr>
                <th style="width:50%">Description</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pickupJob->line_items ?? [] as $item)
            <tr>
                <td>{{ $item['desc'] }}</td>
                <td class="text-center">{{ $item['qty'] }}</td>
                <td class="text-end">${{ number_format($item['unit_price'],2) }}</td>
                <td class="text-end">${{ number_format($item['total'],2) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-muted text-center">{{ $pickupJob->service_type }}</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end text-muted">Subtotal</td>
                <td class="text-end">${{ number_format($pickupJob->subtotal,2) }}</td>
            </tr>
            @if($pickupJob->discount_amount > 0)
            <tr>
                <td colspan="3" class="text-end text-muted">Discount</td>
                <td class="text-end text-danger">−${{ number_format($pickupJob->discount_amount,2) }}</td>
            </tr>
            @endif
            @if($pickupJob->tax_rate > 0)
            <tr>
                <td colspan="3" class="text-end text-muted">Tax ({{ $pickupJob->tax_rate }}%)</td>
                <td class="text-end">${{ number_format($pickupJob->tax_amount,2) }}</td>
            </tr>
            @endif
            <tr class="grand-total">
                <td colspan="3" class="text-end">Total Due</td>
                <td class="text-end">${{ number_format($pickupJob->total_amount,2) }}</td>
            </tr>
            @if($pickupJob->amount_paid > 0)
            <tr>
                <td colspan="3" class="text-end text-muted">Amount Paid ({{ ucwords(str_replace('_',' ',$pickupJob->payment_method ?? '')) }})</td>
                <td class="text-end text-success">−${{ number_format($pickupJob->amount_paid,2) }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="3" class="text-end">Balance Due</td>
                <td class="text-end {{ $pickupJob->total_amount - $pickupJob->amount_paid <= 0 ? 'text-success' : 'text-danger' }}">
                    ${{ number_format(max(0, $pickupJob->total_amount - $pickupJob->amount_paid),2) }}
                </td>
            </tr>
            @endif
        </tfoot>
    </table>

    {{-- Signatures --}}
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="label mb-1">Customer Signature (Pickup Authorization)</div>
            <div class="sig-box">
                @if($pickupJob->pickup_signature)
                <img src="{{ Storage::url($pickupJob->pickup_signature) }}" style="max-height:60px;">
                @endif
            </div>
            <div style="font-size:.75rem;color:#999;margin-top:4px;">Date: _______________</div>
        </div>
        <div class="col-md-6">
            <div class="label mb-1">Customer Signature (Drop-off / Acceptance)</div>
            <div class="sig-box">
                @if($pickupJob->dropoff_signature)
                <img src="{{ Storage::url($pickupJob->dropoff_signature) }}" style="max-height:60px;">
                @endif
            </div>
            <div style="font-size:.75rem;color:#999;margin-top:4px;">Date: _______________</div>
        </div>
    </div>

    @if($pickupJob->admin_notes || $pickupJob->driver_notes)
    <div class="mt-4 p-3 bg-light rounded">
        <div class="label mb-1">Notes</div>
        @if($pickupJob->admin_notes)<p class="mb-1 small">{{ $pickupJob->admin_notes }}</p>@endif
        @if($pickupJob->driver_notes)<p class="mb-0 small">{{ $pickupJob->driver_notes }}</p>@endif
    </div>
    @endif

    <div class="text-center text-muted mt-4" style="font-size:.8rem;">
        Thank you for your business! — {{ \App\Models\AppSetting::get('shop_name','Russell Tire') }} &bull; {{ \App\Models\AppSetting::get('shop_phone','') }}
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</body>
</html>
