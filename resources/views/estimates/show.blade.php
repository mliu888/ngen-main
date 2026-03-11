<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Estimate - Russell Tire Company</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .estimate-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            margin-top: 10px;
        }
        .status-pending {
            background: #ffc107;
            color: #000;
        }
        .status-approved {
            background: #28a745;
            color: white;
        }
        .content {
            padding: 30px;
        }
        .vehicle-card {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .line-items-table {
            margin: 25px 0;
        }
        .line-items-table table {
            width: 100%;
        }
        .line-items-table th {
            background: #f8f9fa;
            padding: 12px;
            font-weight: 600;
        }
        .line-items-table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        .total-row {
            background: #f8f9fa;
            font-weight: bold;
            font-size: 1.3em;
        }
        .approval-section {
            background: #e7f3ff;
            border: 2px solid #0d6efd;
            border-radius: 8px;
            padding: 25px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="estimate-container">
        <div class="header">
            <h1><i class="bi bi-clipboard-check"></i> Service Estimate</h1>
            <p class="mb-0">Russell Tire Company</p>
            @if($workOrder->isEstimateApproved())
                <span class="status-badge status-approved">
                    <i class="bi bi-check-circle-fill"></i> APPROVED
                </span>
            @else
                <span class="status-badge status-pending">
                    <i class="bi bi-clock-fill"></i> AWAITING APPROVAL
                </span>
            @endif
        </div>

        <div class="content">
            <!-- Vehicle Information -->
            <div class="vehicle-card">
                <h4><i class="bi bi-car-front-fill text-primary"></i> Vehicle Information</h4>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Vehicle:</strong> {{ $workOrder->vehicle->year }} {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }}</p>
                        <p class="mb-1"><strong>VIN:</strong> {{ $workOrder->vehicle->vin }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Customer:</strong> {{ $workOrder->vehicle->customer->full_name }}</p>
                        <p class="mb-1"><strong>Service Type:</strong> {{ $workOrder->service_type }}</p>
                    </div>
                </div>
            </div>

            @if($workOrder->description)
            <div class="alert alert-info">
                <h5><i class="bi bi-info-circle-fill"></i> Service Description</h5>
                <p class="mb-0">{{ $workOrder->description }}</p>
            </div>
            @endif

            <!-- Line Items -->
            <div class="line-items-table">
                <h4><i class="bi bi-list-check"></i> Estimate Breakdown</h4>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th style="text-align: center; width: 80px;">Qty</th>
                            <th style="text-align: right; width: 100px;">Price</th>
                            <th style="text-align: right; width: 120px;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($workOrder->items as $item)
                        <tr>
                            <td>
                                <div>
                                    <span class="badge bg-secondary text-uppercase">{{ $item->type }}</span>
                                    <strong>{{ $item->description }}</strong>
                                </div>
                                @if($item->notes)
                                <small class="text-muted d-block mt-1">{{ $item->notes }}</small>
                                @endif
                            </td>
                            <td style="text-align: center;">{{ $item->quantity }}</td>
                            <td style="text-align: right;">${{ number_format($item->unit_price, 2) }}</td>
                            <td style="text-align: right;"><strong>${{ number_format($item->total, 2) }}</strong></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No line items yet</td>
                        </tr>
                        @endforelse
                        @if($workOrder->items->count() > 0)
                        <tr class="total-row">
                            <td colspan="3" style="text-align: right; padding-right: 20px;">
                                <i class="bi bi-calculator"></i> Estimated Total:
                            </td>
                            <td style="text-align: right; color: #28a745;">
                                ${{ number_format($workOrder->estimate_total, 2) }}
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if(!$workOrder->isEstimateApproved())
            <!-- Approval Form -->
            <div class="approval-section">
                <h4 class="text-primary"><i class="bi bi-hand-thumbs-up-fill"></i> Approve This Estimate</h4>
                <p>By approving this estimate, you authorize Russell Tire Company to proceed with the service work described above.</p>

                <form action="{{ route('estimate.approve', $workOrder->approval_token) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="approved_by" class="form-label">Your Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="approved_by" name="approved_by" required placeholder="Enter your full name">
                        <small class="text-muted">This serves as your electronic signature</small>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Additional Notes or Requests (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Any special instructions or questions?"></textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="agree" required>
                        <label class="form-check-label" for="agree">
                            I have reviewed this estimate and authorize the work to be performed
                        </label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle-fill"></i> Approve Estimate - ${{ number_format($workOrder->estimate_total, 2) }}
                        </button>
                    </div>
                </form>

                <div class="alert alert-warning mt-3 mb-0">
                    <small><i class="bi bi-info-circle-fill"></i> Questions? Call us at <strong>901-357-2348</strong> before approving.</small>
                </div>
            </div>
            @else
            <!-- Already Approved -->
            <div class="alert alert-success">
                <h4 class="alert-heading"><i class="bi bi-check-circle-fill"></i> Estimate Approved!</h4>
                <p><strong>Approved by:</strong> {{ $workOrder->estimate_approved_by }}</p>
                <p><strong>Approved on:</strong> {{ $workOrder->estimate_approved_at->format('F j, Y \a\t g:i A') }}</p>
                @if($workOrder->estimate_notes)
                <hr>
                <p class="mb-0"><strong>Your notes:</strong> {{ $workOrder->estimate_notes }}</p>
                @endif
            </div>
            <p class="text-center">We'll contact you shortly to schedule your service!</p>
            @endif

            <!-- Contact Info -->
            <div class="text-center mt-4 pt-4 border-top">
                <p class="text-muted mb-1"><strong>Russell Tire Company</strong></p>
                <p class="text-muted mb-0">
                    <i class="bi bi-telephone-fill"></i> 901-357-2348 |
                    <i class="bi bi-envelope-fill"></i> {{ env('MAIL_FROM_ADDRESS') }}
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
