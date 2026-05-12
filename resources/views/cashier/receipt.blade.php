<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - POS System</title>
    <!-- Bootstrap 5 CSS (for utility classes) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #0f0f1a;
            font-family: 'Inter', sans-serif;
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .receipt-card {
            background: #ffffff;
            color: #000000;
            font-family: monospace;
            max-width: 380px;
            width: 100%;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 0.75rem;
        }

        .receipt-header h2 {
            margin: 0;
            font-size: 1.8rem;
        }

        .divider {
            border-top: 1px dashed #555;
            margin: 0.75rem 0;
        }

        .items-table th,
        .items-table td {
            border: none;
            padding: 0.25rem 0;
        }

        .items-table td.qty-price {
            text-align: right;
        }

        .totals {
            margin-top: 0.75rem;
        }

        .totals p {
            margin: 0;
            font-size: 0.95rem;
        }

        .totals .total-amount {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .payment-method {
            margin-top: 0.5rem;
            font-size: 0.95rem;
        }

        .thank-you {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #555;
        }

        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
        }

        .btn-print {
            background: linear-gradient(135deg, #6c63ff, #5a52ee);
            border: none;
            color: #fff;
        }

        .btn-back {
            background: #6c757d;
            border: none;
            color: #fff;
        }

        @media print {
            body {
                background: #fff;
                color: #000;
            }

            .action-buttons {
                display: none;
            }

            .receipt-card {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>

<body>

    <div class="receipt-card">
        <!-- Header -->
        <div class="receipt-header">
            <h2>POS System</h2>
            <p>123 Main St, City<br>Phone: (555) 123‑4567</p>
        </div>

        <div class="divider"></div>

        <!-- Receipt info -->
        <p><strong>Receipt #:</strong> {{ $sale->id }}</p>
        <p><strong>Date:</strong> {{ $sale->created_at->format('Y-m-d H:i') }}</p>
        <p><strong>Cashier:</strong> {{ $sale->cashier->name ?? 'N/A' }}</p>

        <div class="divider"></div>

        <!-- Items -->
        <table class="items-table w-100">
            <thead>
                <tr>
                    <th style="text-align:left;">Item</th>
                    <th class="qty-price">Qty × Price</th>
                    <th style="text-align:right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->saleDetails as $detail)
                    <tr>
                        <td>{{ $detail->product->name ?? 'Item' }}</td>
                        <td class="qty-price">{{ $detail->quantity }} × ${{ number_format($detail->price, 2) }}</td>
                        <td style="text-align:right;">${{ number_format($detail->price * $detail->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <!-- Totals -->
        <div class="totals">
            <p><strong>Subtotal:</strong> ${{ number_format($sale->total, 2) }}</p>
            <p><strong>Tax (0%):</strong> $0.00</p>
            <p class="total-amount"><strong>Total:</strong> ${{ number_format($sale->total, 2) }}</p>
        </div>

        <div class="payment-method">
            <p><strong>Payment Method:</strong> {{ ucfirst($sale->payment_method) }}</p>
        </div>

        <div class="divider"></div>

        <div class="thank-you">
            <p>Thank you for your purchase!</p>
        </div>

        <div class="action-buttons">
            <button class="btn btn-print" onclick="window.print();">Print</button>
            <a href="{{ route('cashier.dashboard') }}" class="btn btn-back">Back to POS</a>
        </div>
    </div>

</body>

</html>
