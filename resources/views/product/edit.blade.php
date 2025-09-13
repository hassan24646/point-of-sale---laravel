@extends('layout.app')
@section('content')
    <form method="POST" enctype='multipart/form-data' action="{{ route('product.update') }}">
        @csrf
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Forms</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Forms</a>
                </li>
            </ul>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Product Form</h4>
                    </div>
                    <div class="card-body">
                        <form>

                            <input type="hidden" name="id" value="{{ $product->id }}">
                            <div class="form-group">
                                <label class="form-label">Category ID</label>
                                <input type="text" class="form-control" name="category_id" value="{{ $product->category_id }}" required />
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" value="{{ $product->name }}" class="form-control" required />
                            </div>

                            <div class="form-group">
                                <label class="form-label">Price</label>
                                <input type="number" name="price" value="{{ $product->price }}" class="form-control" required />
                            </div>

                            <div class="form-group">
                                <label class="form-label">Stock</label>
                                <input type="number" name="stock" value="{{ $product->stock }}" class="form-control" required />
                            </div>
                            
                            <div class="card-action text-center">
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
       @endsection
