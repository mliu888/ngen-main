{{-- invoices/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Invoices')
@section('content')
@include('partials.workflow-breadcrumb', ['currentStep' => 5])

<div class="page-header">
    <div class="d-flex justify-content-between">
        <h1><i class="bi bi-receipt me-2"></i>Invoices</h1>
        <a href="{{ route('invoices.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>New Invoice</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><h6 class="text-muted">Total Unpaid</h6><h3>${{ number_format($stats['total_unpaid'], 2) }}</h3></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><h6 class="text-muted">Overdue</h6><h3 class="text-danger">${{ number_format($stats['total_overdue'], 2) }}</h3></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><h6 class="text-muted">Paid This Month</h6><h3 class="text-success">${{ number_format($stats['total_paid_this_month'], 2) }}</h3></div></div></div>
</div>

<div class="card">
    <div class="card-body">
        @if($invoices->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Invoice #</th><th>Customer</th><th>Date</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach($invoices as $invoice)
                    <tr>
                        <td><strong>{{ $invoice->invoice_number }}</strong></td>
                        <td>{{ $invoice->customer->full_name }}</td>
                        <td>{{ $invoice->invoice_date->format('M d, Y') }}</td>
                        <td>${{ number_format($invoice->total, 2) }}</td>
                        <td><span class="status-badge status-{{ $invoice->payment_status }}">{{ ucfirst($invoice->payment_status) }}</span></td>
                        <td>
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('invoices.print', $invoice) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $invoices->links() }}
        @else
        <p class="text-center text-muted py-5">No invoices found</p>
        @endif
    </div>
</div>
@endsection
