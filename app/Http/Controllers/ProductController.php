<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ProductController extends Controller
{
    /**
     * LIST PRODUCTS + FILTERS
     * Admin → sees all
     * User → sees all
     */
    public function index(Request $request)
    {
        $products = Product::with(['category', 'sizes', 'user']);

        // 🔍 Keyword search
        if ($request->filled('keyword')) {
            $products->where('name', 'like', '%' . $request->keyword . '%');
        }

        // 📂 Category name
        if ($request->filled('category')) {
            $products->whereHas('category', function ($q) use ($request) {
                $q->where('name', $request->category);
            });
        }

        // 📏 Size (pivot table)
        if ($request->filled('size')) {
            $products->whereHas('sizes', function ($q) use ($request) {
                $q->where('name', $request->size);
            });
        }

        // 💰 Min price
        if ($request->filled('min_price')) {
            $products->where('price', '>=', $request->min_price);
        }

        // 💰 Max price
        if ($request->filled('max_price')) {
            $products->where('price', '<=', $request->max_price);
        }

         $products = Product::withTrashed()->latest()->paginate(10);

        //  return view('Admin.products.index', compact('products'));
        // $products = $products
        //     ->latest()
        //     ->paginate(5)
        //      ->withQueryString();

        return view('products.index', compact('products'));
    }

    /**
     * SHOW PRODUCT DETAILS
     */
    public function show(Product $product)
    {
        $this->authorize('view', $product);
        return view('products.index', compact('product'));
    }

    /**
     * CREATE FORM
     */
    public function create()
    {
        $this->authorize('create', Product::class);

        return view('products.create', [
            'categories' => Category::all(),
            'sizes' => Size::all(),
        ]);
    }

    /**
     * STORE PRODUCT
     */
    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $request->validate([
            'name' => 'required|string',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'sizes' => 'required|array',
            'sizes.*' => 'exists:sizes,id',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'created_by' => Auth::id(),
        ]);

        $product->sizes()->attach($request->sizes);

        return redirect()->route('products.index');
    }

    /**
     * EDIT FORM
     */
    public function edit(Product $product)
    {
        $this->authorize('update', $product);

        return view('products.edit', [
            'product' => $product,
            'categories' => Category::all(),
            'sizes' => Size::all(),
        ]);
    }

    /**
     * UPDATE PRODUCT
     */
    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $request->validate([
            'name' => 'required|string',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'sizes' => 'required|array',
        ]);

        $product->update($request->only(
            'name','description','price','category_id'
        ));

        $product->sizes()->sync($request->sizes);

        return redirect()->route('products.index');
    }

    /**
     * DELETE PRODUCT
     */
/**
 * Soft delete / Restore product
 */
public function destroy(Product $product)
{
    $this->authorize('delete', $product);

    // Restore if already deleted
    
    if ($product->trashed()) {
        $product->restore();

        return back()->with('success', 'Product restored successfully.');
    }

    // Soft delete
    $product->delete();

    return back()->with('success', 'Product deleted successfully.');
}

public function toggleStatus(Product $product)
{
    $this->authorize('update', $product);

    $product->is_active = ! $product->is_active;
    $product->save();

    return back()->with('success', 'Product status updated.');
}

}
