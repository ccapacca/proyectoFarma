<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductLot;
use App\Services\StorageService;
use Illuminate\Http\Request;

class ProductAdminController extends Controller
{
    public function __construct(private StorageService $storage) {}

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($search = $request->search) {
            $query->search($search);
        }

        if ($category = $request->category) {
            $query->where('category_id', $category);
        }

        $products   = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_url'] = $this->storage->uploadProductPhoto($request->file('image'));
        }

        unset($data['image']);

        $product = Product::create($data);

        AuditLog::record('product_created', 'products', $product->id, null, $data);

        return redirect()->route('admin.products.index')
            ->with('success', "Producto '{$product->name}' creado exitosamente.");
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        $old = $product->toArray();

        if ($request->hasFile('image')) {
            $data['image_url'] = $this->storage->uploadProductPhoto($request->file('image'));
        }

        unset($data['image']);

        $product->update($data);

        AuditLog::record('product_updated', 'products', $product->id, $old, $data);

        return redirect()->route('admin.products.index')
            ->with('success', "Producto '{$product->name}' actualizado.");
    }

    public function destroy(Product $product)
    {
        AuditLog::record('product_deleted', 'products', $product->id, $product->toArray(), null);
        $product->update(['is_active' => false]);

        return redirect()->route('admin.products.index')
            ->with('success', "Producto '{$product->name}' desactivado.");
    }

    public function addLot(Request $request, Product $product)
    {
        $request->validate([
            'lot_number'      => 'required|string|max:100',
            'expiration_date' => 'required|date|after:today',
            'quantity'        => 'required|integer|min:1',
        ]);

        ProductLot::create([
            'product_id'      => $product->id,
            'lot_number'      => $request->lot_number,
            'expiration_date' => $request->expiration_date,
            'quantity'        => $request->quantity,
        ]);

        $product->increment('stock_quantity', $request->quantity);

        return back()->with('success', 'Lote agregado y stock actualizado.');
    }
}
