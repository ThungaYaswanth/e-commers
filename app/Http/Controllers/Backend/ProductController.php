<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->get();

        return view('backend.pages.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('backend.pages.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'    => 'required',
            'name'           => 'required',
            'sale_price'     => 'required',
            'original_price' => 'required',
            'stock'          => 'required|integer|min:0',
            'thumbnail'      => 'nullable|image',
            'gallery.*'      => 'nullable|image',
        ]);

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request
                ->file('thumbnail')
                ->store('products', 'public');
        }

        $galleryImages = [];

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $path = $image->store('products/gallery', 'public');
                $galleryImages[] = $path;
            }
        }

        Product::create([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name),
            'thumbnail'      => $thumbnail,
            'gallery'        => json_encode($galleryImages),
            'sale_price'     => $request->sale_price,
            'original_price' => $request->original_price,
            'color'          => $request->color,
            'weight'         => $request->weight,
            'stock'          => $request->stock,
            'description'    => $request->description,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Created Successfully');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $categories = Category::all();

        return view('backend.pages.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id'    => 'required',
            'name'           => 'required',
            'sale_price'     => 'required',
            'original_price' => 'required',
            'stock'          => 'required|integer|min:0',
            'thumbnail'      => 'nullable|image',
            'gallery.*'      => 'nullable|image',
        ]);

        $thumbnail = $product->thumbnail;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request
                ->file('thumbnail')
                ->store('products', 'public');
        }

        if ($request->hasFile('gallery')) {
            $galleryImages = [];

            foreach ($request->file('gallery') as $image) {
                $path = $image->store('products/gallery', 'public');
                $galleryImages[] = $path;
            }

            $gallery = json_encode($galleryImages);
        } else {
            $gallery = $product->gallery;
        }

        $product->update([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name),
            'thumbnail'      => $thumbnail,
            'gallery'        => $gallery,
            'sale_price'     => $request->sale_price,
            'original_price' => $request->original_price,
            'color'          => $request->color,
            'weight'         => $request->weight,
            'stock'          => $request->stock,
            'description'    => $request->description,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Updated Successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Deleted Successfully');
    }
}