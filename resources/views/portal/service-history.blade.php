@extends('portal.layouts.app')

@section('title', 'Service History - Customer Portal')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="bi bi-clock-history me-2"></i>Service History</h4>
    </div>
    <div class="card-body">
        @if($invoices->count() > 0)
            @foreach($invoices as $invoice)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="card-title">{{ $invoice->invoice_number }}</h5>
                            <p class="card-text mb-1">
                                <i class="bi bi-calendar me-1"></i>{{ $invoice->invoice_date->format('F d, Y') }}
                            </p>
                            <p class="card-text mb-2">
                                <i class="bi bi-car-front me-1"></i>{{ $invoice->vehicle->full_description ?? 'N/A' }}
                            </p>

                            @if($invoice->items->count() > 0)
                            <h6 class="mt-3">Services Performed:</h6>
                            <ul class="list-unstyled">
                                @foreach($invoice->items as $item)
                                <li><i class="bi bi-check-circle text-success me-1"></i>{{ $item->description }}</li>
                                @endforeach
                            </ul>
                            @endif
                        </div>
                        <div class="col-md-4 text-end">
                            <h4 class="text-primary">${{ number_format($invoice->total, 2) }}</h4>
                            <span class="status-badge status-{{ $invoice->payment_status }}">
                                {{ ucfirst($invoice->payment_status) }}
                            </span>
                            <div class="mt-3">
                                <a href="{{ route('portal.invoice.show', $invoice) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="mt-3">
                {{ $invoices->links() }}
            </div>
        @else
            <p class="text-muted text-center py-5">No service history yet</p>
        @endif
    </div>
</div>
@endsection
