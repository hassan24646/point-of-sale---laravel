@extends('layout.app') 
@section('content')

<div class="row">
    <div class="col-md-10 mx-auto mt-2">
        {{-- Add New Customer Button --}}
        <button class="btn text-light fw-bold mb-3 inter" style="background-color: black;" data-bs-toggle="modal"
            data-bs-target="#addCustomerModal">
            <i class="fa fa-plus fw-bold"></i> Add Customer
        </button>

        {{-- Customer Table --}}
        <table class="table table-bordered" id="myTable">
            <thead class="table-dark">
                <tr>
                    <th>Sr#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach (App\Models\Customer::all() as $index => $customer)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        {{-- <td class="rounded-1 text-light fw-bold text-center" style="background-color: greenyellow;">
                            P00{{ $customer->id }}
                        </td> --}}
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->address }}</td>
                        <td class="text-end">
                            {{-- Edit Button --}}
                            <button class="btn bg-warning text-light px-3 inter" data-bs-toggle="modal"
                                data-bs-target="#editCustomerModal{{ $customer->id }}">
                                <i class="fa fa-pencil"></i>
                            </button>

                            {{-- Delete Button --}}
                            <a href="{{ route('customer.delete', $customer->id) }}"
                                class="btn bg-danger text-light px-3 inter"
                                onclick="return confirm('Are you sure you want to delete this customer?');">
                                <i class="fa fa-trash"></i>
                            </a>

                            {{-- View (optional) --}}
                            <a href="#" class="btn bg-dark text-light px-3 inter">
                                <i class="fa fa-eye"></i>
                            </a>
                        </td>
                    </tr>

                    {{-- Edit Customer Modal --}}
                    <div class="modal fade" id="editCustomerModal{{ $customer->id }}">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit {{ $customer->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('customer.edit') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $customer->id }}">

                                        <label class="form-label fw-bold">Name</label>
                                        <input name="name" class="form-control" value="{{ $customer->name }}">

                                        <label class="form-label fw-bold mt-2">Phone</label>
                                        <input name="phone" class="form-control" value="{{ $customer->phone }}">

                                        <label class="form-label fw-bold mt-2">Address</label>
                                        <textarea name="address" class="form-control" rows="3">{{ $customer->address }}</textarea>

                                        <button type="submit" class="btn mt-3 bg-warning text-white">Update</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>

        {{-- Add New Customer Modal --}}
        <div class="modal fade" id="addCustomerModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Customer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('customer.add') }}" method="POST">
                            @csrf

                            <label class="form-label fw-bold">Name</label>
                            <input name="name" class="form-control" placeholder="Enter name">

                            <label class="form-label fw-bold mt-2">Phone</label>
                            <input name="phone" class="form-control" placeholder="Enter phone number">

                            <label class="form-label fw-bold mt-2">Address</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Enter address"></textarea>

                            <button type="submit" class="btn mt-3 text-white" style="background-color: black;">Add</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection