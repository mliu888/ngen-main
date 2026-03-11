<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Estimate</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px 20px;
        }
        .vehicle-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .vehicle-info h3 {
            margin-top: 0;
            color: #667eea;
        }
        .line-items {
            margin: 20px 0;
        }
        .line-items table {
            width: 100%;
            border-collapse: collapse;
        }
        .line-items th {
            background: #f8f9fa;
            padding: 10px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
        }
        .line-items td {
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .total-row {
            background: #f8f9fa;
            font-weight: bold;
            font-size: 1.2em;
        }
        .cta-button {
            display: inline-block;
            background: #28a745;
            color: white !important;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
        }
        .cta-button:hover {
            background: #218838;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #6c757d;
        }
        .footer a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>📋 Service Estimate Ready for Your Approval</h1>
        </div>

        <div class="content">
            <p>Hello {{ $workOrder->vehicle->customer->first_name }},</p>

            <p>We've prepared a detailed estimate for your upcoming service at <strong>Russell Tire Company</strong>.</p>

            <div class="vehicle-info">
                <h3>🚗 Vehicle Information</h3>
                <p><strong>{{ $workOrder->vehicle->year }} {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }}</strong></p>
                <p>VIN: {{ $workOrder->vehicle->vin }}</p>
                <p>Service Type: {{ $workOrder->service_type }}</p>
            </div>

            <div class="line-items">
                <h3>💰 Estimate Breakdown</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Price</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($workOrder->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->description }}</strong>
                                @if($item->notes)
                                <br><small style="color: #6c757d;">{{ $item->notes }}</small>
                                @endif
                            </td>
                            <td style="text-align: center;">{{ $item->quantity }}</td>
                            <td style="text-align: right;">${{ number_format($item->unit_price, 2) }}</td>
                            <td style="text-align: right;">${{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="total-row">
                            <td colspan="3" style="text-align: right;">Estimated Total:</td>
                            <td style="text-align: right;">${{ number_format($workOrder->estimate_total, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if($workOrder->description)
            <div style="margin: 20px 0;">
                <h3>📝 Service Description</h3>
                <p>{{ $workOrder->description }}</p>
            </div>
            @endif

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $approvalUrl }}" class="cta-button">
                    ✅ Review & Approve Estimate
                </a>
            </div>

            <p style="background: #fff3cd; padding: 15px; border-radius: 6px; border-left: 4px solid #ffc107;">
                <strong>⏰ What Happens Next?</strong><br>
                Please review the estimate and approve it at your earliest convenience. Once approved, we'll schedule your service and get your vehicle taken care of!
            </p>

            <p>If you have any questions about this estimate, please don't hesitate to contact us at <a href="tel:901-357-2348">901-357-2348</a>.</p>

            <p>Thank you for choosing Russell Tire Company!</p>

            <p style="margin-top: 30px; color: #6c757d;">
                Best regards,<br>
                <strong>Russell Tire Company</strong>
            </p>
        </div>

        <div class="footer">
            <p><strong>Russell Tire Company</strong></p>
            <p>📞 901-357-2348 | 📧 <a href="mailto:{{ env('MAIL_FROM_ADDRESS') }}">{{ env('MAIL_FROM_ADDRESS') }}</a></p>
            <p style="font-size: 12px; margin-top: 15px;">
                This estimate is valid for 30 days. Prices and availability are subject to change.
            </p>
        </div>
    </div>
</body>
</html>
