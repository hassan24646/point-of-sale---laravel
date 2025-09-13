@extends('layout.app')
@section('content')
<table class="table table-bordered">
    <thead class="thead-light">
        <tr>
            <th>Sale ID</th>
            <th>Customer Name</th>
            <th>Total Amount</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @php
            $sales = App\Models\Sale::all();
        @endphp

        @foreach ($sales as $sale)
            <tr>
                <td>{{ $sale->id }}</td>
                <td>{{ $sale->customer_name }}</td>
                <td>{{ $sale->total_amount }}</td>
                <td>{{ $sale->created_at->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-info btn-sm">View Items</a>
                    <a href="{{ route('sale.delete', $sale->id) }}" class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>  
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
{{-- <script>

    var pusher = new Pusher('345d19e5edcf68464bb1',{
        cluster: 'ap2'
    });

    var channel = pusher.subscribe('my-channel');
     channel.bind('my-event', function(data) {
        alert(JSON.stringify(data));
});
</script> --}}
<script>
   $(document).ready(function () {
        $('.removeButton').on('click', function() {
            $(this).closest('tr').remove();
            const saleId = $(this).data('sale');
            $.ajax({
                url: `/sales/${saleId}`,
                method: 'GET'
            })
        })
    })
</script>



@endsection
