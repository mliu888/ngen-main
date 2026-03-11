@extends('portal.layouts.app')

@section('title', 'Invoice Details - Customer Portal')

@section('content')
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Invoice {{ $invoice->invoice_number }}</h5>
                <a href="{{ route('portal.invoice.download', $invoice) }}" class="btn btn-sm btn-primary" target="_blank">
                    <i class="bi bi-download me-1"></i>Download
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Invoice Date:</strong> {{ $invoice->invoice_date->format('F d, Y') }}</p>
                        <p><strong>Due Date:</strong> {{ $invoice->due_date ? $invoice->due_date->format('F d, Y') : 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Vehicle:</strong> {{ $invoice->vehicle->full_description ?? 'N/A' }}</p>
                        <p><strong>Status:</strong>
                            <span class="status-badge status-{{ $invoice->payment_status }}">
                                {{ ucfirst($invoice->payment_status) }}
                            </span>
                        </p>
                    </div>
                </div>

                @if($invoice->items->count() > 0)
                <h6 class="mt-4 mb-3">Line Items</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $item)
                            <tr>
                                <td>
                                    {{ $item->description }}
                                    @if($item->warranty_months || $item->warranty_miles)
                                    <br><small class="text-muted">
                                        Warranty: {{ $item->warranty_months }} months / {{ number_format($item->warranty_miles) }} miles
                                    </small>
                                    @endif
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end">${{ number_format($item->total, 2) }}</td>
                            </tr>
                            @endforeach

                            <tr>
                                <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                <td class="text-end">${{ number_format($invoice->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Tax:</strong></td>
                                <td class="text-end">${{ number_format($invoice->tax, 2) }}</td>
                            </tr>
                            @if($invoice->discount > 0)
                            <tr>
                                <td colspan="3" class="text-end"><strong>Discount:</strong></td>
                                <td class="text-end text-success">-${{ number_format($invoice->discount, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="table-active">
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td class="text-end"><strong>${{ number_format($invoice->total, 2) }}</strong></td>
                            </tr>
                            @if($invoice->paid > 0)
                            <tr>
                                <td colspan="3" class="text-end"><strong>Paid:</strong></td>
                                <td class="text-end text-success">${{ number_format($invoice->paid, 2) }}</td>
                            </tr>
                            <tr class="table-warning">
                                <td colspan="3" class="text-end"><strong>Balance Due:</strong></td>
                                <td class="text-end"><strong>${{ number_format($invoice->balance, 2) }}</strong></td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                @endif

                @if($invoice->notes)
                <div class="mt-4">
                    <h6>Notes:</h6>
                    <p class="text-muted">{{ $invoice->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0">Payment Information</h6>
            </div>
            <div class="card-body">
                @if($invoice->payment_status == 'paid')
                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong>Paid in Full</strong>
                        <p class="mb-0 mt-2">Amount: ${{ number_format($invoice->paid, 2) }}</p>
                        <p class="mb-0">Method: {{ ucfirst(str_replace('_', ' ', $invoice->payment_method)) }}</p>
                        @if($invoice->paid_date)
                        <p class="mb-0">Date: {{ $invoice->paid_date->format('M d, Y') }}</p>
                        @endif
                    </div>
                @else
                    <p><strong>Amount Due:</strong> <span class="text-danger">${{ number_format($invoice->balance, 2) }}</span></p>
                    <p class="text-muted small">Please contact us to make a payment.</p>
                    <a href="tel:901-357-2348" class="btn btn-primary w-100">
                        <i class="bi bi-telephone me-2"></i>Call to Pay
                    </a>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Contact Us</h6>
            </div>
            <div class="card-body">
                <p class="mb-2"><i class="bi bi-telephone me-2"></i>901-357-2348</p>
                <p class="mb-2"><i class="bi bi-geo-alt me-2"></i>Memphis, TN</p>
                <p class="mb-0 small text-muted">If you have questions about this invoice, please call us.</p>
            </div>
        </div>
    </div>
</div>
@endsection
