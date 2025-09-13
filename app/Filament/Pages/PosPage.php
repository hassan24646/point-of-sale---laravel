<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Actions\Action;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\ActionGroup;
use App\Models\Sale;
use BackedEnum;


class PosPage extends Page implements Forms\Contracts\HasForms,HasTable
{
    use Forms\Concerns\InteractsWithForms;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-credit-card';

    protected static \UnitEnum|string|null $navigationGroup = 'POS Management';

    protected static ?string $navigationLabel = 'Pos Page';

    protected string $view = 'filament.pages.pos-page';
    use InteractsWithTable;

    public $cart = [];

    public $category_id = null;
    public $product_id = null;
    public $quantity = null;
    public $customer_id = null;

    public $stock = null;
    public $price = null;
    public $subtotal = null;

    public function addProduct()
    {
        $product = Product::find($this->product_id);
        $customer = Customer::find($this->customer_id);
        $category = Category::find($this->category_id);

        $quantity = $this->quantity;
        $price = $product->price;
        $total = $quantity * $price;

        if ($quantity > $this->stock) {
            session()->flash('error', 'Requested quantity exceeds available stock.');
            return;
        }

        $this->cart[] = [
            'id' => $product->id,
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'category_name' => $category->name,
            'product_name' => $product->name,
            'quantity' => $quantity,
            'price' => $price,
            'total' => $total,
        ];

        $this->stock -= $quantity;
    }

    public function removeProduct($id)
    {
        $this->cart = collect($this->cart)
            ->where('id', '!=', $id)
            ->values()
            ->toArray();
    }

    public function updatedProductId($value)
    {
        $product = Product::find($value);
        if ($product) {
            $this->stock = $product->stock;
            $this->price = $product->price;
            if ($this->quantity) {
                $this->subtotal = $this->quantity * $product->price;
            } else {
                $this->subtotal = null;
            }
        } else {
            $this->stock = null;
            $this->price = null;
            $this->subtotal = null;
        }
    }

    public function updatedQuantity($value)
    {
        if ($this->price && $value) {
            $this->subtotal = $this->price * $value;
        } else {
            $this->subtotal = null;
        }
    }

    public function getFormSchema(): array
    {
        return [
            Select::make('category_id')
                ->label('Category')
                ->options(Category::pluck('name', 'id')->toArray())
                ->reactive()
                ->live()
                ->afterStateUpdated(fn ($set) => $set('product_id', null)),

                Select::make('product_id')
                ->label('Product')
                ->options(function ($get) {
                    $categoryId = $get('category_id');
                    \Log::info('Selected category_id:', [$categoryId]);

                    if (! $categoryId) {
                        return [];
                    }

                    $products = Product::where('category_id', $categoryId)
                        ->pluck('name', 'id')
                        ->toArray();

                    \Log::info('Products for category:', $products);

                    return $products;
                })
                ->reactive()
                ->live()
                ->searchable()
                ->disabled(fn ($get) => ! $get('category_id')),

            TextInput::make('stock')
                ->numeric()
                ->disabled()
                ->dehydrated(false)
                ->reactive()
                ->default(fn ($get) => $get('stock')),
            TextInput::make('price')
                ->numeric()
                ->disabled()
                ->dehydrated(false)
                ->reactive()
                ->default(fn ($get) => $get('price')),

            TextInput::make('quantity')
                ->numeric()
                ->required()
                ->reactive()
                ->live(),

            TextInput::make('subtotal')
                ->numeric()
                ->disabled()
                ->dehydrated(false)
                ->reactive()
                ->default(fn () => $this->subtotal),

            Select::make('customer_id')
                ->label('Customer')
                ->options(Customer::pluck('name', 'id')->toArray())
                ->required()

        ];
    }

    public function storeCart()
{


        $customer = Customer::find($this->customer_id);
        if (!$customer) {
            session()->flash('error', 'Customer not found.');
            return;
        }

        $customerName = $customer->name;
        $grandTotal = collect($this->cart)->sum('total');

        // Create Sale
        $sale = Sale::create([
            'customer_id' => $this->customer_id,
            'customer_name' => $customerName,
            'total_amount' => $grandTotal,
        ]);

        foreach ($this->cart as $item) {
            \App\Models\SaleItem::create([
                'sale_id' => $sale->id,
                'category' => $item['category_name'],
                'product_id' => $item['id'],
                'product' => $item['product_name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['total'],
            ]);

            $product = \App\Models\Product::find($item['id']);
            if ($product) {
                $product->decrement('stock', $item['quantity']);
            }
        }

        $this->cart = [];
        $this->reset(['category_id', 'product_id', 'quantity', 'customer_id', 'stock', 'price', 'subtotal']);

       $sale->load(['customer', 'items.product']);


         return redirect()->route('transaction.invoice', $sale);


}

    public function table(Table $table): Table
    {
        return $table
            ->heading('🛒 Selected Products')
            ->records(fn () => collect($this->cart))
            ->columns([
                TextColumn::make('customer_id')->label('Customer ID')->sortable()->searchable(),
                TextColumn::make('customer_name')->label('Customer')->sortable()->searchable(),
                TextColumn::make('category_name')->label('Category'),
                TextColumn::make('product_name')->label('Product'),
                TextColumn::make('quantity')->label('Qty'),
                TextColumn::make('price')->label('Price'),
                TextColumn::make('total')->label('Total')->color('success')->weight('bold'),
            ])
            ->striped()
            ->paginated(false);
    }
}



