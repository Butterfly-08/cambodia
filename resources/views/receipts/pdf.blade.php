<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Receipt {{ $receipt->receipt_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #231F20; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 2px solid #5E1914; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 20px; font-weight: bold; color: #5E1914; }
        .meta { color: #5C534E; font-size: 11px; }
        .box { background: #FAF6EE; border: 1px solid #E2D7C5; padding: 14px; margin: 16px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 6px 4px; border-bottom: 1px solid #E2D7C5; }
        .right { text-align: right; font-weight: bold; }
        .total { font-size: 15px; color: #5E1914; font-weight: bold; }
        .disclaimer { margin-top: 24px; font-size: 10px; color: #5C534E; border-top: 1px solid #E2D7C5; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">{{ $brand['name'] }}</div>
        <div class="meta">{{ $brand['legal_name'] }}</div>
        <div class="meta">{{ $brand['address'] }} • Reg: {{ $brand['registration_number'] }}</div>
    </div>

    <h2>Official Donation Receipt: {{ $receipt->receipt_number }}</h2>
    <p class="meta">Issued At: {{ $receipt->issued_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</p>

    <div class="box">
        <strong>Donor Details</strong><br>
        Name: {{ $order->donor_legal_name }}<br>
        Email: {{ $order->donor_email }}<br>
        @if($order->donor_phone) Phone: {{ $order->donor_phone }}<br> @endif
        @if($order->donor_address) Address: {{ $order->donor_address }}<br> @endif
        @if($order->donor_pan) PAN: {{ $order->donor_pan }} @endif
    </div>

    <table>
        <tr><td>Order Reference</td><td class="right">{{ $order->reference }}</td></tr>
        <tr><td>Temple / Shrine</td><td class="right">{{ $order->temple_name_snapshot ?? 'General Trust Fund' }}</td></tr>
        <tr><td>Campaign / Seva</td><td class="right">{{ $order->campaign_title_snapshot }}</td></tr>
        <tr><td>Purpose Category</td><td class="right">{{ $order->purpose_snapshot }}</td></tr>
        <tr><td>Payment Reference</td><td class="right">{{ $payment?->provider_payment_id ?? 'Verified' }}</td></tr>
        <tr><td class="total">Confirmed Amount ({{ $order->currency }})</td><td class="right total">INR {{ number_format($order->amount_paise / 100, 2) }}</td></tr>
    </table>

    <div class="disclaimer">
        {{ $receipt->tax_disclaimer }}<br>
        Support: {{ $brand['support_email'] }}
    </div>
</body>
</html>

