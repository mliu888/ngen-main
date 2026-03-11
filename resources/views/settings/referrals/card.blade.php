<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Referral Cards — {{ $referralSource->name }}</title>
    <style>
        :root {
            --brand: #FF4C1C;
            --dark:  #1A1A1A;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #e8e8e8;
            padding: 20px;
        }

        /* ── Print controls (hidden on print) ── */
        .print-bar {
            background: var(--dark); color: white;
            padding: 12px 20px; border-radius: 10px;
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px;
        }
        .print-bar .hint { font-size: .82rem; color: #aaa; }
        .btn-print {
            background: var(--brand); color: white; border: none;
            padding: 10px 24px; border-radius: 8px; font-weight: 700;
            cursor: pointer; font-size: .95rem;
        }

        /* ── Card sheet ── */
        .sheet {
            background: white;
            width: 8.5in;
            min-height: 11in;
            margin: 0 auto;
            padding: 0.5in;
            display: grid;
            grid-template-columns: repeat(2, 3.5in);
            grid-template-rows: repeat(5, 2in);
            gap: 0.1in;
        }

        /* ── Individual card ── */
        .ref-card {
            width: 3.5in;
            height: 2in;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
        }

        /* FRONT of card */
        .card-front {
            background: var(--dark);
            color: white;
            flex: 1;
            display: flex;
            flex-direction: row;
            align-items: stretch;
        }

        .card-left {
            flex: 1;
            padding: 14px 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .shop-brand {
            font-size: 15px;
            font-weight: 900;
            color: var(--brand);
            letter-spacing: .5px;
            line-height: 1;
        }
        .shop-tagline {
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #aaa;
            margin-top: 2px;
        }

        .card-divider {
            width: 30px;
            height: 2px;
            background: var(--brand);
            margin: 8px 0;
        }

        .referral-label {
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
        }
        .partner-name {
            font-size: 13px;
            font-weight: 800;
            color: white;
            line-height: 1.2;
        }
        .partner-contact {
            font-size: 7.5px;
            color: #ccc;
            margin-top: 2px;
            line-height: 1.4;
        }

        .shop-phone-footer {
            font-size: 9px;
            color: var(--brand);
            font-weight: 700;
            letter-spacing: .3px;
        }

        /* QR section */
        .card-qr {
            width: 1.1in;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 8px;
            flex-shrink: 0;
        }
        .card-qr img {
            width: 90px;
            height: 90px;
        }
        .scan-label {
            font-size: 6.5px;
            color: #888;
            text-align: center;
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        /* Bottom accent bar */
        .card-accent {
            height: 5px;
            background: linear-gradient(90deg, var(--brand) 0%, #ff8a65 100%);
        }

        /* ── Cut guides ── */
        .cut-guide {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border: 1px dashed #ccc;
            border-radius: 10px;
            pointer-events: none;
        }

        @media print {
            body { background: white; padding: 0; }
            .print-bar { display: none !important; }
            .sheet {
                width: 8.5in;
                margin: 0;
                padding: 0.4in;
                box-shadow: none;
            }
            .ref-card { box-shadow: none; }
        }

        @page { size: letter; margin: 0; }
    </style>
</head>
<body>

<div class="print-bar">
    <div>
        <div style="font-weight:700;font-size:1rem;">Referral Cards — {{ $referralSource->name }}</div>
        <div class="hint">10 cards per sheet · 3.5" × 2" standard business card size</div>
    </div>
    <button class="btn-print" onclick="window.print()">🖨️ Print Sheet</button>
</div>

<div class="sheet">
    @for($i = 0; $i < 10; $i++)
    <div class="ref-card">
        <div class="card-front">
            <div class="card-left">
                {{-- Top: branding --}}
                <div>
                    <div class="shop-brand">{{ strtoupper($shopName) }}</div>
                    <div class="shop-tagline">Wheel &amp; Rim Specialists</div>
                    <div class="card-divider"></div>
                    <div class="referral-label">Referred by</div>
                    <div class="partner-name">{{ $referralSource->name }}</div>
                    @if($referralSource->contact_name)
                    <div class="partner-contact">{{ $referralSource->contact_name }}</div>
                    @endif
                    @if($referralSource->phone)
                    <div class="partner-contact">{{ $referralSource->phone }}</div>
                    @endif
                </div>

                {{-- Bottom: shop phone --}}
                <div>
                    <div class="shop-phone-footer">📞 {{ $shopPhone }}</div>
                    <div style="font-size:6.5px;color:#555;margin-top:2px;">Scan QR → request a pickup</div>
                </div>
            </div>

            {{-- QR Code --}}
            <div class="card-qr">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&margin=2&data={{ urlencode($referralSource->referral_url) }}"
                     alt="Scan to Request Pickup">
                <div class="scan-label">Scan to<br>Request Pickup</div>
            </div>
        </div>
        <div class="card-accent"></div>
    </div>
    @endfor
</div>

</body>
</html>
