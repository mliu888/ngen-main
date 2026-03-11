@extends('layouts.app')
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between">
        <h1>Invoice {{ $invoice->invoice_number }}</h1>
        <div>
            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-secondary">Edit</a>
            <a href="{{ route('invoices.print', $invoice) }}" class="btn btn-primary" target="_blank">Print</a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Invoice Details</div>
            <div class="card-body">
                <p><strong>Customer:</strong> {{ $invoice->customer->full_name }}</p>
                <p><strong>Vehicle:</strong> {{ $invoice->vehicle->full_description ?? 'N/A' }}</p>
                <p><strong>Date:</strong> {{ $invoice->invoice_date->format('M d, Y') }}</p>
                <p><strong>Status:</strong> <span class="status-badge status-{{ $invoice->payment_status }}">{{ ucfirst($invoice->payment_status) }}</span></p>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header">Line Items</div>
            <div class="card-body">
                @if($invoice->items->count() > 0)
                <table class="table">
                    <thead><tr><th>Description</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach($invoice->items as $item)
                        <tr><td>{{ $item->description }}</td><td>{{ $item->quantity }}</td><td>${{ number_format($item->unit_price, 2) }}</td><td>${{ number_format($item->total, 2) }}</td></tr>
                        @endforeach
                        <tr><th colspan="3" class="text-end">Subtotal:</th><td>${{ number_format($invoice->subtotal, 2) }}</td></tr>
                        <tr><th colspan="3" class="text-end">Tax:</th><td>${{ number_format($invoice->tax, 2) }}</td></tr>
                        <tr><th colspan="3" class="text-end">Total:</th><th>${{ number_format($invoice->total, 2) }}</th></tr>
                    </tbody>
                </table>
                @else
                <p class="text-muted">No items added yet</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Payment</div>
            <div class="card-body">
                @if($invoice->payment_status != 'paid')
                <form action="{{ route('invoices.mark-paid', $invoice) }}" method="POST">
                    @csrf
                    <div class="mb-3"><label>Amount</label><input type="number" step="0.01" name="amount" class="form-control" value="{{ $invoice->balance }}" max="{{ $invoice->balance }}" required></div>
                    <div class="mb-3"><label>Payment Method</label><select name="payment_method" class="form-select" required><option value="cash">Cash</option><option value="check">Check</option><option value="credit_card">Credit Card</option><option value="debit_card">Debit Card</option></select></div>
                    <button type="submit" class="btn btn-success w-100">Record Payment</button>
                </form>
                @else
                <p class="text-success">Paid in full</p>
                <p>Amount: ${{ number_format($invoice->paid, 2) }}</p>
                <p>Method: {{ ucfirst(str_replace('_', ' ', $invoice->payment_method)) }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
