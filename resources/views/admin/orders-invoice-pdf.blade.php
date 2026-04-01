@php
    $isRtl = app()->getLocale() === 'ar';
    $arabic = $isRtl ? new \ArPHP\I18N\Arabic() : null;
    $shapeText = function (?string $value) use ($isRtl, $arabic): string {
        $value = (string) ($value ?? '');

        if (! $isRtl || $value === '') {
            return $value;
        }

        if (! preg_match('/[\x{0600}-\x{06FF}]/u', $value)) {
            return $value;
        }

        return $arabic->utf8Glyphs($value, 200, true, true);
    };
    $toLocaleDigits = function (?string $value) use ($isRtl): string {
        $value = (string) ($value ?? '');

        if (! $isRtl) {
            return $value;
        }

        return strtr($value, [
            '0' => '٠',
            '1' => '١',
            '2' => '٢',
            '3' => '٣',
            '4' => '٤',
            '5' => '٥',
            '6' => '٦',
            '7' => '٧',
            '8' => '٨',
            '9' => '٩',
        ]);
    };
    $money = fn (float $amount): string => $toLocaleDigits(number_format($amount, 2));
    $invoiceNumberLabel = $isRtl ? 'رقم الفاتورة' : 'Invoice number';
    $statusColors = [
        'pending' => ['bg' => '#fff7ed', 'text' => '#9a3412', 'border' => '#fdba74'],
        'processing' => ['bg' => '#eff6ff', 'text' => '#1d4ed8', 'border' => '#93c5fd'],
        'completed' => ['bg' => '#ecfdf5', 'text' => '#047857', 'border' => '#86efac'],
        'cancelled' => ['bg' => '#fef2f2', 'text' => '#b91c1c', 'border' => '#fca5a5'],
    ][$order->status] ?? ['bg' => '#f8fafc', 'text' => '#475569', 'border' => '#cbd5e1'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $shapeText(__('shop.admin.invoice_title', ['id' => $order->id, 'brand' => __('shop.brand')])) }}</title>
    <style>
        @page {
            margin: 18px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #0f172a;
            direction: {{ $isRtl ? 'rtl' : 'ltr' }};
            background: #ffffff;
        }

        .invoice-card {
            border: 1px solid #d9e3ee;
            padding: 18px 18px 28px;
            background: #ffffff;
        }

        .invoice-hero {
            width: 100%;
            border-bottom: 1px solid #dfe6ee;
            padding-bottom: 16px;
            margin-bottom: 16px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
        }

        .invoice-table td {
            vertical-align: top;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            background: #0b5cab;
            color: #fff;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            line-height: 40px;
        }

        .brand-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 2px;
        }

        .muted {
            color: #5b6777;
        }

        .invoice-kicker {
            font-size: 10px;
            font-weight: 700;
            color: #0b5cab;
            margin-bottom: 2px;
        }

        .hero-title {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .hero-meta {
            width: 100%;
        }

        .hero-meta td {
            padding: 3px 0;
            vertical-align: top;
        }

        .hero-meta-label {
            color: #5b6777;
            width: 92px;
            font-size: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 10px;
            border: 1px solid transparent;
        }

        .section-grid {
            width: 100%;
            margin-bottom: 16px;
        }

        .section-card {
            border: 1px solid #e3e8ef;
            padding: 0;
            background: #ffffff;
            text-align: {{ $isRtl ? 'right' : 'left' }};
            min-height: 138px;
        }

        .section-label {
            font-size: 11px;
            font-weight: 700;
            color: #0b5cab;
            background: #f5f7fa;
            border-bottom: 1px solid #e3e8ef;
            padding: 10px 14px;
            margin-bottom: 0;
        }

        .section-body {
            padding: 14px;
            line-height: 1.9;
        }

        .section-line {
            margin-bottom: 2px;
        }

        .section-name {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .items th,
        .items td {
            border-bottom: 1px solid #e4e9ef;
            padding: 10px 12px;
        }

        .items th {
            background: #f5f7fa;
            font-size: 10px;
            color: #0b5cab;
            text-align: {{ $isRtl ? 'right' : 'left' }};
            border-top: 1px solid #e4e9ef;
            border-bottom: 1px solid #d9e2ec;
        }

        .items td {
            border-left: 0;
            border-right: 0;
        }

        .amount {
            white-space: nowrap;
            font-weight: 700;
        }

        .text-end {
            text-align: {{ $isRtl ? 'left' : 'right' }};
        }

        .text-start {
            text-align: {{ $isRtl ? 'right' : 'left' }};
        }

        .totals {
            width: 285px;
            margin-top: 20px;
            margin-{{ $isRtl ? 'right' : 'left' }}: auto;
            border: 1px solid #dbe3ec;
            padding: 0;
            background: #ffffff;
            box-sizing: border-box;
        }

        .totals-row {
            width: 100%;
            margin-bottom: 0;
        }

        .totals-row td {
            padding: 8px 14px;
            vertical-align: top;
            border-bottom: 1px solid #e6ebf1;
        }

        .totals-row td:first-child {
            color: #334155;
        }

        .totals-row td:last-child {
            font-weight: 700;
        }

        .totals-final td {
            border-top: 0;
            border-bottom: 0;
            font-weight: 800;
            font-size: 15px;
            color: #ffffff;
            background: #0b5cab;
        }

        .footer-note {
            margin-top: 90px;
            padding-top: 16px;
            border-top: 1px solid #dfe6ee;
            color: #334155;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="invoice-card">
        <table class="invoice-table invoice-hero">
            <tr>
                <td style="width: 58%;">
                    <table>
                        <tr>
                            <td style="padding-{{ $isRtl ? 'left' : 'right' }}: 12px;">
                                <div class="brand-mark">S</div>
                            </td>
                            <td>
                                <div class="brand-title">{{ $shapeText($storeName) }}</div>
                                @if ($storeAddress)
                                    <div class="muted">{{ $shapeText($storeAddress) }}</div>
                                @endif
                                <div class="muted">
                                    @if ($storeEmail)
                                        {{ $storeEmail }}
                                    @endif
                                    @if ($storePhone)
                                        {{ $storeEmail ? ' | ' : '' }}{{ $storePhone }}
                                    @endif
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width: 42%; text-align: {{ $isRtl ? 'right' : 'left' }};">
                    <div class="hero-title">{{ $shapeText(__('shop.admin.invoice_title', ['id' => $order->id, 'brand' => __('shop.brand')])) }}</div>
                    <table class="hero-meta">
                        <tr>
                            <td class="hero-meta-label">{{ $shapeText($invoiceNumberLabel) }}</td>
                            <td>#{{ $toLocaleDigits((string) $order->id) }}</td>
                        </tr>
                        <tr>
                            <td class="hero-meta-label">{{ $shapeText(__('shop.admin.date')) }}</td>
                            <td>{{ $toLocaleDigits($order->created_at?->format('Y-m-d H:i')) }}</td>
                        </tr>
                        <tr>
                            <td class="hero-meta-label">{{ $shapeText(__('shop.admin.status')) }}</td>
                            <td>
                                <span class="status-badge" style="background: {{ $statusColors['bg'] }}; color: {{ $statusColors['text'] }}; border-color: {{ $statusColors['border'] }};">
                                    {{ $shapeText(__('shop.order_status.'.$order->status)) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="hero-meta-label">{{ $shapeText(__('shop.admin.items')) }}</td>
                            <td>{{ $toLocaleDigits((string) $order->orderItems->sum('quantity')) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="invoice-table section-grid">
            <tr>
                <td style="width: 50%; padding-{{ $isRtl ? 'left' : 'right' }}: 10px;">
                    <div class="section-card">
                        <div class="section-label">{{ $shapeText(__('shop.admin.customer_details')) }}</div>
                        <div class="section-body">
                            <div class="section-name">{{ $shapeText($order->full_name) }}</div>
                            <div class="section-line">{{ $order->email }}</div>
                            <div class="section-line">{{ $toLocaleDigits($order->phone ?: '-') }}</div>
                            @if ($order->user)
                                <div class="muted" style="margin-top: 8px;">{{ $shapeText(__('shop.admin.user')) }}: {{ $shapeText($order->user->name) }}</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td style="width: 50%;">
                    <div class="section-card">
                        <div class="section-label">{{ $shapeText(__('shop.admin.shipping_details_title')) }}</div>
                        <div class="section-body">
                            <div class="section-name">{{ $shapeText($order->address) }}</div>
                            <div class="section-line">{{ $shapeText($order->city.($order->state ? ', '.$order->state : '')) }}</div>
                            <div class="section-line">{{ $toLocaleDigits($order->postal_code ?: '-') }}</div>
                        </div>
                    </div>
                </td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th>{{ $shapeText(__('shop.admin.product')) }}</th>
                    <th>{{ $shapeText(__('shop.admin.price')) }}</th>
                    <th>{{ $shapeText(__('shop.admin.quantity')) }}</th>
                    <th class="text-end">{{ $shapeText(__('shop.admin.line_total')) }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $item)
                    <tr>
                        <td>{{ $shapeText($item->product?->localName() ?? __('shop.checkout_success.removed_product')).($item->variant?->optionSummary() ? ' - '.$shapeText($item->variant?->optionSummary()) : '') }}</td>
                        <td class="amount">${{ $money((float) $item->price) }}</td>
                        <td>{{ $toLocaleDigits((string) $item->quantity) }}</td>
                        <td class="text-end amount">${{ $money((float) $item->price * $item->quantity) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <table class="totals-row">
                <tr><td>{{ $shapeText(__('shop.cart.subtotal')) }}</td><td class="text-end">${{ $money((float) $order->subtotal) }}</td></tr>
                <tr><td>{{ $shapeText(__('shop.checkout.discount_line')) }}</td><td class="text-end">- ${{ $money((float) $order->discount_amount) }}</td></tr>
                <tr><td>{{ $shapeText(__('shop.cart.shipping')) }}</td><td class="text-end">${{ $money((float) $order->shipping_amount) }}</td></tr>
                <tr><td>{{ $shapeText(__('shop.cart.tax')) }}</td><td class="text-end">${{ $money((float) $order->tax_amount) }}</td></tr>
                <tr><td>{{ $shapeText(__('shop.admin.payment_method')) }}</td><td class="text-end">{{ $shapeText(__('shop.payment_method.'.$order->payment_method)) }}</td></tr>
                <tr><td>{{ $shapeText(__('shop.admin.payment_status')) }}</td><td class="text-end">{{ $shapeText(__('shop.payment_status.'.$order->payment_status)) }}</td></tr>
                <tr class="totals-final"><td>{{ $shapeText(__('shop.admin.total')) }}</td><td class="text-end">${{ $money((float) $order->total_price) }}</td></tr>
            </table>
        </div>

        <div class="footer-note">
            @if ($order->notes)
                <div style="margin-bottom: 10px; font-size: 11px; font-weight: 400; color: #64748b;">{{ $shapeText(__('shop.checkout.order_notes')) }}: {{ $shapeText($order->notes) }}</div>
            @endif
            <div>{{ $shapeText(__('shop.admin.invoice_footer_note')) }}</div>
        </div>
    </div>
</body>
</html>
