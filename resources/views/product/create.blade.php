@extends('layout.app')
@section('content')
    <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h3 class="fw-bold mb-3">Add New Product</h3>
                    <ul class="breadcrumbs mb-3">
                        <li class="nav-home">
                            <a href="#"><i class="icon-home"></i></a>
                        </li>
                        <li class="separator"><i class="icon-arrow-right"></i></li>
                        <li class="nav-item"><a href="#">Products</a></li>
                        <li class="separator"><i class="icon-arrow-right"></i></li>
                        <li class="nav-item"><a href="#">Add Product</a></li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Product Details</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label for="category_id">Category</label>
                                            <select name="category_id" class="form-control" required>
                                                @foreach (App\Models\Category::all() as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="name">Product Name</label>
                                            <input type="text" class="form-control" name="name" required />
                                        </div>
                                        <div class="form-group">
                                            <label for="barcode">Barcode</label>
                                            <input type="number" class="form-control" name="barcode" required />
                                        </div>

                                        <div class="form-group">
                                            <label for="price">Price ($)</label>
                                            <input type="number" step="0.01" class="form-control" name="price" required />
                                        </div>
                                        <div class="form-group">
                                            <label for="stock">Stock Quantity</label>
                                            <input type="number" class="form-control" name="stock" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form> 
@endsection
