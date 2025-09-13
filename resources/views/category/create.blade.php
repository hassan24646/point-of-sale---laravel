@extends('layout.app') 
@section('content')

<!-- Category Management Page -->
<div class="container">

    <!-- Page Title & Breadcrumbs -->
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Category Management</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Categories</a></li>
            </ul>
        </div>

        <!-- Form Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header"><div class="card-title">Add New Category</div></div>
                    <div class="card-body">
                        <form action="{{ route('category.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="name">Category Name</label>
                                <input type="text" id="nameInput" class="form-control" name="name" required />
                            </div>
                            <div class="form-group mt-3">
                                <button type="submit" class="btn btn-success btn-block">Save Category</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        {{-- <div class="card mt-4 shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Category List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (App\Models\Category::all() as $key => $cat)
                                <tr class="data-row">
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $cat->name }}</td>
                                    <td>
                                        <a href="{{ route('show_products', $cat->id) }}" 
                                           class="btn btn-info btn-sm details-btn" 
                                           data-name="{{ $cat->name }}">
                                           View Products
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p id="rowCount" class="mt-3 font-weight-bold text-info"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS for interactivity -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Add click event to all "View Products" buttons
        const detailButtons = document.querySelectorAll('.details-btn');
        detailButtons.forEach(button => {
            button.addEventListener('click', function () {
                const productName = this.getAttribute('data-name');
                alert("You clicked View Products for: " + productName);
            });
        });

        // Count table rows
        const rowCount = document.querySelectorAll('#dataTable tbody tr').length;
        document.getElementById('rowCount').innerText = "Total Categories: " + rowCount;

        // Hover effect
        document.querySelectorAll('.data-row').forEach(row => {
            row.addEventListener('mouseover', () => row.style.backgroundColor = "#f0f8ff");
            row.addEventListener('mouseout', () => row.style.backgroundColor = "");
        });
    });
</script> --}}

@endsection
