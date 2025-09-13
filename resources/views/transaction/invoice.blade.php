<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice PDF</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            margin: 20px;
        }

        header {
            text-align: center;
            margin-bottom: 40px;
        }

        header h1 {
            margin: 0;
            font-size: 28px;
        }

        .info {
            margin-bottom: 20px;
        }

        .info p {
            margin: 4px 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead {
            background-color: #f2f2f2;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
            text-align: left;
        }

        .totals {
            margin-top: 20px;
            text-align: right;
        }

        .totals h3 {
            margin: 0;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }

        .no-print {
            margin-top: 20px;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.onload()">

    <header>
        <h1>INVOICE{{ $sale->id }}</h1>
        <p><strong>Company Name</strong></p>
    </header>

    <div class="info">
        <p><strong>Customer Name:</strong> {{ $sale->customer_name }}</p>
        <p><strong>Date:</strong> {{ date('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($sale->items as $item)
    <tr>
        <td>{{ $item->id }}</td>
        <td>{{ $item->product->name ?? $item->product }}</td>
        <td>{{ $item->quantity }}</td>
        <td>{{ number_format($item->total, 2) }}</td>
    </tr>
@endforeach
            {{-- @foreach ($sale->items as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->product }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ number_format($product->total, 2) }}</td>
                </tr>
            @endforeach --}}
        </tbody>
    </table>

    <div class="totals">
        <h3>Grand Total: {{ $sale->total_amount }}</h3>
    </div>



    <div class="no-print">
        <button onclick="window.print()">Print Invoice</button>
    </div>

    <footer>
        Thank you for your business!
    </footer>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>

</html>
