<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category','brand'])->where('is_active', true)->orderBy('id','desc')->paginate(12);
        return Inertia::render('Products/Index', [
            'products' => ProductResource::collection($products)
        ]);
    }
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
        ->where('is_active', true)
        ->with(['category', 'brand'])
        ->firstOrFail();
    
    return Inertia::render('Products/Show', [
        'product' => new ProductResource($product)
    ]);
    }
}
