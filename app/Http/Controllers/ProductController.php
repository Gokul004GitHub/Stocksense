<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'in_stock')      $query->inStock();
            elseif ($status === 'low_stock') $query->lowStock();
            elseif ($status === 'out_of_stock') $query->outOfStock();
        }

        if ($request->filled('q')) {
            $query->search($request->input('q', ''));
        }

        $products   = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('products.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'sku'            => 'required|string|unique:products,sku',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'cost_price'     => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'reorder_point'  => 'required|integer|min:0',
            'barcode'        => 'nullable|string|unique:products,barcode',
            'image_url'      => 'nullable|url',
            'is_active'      => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(4);

        Product::create($data);

        return redirect()->route('products.index')
                         ->with('success', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        $product->load('category');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        return view('products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'sku'            => 'required|string|unique:products,sku,' . $product->id,
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'cost_price'     => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'reorder_point'  => 'required|integer|min:0',
            'barcode'        => 'nullable|string|unique:products,barcode,' . $product->id,
            'image_url'      => 'nullable|url',
            'is_active'      => 'boolean',
        ]);

        $product->update($data);

        return redirect()->route('products.show', $product)
                         ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
                         ->with('success', 'Product deleted.');
    }

    public function search(Request $request)
    {
        $term = $request->input('q', '');

        $results = Product::search($term)
            ->with('category')
            ->limit(10)
            ->get()
            ->map(fn ($p) => [
                'id'     => $p->id,
                'name'   => $p->name,
                'sku'    => $p->sku,
                'price'  => $p->price,
                'stock'  => $p->stock_quantity,
                'status' => $p->stock_status,
            ]);

        return response()->json($results);
    }

    public function restock(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1']);
        $product->increment('stock_quantity', $data['quantity']);

        return back()->with('success', "Added {$data['quantity']} units to {$product->name}.");
    }
}
