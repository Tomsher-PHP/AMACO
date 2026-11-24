<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #333333;
            margin: 0;
            padding: 5px;
            font-size: 11px;
            line-height: 1.35;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        td, th {
            padding: 4px 6px;
            vertical-align: top;
        }
        /* Top Header */
        .company-details {
            line-height: 1.4;
            color: #555555;
            font-size: 10.5px;
        }
        .company-details strong {
            color: #111111;
            font-size: 13px;
        }
        .invoice-title {
            text-align: right;
            line-height: 1.4;
            font-size: 10.5px;
        }
        .invoice-title h1 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #111111;
            text-transform: uppercase;
            font-weight: bold;
        }
        .invoice-title p {
            margin: 2px 0;
            color: #555555;
        }
        /* Dividers */
        .divider {
            border-bottom: 2px solid #e5e7eb;
            margin-bottom: 15px;
            padding-bottom: 5px;
        }
        /* Address Section */
        .address-title {
            font-weight: bold;
            color: #111111;
            text-transform: uppercase;
            font-size: 10px;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 2px;
        }
        /* Items Table */
        .items-table {
            margin-top: 10px;
        }
        .items-table th {
            background-color: #f3f4f6;
            color: #1f2937;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            padding: 6px 8px;
            text-align: left;
            border-top: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
        }
        .items-table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 6px 8px;
            font-size: 10px;
        }
        .items-table tr.item-row:nth-child(even) td {
            background-color: #f9fafb;
        }
        .items-table tr.category-row td {
            background-color: #f3f4f6;
            font-weight: bold;
            color: #111111;
            font-size: 10px;
            padding: 5px 8px;
            border-left: 3px solid #111111;
        }
        .variation-list {
            margin: 2px 0 0 0;
            padding-left: 10px;
            font-size: 9.5px;
            color: #6b7280;
        }
        .warranty-label {
            font-size: 9.5px;
            color: #6b7280;
            margin-top: 2px;
        }
        .badge-free {
            background-color: #10b981;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            padding: 1px 3px;
            text-transform: uppercase;
        }
        /* Totals */
        .totals-table td {
            padding: 3px 5px;
            color: #4b5563;
            font-size: 10px;
        }
        .totals-table tr.grand-total td {
            border-top: 1px solid #111111;
            border-bottom: 3px double #111111;
            font-weight: bold;
            font-size: 12px;
            color: #111111;
            padding-top: 4px;
        }
        /* Footer */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9.5px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div style="padding: 5px;">
        <!-- Top header -->
        <table>
            <tr>
                <td style="width: 50%; padding: 0;">
                    <div class="company-details">
                        @if($imagePath && file_exists($imagePath))
                        <img width="200" src="{{ $imagePath }}" alt="{{ env('APP_NAME') }}" title="{{ env('APP_NAME') }}" class="invoice-logo">
                        @else
                            {{-- {{ env('APP_NAME') }} --}}
                        @endif
                        <br>
                        {!! nl2br(get_setting('footer_address')) !!}<br>
                        Phone: {{ get_setting('footer_phone') }}<br>
                        Email: {{ get_setting('footer_email') }}
                    </div>
                </td>
                <td style="width: 50%; padding: 0;">
                    <div class="invoice-title">
                        <h1>Order Confirmation</h1>
                        <p><strong>Order Number:</strong> {{ $order->code }}</p>
                        <p><strong>Date:</strong> {{ date('d M Y, h:i A', $order->date) }}</p>
                        <p><strong>Payment Method:</strong>
                            @php
                                $paymentLabels = [
                                    'cod' => 'Cash on Delivery',
                                    'card' => 'Debit / Credit Card',
                                    'tabby' => 'Tabby',
                                ];
                            @endphp
                            {{ $paymentLabels[$order->payment_type] ?? ucfirst($order->payment_type) }}
                        </p>
                        <p><strong>Shipping Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->shipping_type)) }}</p>
                    </div>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <!-- Addresses side by side -->
        <table style="margin-bottom: 15px;">
            <tr>
                <td style="width: 50%; padding-left: 0; padding-right: 15px;">
                    <div class="address-title">Bill To</div>
                    @php
                        $billingAddress = json_decode($order->billing_address);
                    @endphp
                    <p style="margin: 0; font-weight: bold; color: #111111;">{{ $billingAddress?->name }}</p>
                    <p style="margin: 3px 0 0 0; color: #4b5563;">{{ $billingAddress?->address }}</p>
                    <p style="margin: 2px 0 0 0; color: #4b5563;">{{ $billingAddress?->city }}</p>
                    <p style="margin: 4px 0 0 0; font-size: 10px; color: #6b7280;">Phone: {{ $billingAddress?->phone }}</p>
                    <p style="margin: 2px 0 0 0; font-size: 10px; color: #6b7280;">Email: {{ $billingAddress?->email }}</p>
                </td>
                <td style="width: 50%; padding-right: 0; padding-left: 15px;">
                    @if($order->shipping_type == 'pickup')
                        <div class="address-title">Pickup Location</div>
                        <p style="margin: 3px 0 0 0; color: #4b5563;">{{ $order->pickup_location }}</p>
                    @else
                        <div class="address-title">Ship To</div>
                        @php
                            $shippingAddress = json_decode($order->shipping_address);
                        @endphp
                        <p style="margin: 0; font-weight: bold; color: #111111;">{{ $shippingAddress?->name }}</p>
                        <p style="margin: 3px 0 0 0; color: #4b5563;">{{ $shippingAddress?->address }}</p>
                        <p style="margin: 2px 0 0 0; color: #4b5563;">{{ $shippingAddress?->city }}</p>
                        <p style="margin: 4px 0 0 0; font-size: 10px; color: #6b7280;">Phone: {{ $shippingAddress?->phone }}</p>
                        <p style="margin: 2px 0 0 0; font-size: 10px; color: #6b7280;">Email: {{ $shippingAddress?->email }}</p>
                    @endif
                </td>
            </tr>
        </table>

        <!-- Ordered Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 38%;">Product Description</th>
                    <th style="width: 15%;">Part Number</th>
                    <th style="width: 17%; text-align: center;">Unit Price</th>
                    <th style="width: 10%; text-align: center;">Qty</th>
                    <th style="width: 20%; text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                $normalItems = $order->orderDetails->where('is_pc_builder', 0);
                @endphp

                @if($normalItems->count() > 0)
                    <tr class="category-row">
                        <td colspan="5">Other Products</td>
                    </tr>
                @endif
                @foreach ($normalItems as $key => $orderDetail)
                    <tr class="item-row">
                        <td>
                            <div style="font-weight: bold; color: #111111;">{{ $orderDetail->product->name }}</div>
                            @php
                                $conditionMap = [
                                    0 => 'New',
                                    1 => 'Refurbished',
                                    2 => 'Open Box',
                                    '0' => 'New',
                                    '1' => 'Refurbished',
                                    '2' => 'Open Box',
                                    'new' => 'New',
                                    'refurbished' => 'Refurbished',
                                    'open_box' => 'Open Box',
                                ];
                                $productCondition = $orderDetail->product->condition ?? 0;
                                $conditionName = $conditionMap[$productCondition] ?? 'New';
                            @endphp
                            <div style="font-size: 9.5px; color: #555555; margin-top: 2px;">Condition: {{ $conditionName }}</div>
                            @if($orderDetail->warranty && $orderDetail->warranty->price > 0)
                                <div class="warranty-label">
                                    Warranty: {{ $orderDetail->warranty->name }}
                                        (+ {{ format_price($orderDetail->warranty->price) }})
                                </div>
                            @endif
                            @if ($orderDetail->variation != null)
                                @php
                                    $variations = json_decode($orderDetail->variation);
                                @endphp
                                <ul class="variation-list">
                                    @foreach($variations as $var)
                                        <li>{{ $var->name ?? '' }}: {{ $var->value ?? '' }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </td>
                        <td>
                            @php
                                $itemModel = $orderDetail->product_stock?->model ?? $orderDetail->product?->stocks?->first()?->model ?? '';
                            @endphp
                            {{ $itemModel ?: '-' }}
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            @if ($orderDetail->og_price != $orderDetail->offer_price)
                                <del style="color: #999999;">{{ env('DEFAULT_CURRENCY', 'AED') }} {{ single_price($orderDetail->og_price) }}</del><br>
                            @endif
                            {{ env('DEFAULT_CURRENCY', 'AED') }} {{ single_price($orderDetail->price / $orderDetail->quantity) }}
                        </td>
                        <td style="text-align: center;">{{ $orderDetail->quantity }}</td>
                        <td style="text-align: right; font-weight: bold; white-space: nowrap; color: #111111;">{{ env('DEFAULT_CURRENCY', 'AED') }} {{ single_price($orderDetail->price) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Summary Table -->
        <table style="width: 100%; border: none; margin-top: 10px;">
            <tr>
                <td style="width: 45%; border: none;"></td>
                <td style="width: 55%; border: none; padding: 0;">
                    <table class="totals-table" style="width: 100%; margin-bottom: 0;">
                        <tr>
                            <td style="text-align: left;">Subtotal:</td>
                            <td style="text-align: right; font-weight: bold; width: 50%;">{{ env('DEFAULT_CURRENCY', 'AED') }} {{ single_price($order->sub_total) }}</td>
                        </tr>
                        @if ($order->offer_discount != 0)
                            <tr>
                                <td style="text-align: left;">Discount:</td>
                                <td style="text-align: right; color: #b91c1c;">- {{ env('DEFAULT_CURRENCY', 'AED') }} {{ single_price($order->offer_discount) }}</td>
                            </tr>
                        @endif
                        @if ($order->coupon_discount != 0)
                            <tr>
                                <td style="text-align: left;">Coupon Discount:</td>
                                <td style="text-align: right; color: #b91c1c;">- {{ env('DEFAULT_CURRENCY', 'AED') }} {{ single_price($order->coupon_discount) }}</td>
                            </tr>
                        @endif
                        @if($order->has_warranty && $order->warranty_amount > 0)
                            <tr>
                                <td style="text-align: left;">Warranty (Premium Care+):</td>
                                <td style="text-align: right; font-weight: bold;">
                                    + {{ env('DEFAULT_CURRENCY', 'AED') }} {{ format_price($order->warranty_amount) }}
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <td style="text-align: left;">Shipping Charge:</td>
                            <td style="text-align: right; font-weight: bold;">{{ env('DEFAULT_CURRENCY', 'AED') }} {{ single_price($order->shipping_cost) }}</td>
                        </tr>
                        <tr class="grand-total">
                            <td style="text-align: left; font-size: 12px; color: #111111;">Grand Total<span style="font-size: 9px; color: #6b7280;"> (Including Tax):</span></td>
                            <td style="text-align: right; font-size: 13px; color: #111111;">{{ env('DEFAULT_CURRENCY', 'AED') }} {{ single_price($order->grand_total) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p style="margin: 0; font-size: 10px; font-weight: bold; color: #111111;">Thank you for shopping with PC Garage!</p>
            <p style="margin: 3px 0 0 0; font-size: 10px; font-weight: bold; color: #111111;">Tax invoice will be delivered along with the shipment.</p>
            <p style="margin: 3px 0 0 0;">If you have any questions about this order confirmation, please contact our support team.</p>
        </div>
    </div>
</body>
</html>
