<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show Create Category Form
    public function createCategory()
    {
        return view('categories.create');
    }

    // Store Category
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Category::create($request->all());

        return redirect()->route('products.index')->with('success', 'Category created successfully!');
    }

    // Show Create Product Form
    public function createProduct()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // Store Product
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }

    // Show All Products
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }
}