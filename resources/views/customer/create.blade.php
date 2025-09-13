@extends('layout.app')
@section('content')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <!-- Page Title & Breadcrumbs -->
                <div class="page-header">
                    <h4 class="page-title">Customer Management</h4>
                    <ul class="breadcrumbs">
                        <li class="nav-home">
                            <a href="#"><i class="icon-home"></i></a>
                        </li>
                        <li class="separator"><i class="icon-arrow-right"></i></li>
                        <li class="nav-item"><a href="#">Customers</a></li>
                        <li class="separator"><i class="icon-arrow-right"></i></li>
                        <li class="nav-item"><a href="#">Add</a></li>
                    </ul>
                </div>

                <!-- Form Section -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Add New Customer</div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('customer.store') }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label for="name">Customer Name</label>
                                        <input type="text" id="name" class="form-control" name="name" required />
                                    </div>

                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" id="phone" class="form-control" name="phone" required />
                                    </div>

                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <input type="text" id="address" class="form-control" name="address" required />
                                    </div>

                                    <div class="form-group mt-3">
                                        <button type="submit" class="btn btn-success">Save Customer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div> 
    </div> 
@endsection
