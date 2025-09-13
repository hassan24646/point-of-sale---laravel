@extends('layout.app')
@section('content')

<div class="container">
 {{-- <h1>Sale #{{ $sale->id }}</h1>

    <p><strong>Customer:</strong> {{ $sale->customer->name ?? 'N/A' }}</p>
    <p><strong>Date:</strong> {{ $sale->created_at->format('d M, Y h:i A') }}</p>
    <p><strong>Total:</strong> {{ $sale->total ?? 0 }}</p>

    <h2>Sale Items</h2>
    <table>
        <thead>
            <tr>
                <th>Sale ID</th>
                <th>Category</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->items as $item)
                <tr>
                    <td>{{ $item->sale_id }}</td>
                    <td>{{ $item->product->category->name ?? '-' }}</td>
                    <td>{{ $item->product->name ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table> --}}



    <h2>Sale Details (ID: {{ $sale->id }})</h2>

    <table class="table">


        <tr>
            <th>Customer Name</th>
            <td>{{ $sale->customer_name }}</td>
        </tr>
        <tr>
            <th>Sale Date</th>
            <td>{{ $sale->created_at->format('d-m-Y') }}</td>
        </tr>

    </table>

    <h3>Purchased Items</h3>
    <table class="table table-bordered">
        <thead>
                <tr>

                    <th>Sale ID</th>
                    <th>Category</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>

                </tr>
            </thead>
            <tbody>

                 @foreach ($sale->items as $item)
                    <tr>

                        <td>{{ $item->sale_id }}</td>
                        <td>{{ $item->category }}</td>
                        <td>{{ $item->product }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->total }}</td>

                    </tr>
                @endforeach
            </tbody>
        </table>




    <a href="{{ route('sale.show') }}" class="btn btn-primary">Back to Sales</a> 
</div>

@endsection
