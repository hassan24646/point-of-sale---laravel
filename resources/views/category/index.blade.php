@extends('layout.app')
@section('content')

{{-- <div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Tables</h1>
    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
        For more information about DataTables, please visit the <a target="_blank"
            href="https://datatables.net">official DataTables documentation</a>.</p>
            

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>product name</th>
                                <th>Details</th>
                                
                                
                                
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (App\Models\Category::all() as $key => $cat)
                                <tr>
                                    <td>{{$key + 1}}</td>
                                    <td>{{ $cat->name }}</td> 
                                    
                                    
                                   
                                     <td>
                                        <a href="{{route('show_products',$cat->id)}}" class="btn btn-danger">Details</a>
                                    </td> 
                                
                                </tr>
                            @endforeach
                        </tbody> 
                    </table>
                </div>
            </div>
        </div>

    </div> --}}

    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Tables</h1>
        <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
            For more information about DataTables, please visit the 
            <a target="_blank" href="https://datatables.net">official DataTables documentation</a>.
        </p>
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Category List</h6>
            <a href="{{ route('category.create') }}" class="btn btn-sm btn-primary">+ Add Category</a>
        </div>
        <!-- DataTables Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category Name</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (App\Models\Category::all() as $key => $cat)
                                <tr class="data-row">
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $cat->name }}</td>
                                    <td>
                                        <a href="{{ route('show_products', $cat->id) }}" 
                                           class="btn btn-danger details-btn"
                                           data-name="{{ $cat->name }}">Details</a>
                                    </td> 
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
    
                <!-- Display total rows -->
                <p id="rowCount" class="mt-3 font-weight-bold text-info"></p>
            </div>
        </div>
    </div>
    
    <!-- JavaScript Section -->
    <script>
        // Wait until the page is fully loaded
        document.addEventListener("DOMContentLoaded", function() {
            // Add click event to each "Details" button
            const detailButtons = document.querySelectorAll('.details-btn');
    
            detailButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const productName = this.getAttribute('data-name');
                    alert("You clicked Details for: " + productName);
                });
            });
    
            
            const rowCount = document.querySelectorAll('#dataTable tbody tr').length;
            document.getElementById('rowCount').innerText = "Total Rows: " + rowCount;
    
            // Optional: Highlight row on hover (add style via JS or CSS)
            const rows = document.querySelectorAll('.data-row');
            rows.forEach(row => {
                row.addEventListener('mouseover', () => {
                    row.style.backgroundColor = "#f0f8ff";
                });
                row.addEventListener('mouseout', () => {
                    row.style.backgroundColor = "";
                });
            });
        });
    </script>
    
@endsection