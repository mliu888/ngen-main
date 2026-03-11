@extends('portal.layouts.app')

@section('title', 'My Invoices - Customer Portal')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="bi bi-receipt me-2"></i>My Invoices</h4>
    </div>
    <div class="card-body">
        @if($invoices->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Date</th>
                            <th>Vehicle</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                        <tr>
                            <td><strong>{{ $invoice->invoice_number }}</strong></td>
                            <td>{{ $invoice->invoice_date->format('M d, Y') }}</td>
                            <td>{{ $invoice->vehicle->full_description ?? 'N/A' }}</td>
                            <td>${{ number_format($invoice->total, 2) }}</td>
                            <td>${{ number_format($invoice->paid, 2) }}</td>
                            <td><strong>${{ number_format($invoice->balance, 2) }}</strong></td>
                            <td>
                                <span class="status-badge status-{{ $invoice->payment_status }}">
                                    {{ ucfirst($invoice->payment_status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('portal.invoice.show', $invoice) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                <a href="{{ route('portal.invoice.download', $invoice) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                                    <i class="bi bi-download"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $invoices->links() }}
            </div>
        @else
            <p class="text-muted text-center py-5">No invoices found</p>
        @endif
    </div>
</div>
@endsection
