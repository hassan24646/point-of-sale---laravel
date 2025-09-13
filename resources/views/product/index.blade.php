@extends('layout.app')
@section('content')

<div class="col-md-12">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="card-title mb-0">Multi Filter Select</h4>
      <a href="{{ route('product.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>
    
    <div class="card-body">
      <div class="table-responsive">
        <table id="multi-filter-select" class="display table table-striped table-hover">
          <thead>
            <tr>
              <th>ID</th>
              <th>Category</th> 
              <th>Name</th>
              <th>Barcode</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Action</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
              @foreach (App\Models\Product::all() as $key => $product)
              <tr>
                  <td>{{ $key + 1 }}</td>
                  <td>{{ $product->category->name }}</td>
                  <td>{{ $product->name }}</td>
                  <td>{{ $product->barcode }}</td>
                  <td>{{ $product->price }}</td>
                  <td>{{ $product->stock }}</td>
                  <td>
                      <a href="{{ route('product.delete', $product->id) }}" class="btn btn-danger"
                          onclick="return confirm('Are you sure you want to delete this item?')">Delete</a> 
                  </td>
                  <td>
                      <a href="{{ route('product.edit', $product->id) }}" class="btn btn-secondary">Edit</a> 
                  </td> 
              </tr>
              @endforeach  
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#multi-filter-select').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true
        });
    });
</script> 


   

@endsection
