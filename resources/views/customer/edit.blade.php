@extends('layout.app')
@section('content')
<form method="POST" enctype='multipart/form-data' action="{{ route('customer.update') }}">
    @csrf
    <input type="hidden" name="id" value="{{ $customer->id }}">
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Forms</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home">
                        <a href="#"><i class="icon-home"></i></a>
                    </li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="#">Forms</a></li>
                </ul>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Customer Form</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="form-label">Customer Name</label>
                                <input type="text" name="name" value="{{ $customer->name }}" class="form-control" required />
                            </div>

                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <input type="number" name="phone" value="{{ $customer->phone }}" class="form-control" required />
                            </div>

                            <div class="form-group">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" value="{{ $customer->address }}" class="form-control" required />
                            </div>

                            <div class="card-action text-center">
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
