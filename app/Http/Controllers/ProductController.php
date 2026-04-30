<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        return view('welcome', compact('products'));
    }

    public function create() {
        return view('create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'price' => 'required|numeric',
            'category' => 'required',
            'image_url' => 'required',
            'description' => 'required',
        ]);

        Product::create($request->all());
        return redirect('/')->with('success', 'Produk Berhasil Ditambah!');
    }

    public function show(Product $product) {
        return view('detail', compact('product'));
    }
}