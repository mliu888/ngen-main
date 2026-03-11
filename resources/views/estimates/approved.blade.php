<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estimate Approved - Russell Tire Company</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .success-container {
            max-width: 600px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            padding: 40px;
            text-align: center;
        }
        .success-icon {
            font-size: 80px;
            color: #28a745;
            animation: scaleIn 0.5s ease-out;
        }
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        .vehicle-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>

        <h1 class="mb-3">Estimate Approved!</h1>
        <p class="lead text-success">Thank you for approving your service estimate.</p>

        <div class="vehicle-info">
            <h5><i class="bi bi-car-front-fill text-primary"></i> Service Details</h5>
            <hr>
            <p class="mb-2"><strong>Vehicle:</strong> {{ $workOrder->vehicle->year }} {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }}</p>
            <p class="mb-2"><strong>Service:</strong> {{ $workOrder->service_type }}</p>
            <p class="mb-2"><strong>Estimate Total:</strong> <span class="text-success fw-bold">${{ number_format($workOrder->estimate_total, 2) }}</span></p>
            <p class="mb-0"><strong>Approved By:</strong> {{ $workOrder->estimate_approved_by }}</p>
        </div>

        <div class="alert alert-info">
            <h5 class="alert-heading"><i class="bi bi-calendar-check-fill"></i> What Happens Next?</h5>
            <p class="mb-0">
                Our team will contact you within 24 hours to schedule your service appointment.
                We'll get your {{ $workOrder->vehicle->year }} {{ $workOrder->vehicle->make }} back on the road in no time!
            </p>
        </div>

        <div class="mt-4">
            <p class="text-muted mb-2">Questions? We're here to help!</p>
            <p>
                <a href="tel:901-357-2348" class="btn btn-outline-primary me-2">
                    <i class="bi bi-telephone-fill"></i> Call Us
                </a>
                <a href="mailto:{{ env('MAIL_FROM_ADDRESS') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-envelope-fill"></i> Email Us
                </a>
            </p>
        </div>

        <hr class="my-4">

        <p class="text-muted small mb-0">
            <strong>Russell Tire Company</strong><br>
            Professional Auto Service Since 1975<br>
            📞 901-357-2348
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
