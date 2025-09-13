@extends('layout.app')
@section('content')

<div class="col-md-12">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="card-title mb-0">Multi Filter Select</h4>
      <a href="{{ route('customer.create') }}" class="btn btn-primary">+ Add Customers</a>
    </div>
    
    <div class="card-body">
      <div class="table-responsive">
        <table id="multi-filter-select" class="display table table-striped table-hover">
          <thead>
            <tr>
              <th>ID</th>
             <th>Name</th>
              <th>phone</th>
              <th>Address</th>
              <th>Action</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach (App\Models\Customer::all() as $index => $customer)
              <tr>
                <td>{{ $index + 1 }}</td>
                  <td>{{ $customer->name }}</td>
                  <td>{{ $customer->phone }}</td>
                  <td>{{ $customer->address }}</td>
                  
                  <td>
                     
                          <a href="{{ route('customer.delete', $customer->id) }}"
                            class="btn bg-danger"
                            onclick="return confirm('Are you sure you want to delete this customer?')">Delete</a>
                            
                        
                  </td>
                  <td>
                      <a href="{{ route('customer.edit', $customer->id) }}" class="btn btn-secondary">Edit</a> 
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