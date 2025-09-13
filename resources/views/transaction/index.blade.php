@extends('layout.app')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="row m-2">
                <div class="col-md-6">
                    <label class="fw-bold form-label" style="color: black;">Category</label><br>
                    <select name="category" id="categoryDropdown" class="form-control Upper_Section">
                        <option value="">Select Category</option>
                        @foreach (App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="product-list"></div>
                <div class="col-md-6">
                    <label class="fw-bold form-label" style="color: black;">Product</label>
                    <select name="product" id="productDropdown" class="form-control">
                        <option value="">Select Product</option>
                    </select>
                </div>
            </div>
            <div class="row m-2">


                <div class="col-md-3">
                    <label class="fw-bold form-label" style="color: black;">Stock</label>
                    <input type="number"  class="form-control Upper_Section" id="productStock" value="">
                </div>

                <div class="col-md-6">
                    <label class="fw-bold form-label" style="color: black;">Price</label>
                    <input type="text"  class="form-control Upper_Section" id="productPrice" value="">
                </div>

            </div>
            <div class="row m-2">

                <div class="col-md-3">
                    <label class="fw-bold form-label" style="color: black;">Quantity</label>
                    <input type="number" class="form-control Upper_Section" id="productQuantity" value="">
                </div>

                <div class="col-md-5">
                    <label class="fw-bold form-label" style="color: black;">Sub Total</label>
                    <input type="text" class="form-control Upper_Section" id="productSubTotal" value="">

                </div>

                <div class="col-md-4">
                    <label class="fw-bold form-label" style="color: black;">Customer</label>
                    <select name="customer_name" class="form-control " id="customerDropdown">
                        <option value="">Select Customer</option>
                        @foreach (App\Models\Customer::all() as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="row m-2">
                <div class="col-md-3 mt-4">

                    <button class="btn text-light fw-bold inter form-control" style="background-color: skyblue;"
                        id="addToTable">Add</button>
                </div>
            </div>


            <div class="row mt-4 " style="background-color: darkgray;">
                <div class="col-md-12 my-2">
                    <h3 class="d-flex justify-content-center text-light">Selected Products</h3>
                </div>
            </div>

            <div class="row m-3">
                <div class="col-md-12">
                    <form method="POST" action="{{ route('storeTransaction') }}" id="tForm">
                        @csrf
                        <table class="table">
                            <thead>
                                <th>Customer ID</th>
                                <th>Customer</th>
                                <th>Category</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                                <th>Action</th>
                            </thead>
                            <tbody id="tdata">

                            </tbody>
                        </table>
                </div>
            </div>
            <div class="row m-3">
                <div class="col-md-2">
                    <button type="submit" class="btn text-light form-control inter" style="background-color: skyblue;"
                        id="storeTable">Store & Print</button>
                </div>
            </div>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let customerBox = true;

    $(document).ready(function () {

        // When category changes, load corresponding products
        $('#categoryDropdown').on('change', function () {
            const categoryId = $(this).val();
            const productDropdown = $('#productDropdown');

            productDropdown.html('<option value="">Select Product</option>');
            $('#productStock').val('');
            $('#productPrice').val('');

            if (categoryId) {
                $.ajax({
                    url: `/products/category/${categoryId}`,

                    // url: `/products/${categoryId}`,
                    method: 'GET',
                    success: function (products) {
                        productDropdown.prop('disabled', false);
                        products.forEach(function (product) {
                            productDropdown.append(
                                `<option value="${product.id}" data-stock="${product.stock}" data-price="${product.price}">${product.name}</option>`
                            );
                        });
                    },
                    error: function (err) {
                        console.error("Error fetching products:", err);
                    }
                });
            }
        });

        // When product changes, update stock and price
        $('#productDropdown').on('change', function () {
            const selectedOption = $(this).find(':selected');
            const stock = selectedOption.data('stock');
            const price = selectedOption.data('price');

            const originalStock = stock;
            $('#productStock').val(stock || '');
            $('#productPrice').val(price || '');

            // Quantity and Subtotal logic
            $('#productQuantity').off().on('input', function () {
                const quantity = parseInt($(this).val());
                if (quantity < 0) {
                    alert('Quantity cannot be negative!');
                    $(this).val(0);
                    $('#productSubTotal').val(0);
                    $('#productStock').val(originalStock);
                } else if (quantity > stock) {
                    alert('Not enough stock!');
                    $(this).val(0);
                    $('#productSubTotal').val(0);
                    $('#productStock').val(originalStock);
                } else {
                    const subTotal = quantity * price;
                    $('#productSubTotal').val(subTotal || '');
                    $('#productStock').val(stock - quantity);
                }

                if (quantity === 0) {
                    $('#productSubTotal').val(0);
                    $('#productStock').val(originalStock);
                }
            });
        });

        // Add to table
        $('#addToTable').on('click', function () {
            const tCustomer_id = $('#customerDropdown option:selected').val();
            const tCustomer_name = $('#customerDropdown option:selected').text();
            const tCategory = $('#categoryDropdown option:selected').text();
            const tProduct = $('#productDropdown option:selected').text();
            const tProductID = $('#productDropdown option:selected').val();
            const tQuantity = $('#productQuantity').val();
            const tPrice = $('#productPrice').val();
            const tTotal = $('#productSubTotal').val();

            if (!tCustomer_id || !tProductID || tQuantity <= 0) {
                alert("Please select valid values.");
                return;
            }

            $('#tdata').append(`
                <tr>
                    <td>${tCustomer_id}<input type="hidden" name="customer_id[]" value="${tCustomer_id}">
                        <input type="hidden" name="productID[]" value="${tProductID}">
                    </td>
                    <td>${tCustomer_name}<input type="hidden" name="customer_name[]" value="${tCustomer_name}"></td>
                    <td>${tCategory}<input type="hidden" name="category[]" value="${tCategory}"></td>
                    <td>${tProduct}<input type="hidden" name="product[]" value="${tProduct}"></td>
                    <td>${tQuantity}<input type="hidden" name="quantity[]" value="${tQuantity}"></td>
                    <td>${tPrice}<input type="hidden" name="price[]" value="${tPrice}"></td>
                    <td>${tTotal}<input type="hidden" name="total[]" value="${tTotal}"></td>
                    <td><button type="button" class="btn text-light bg-danger deleteBtn">Delete</button></td>
                </tr>
            `);

            if (customerBox) {
                $('#customerDropdown').prop('disabled', true);
                customerBox = false;
            }

            $('.Upper_Section').val('');
            $('#productDropdown').html('<option value="">Select Product</option>');

            $('.deleteBtn').off().on('click', function () {
                $(this).closest('tr').remove();
                if ($('#tdata tr').length === 0) {
                    $('#customerDropdown').prop('disabled', false).val('');
                    customerBox = true;
                }
            });
        });

        // Final Store & Print button
        $('#storeTable').on('click', function (event) {
            event.preventDefault();
            $('form#tForm').submit();
            $('#tdata').html('');
            $('#customerDropdown').prop('disabled', false).val('');
            customerBox = true;
        });

    });
</script>

@endsection
