<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChartController;
use App\Filament\Pages\Invoice;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Broadcast;


Route::view('login', 'auth.login')->name('login');
Route::view('register', 'auth.register')->name('auth.register');
Route::post('admin/register', [AuthController::class, 'register'])->name('auth.register.submit');
Route::post('admin/login', [AuthController::class, 'login'])->name('auth.login.submit');
Route::get('logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Route::middleware(['auth'])->group(function () {


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('category/show', 'category.show')->name('category.show');
    Route::view('category/create', 'category.create')->name('category.create');
    Route::post('category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::view('category/index', 'category.index')->name('category.index');
    Route::get('/categories', [CategoryController::class, 'index'])->name('name_table');
    Route::get('category/{id}/products', [CategoryController::class, 'showProducts'])->name('show_products');


    Route::view('product','product.create')->name('product.create');
    Route::view('index','product.index')->name('products');
    Route::post('product/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
    Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('product/update', [ProductController::class, 'update'])->name('product.update');
    Route::get('/products/category/{id}', [TransactionController::class, 'getProductsByCategory']);


    Route::post('customer/store', [CustomerController::class, 'store'])->name('customer.store');
    Route::view('customer/create', 'customer.create')->name('customer.create');
    Route::view('customer','customer.index')->name('customer.index');
    Route::post('customer/add', [CustomerController::class, 'add'])->name('customer.add');
    Route::get('/customer/edit/{id}', [CustomerController::class, 'edit'])->name('customer.edit');
    Route::post('customer/update', [CustomerController::class, 'update'])->name('customer.update');
    Route::get('customer/delete/{id}', [CustomerController::class, 'delete'])->name('customer.delete');


    Route::view('sale','sale.index')->name('sale.show');
    Route::get('/sales/{id}', [SaleController::class, 'show'])->name('sales.show');
    Route::get('/sales/data', [SaleController::class, 'getSaleData'])->name('saleData');
    Route::get('/sale/delete/{id}', [SaleController::class, 'delete'])->name('sale.delete');
    Route::view('saleitem','sale.show')->name('sales.index');


    Route::get('/saleitems', [TransactionController::class, 'index']);
    Route::view('transaction', 'transaction.index')->name('transaction');
    Route::post('/transaction/post',  [TransactionController::class, 'store'])->name('storeTransaction');
    Route::view('invoice',  'transaction.invoice')->name('transactionPDF');


    Route::view('chart',  'sale.sales_chart')->name('chart');
    Route::get('/daily-sales', [ChartController::class, 'dailySales'])->name('daily-sales');
    Route::get('/api/sales-data', [ChartController::class, 'allSalesData'])->name('sales.data');
    Route::get('/sales-chart', [ChartController::class, 'showSalesChart'])->name('sales.chart');

//  });

Route::get('invoice/view/{sale}', function (Sale $sale) {
    $sale->load(['customer', 'items.product']);
    return view('transaction.invoice', ['sale' => $sale]);
})->name('transaction.invoice');



