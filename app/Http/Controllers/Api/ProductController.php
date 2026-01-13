<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Product::latest()->paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image'         => 'required|image|mimes:jpeg,jpg,png|max:5000',
            'title'         => 'required|min:5',
            'description'   => 'required|min:10',
            'price'         => 'required|numeric',
            'stock'         => 'required|numeric'
        ]);

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $image->storeAs('products', $image->hashName());
            $validated['image'] = $image->hashName();
        }

        $product = Product::create($validated);

        return response()->json($product,201);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Product::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {   
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'image'         => 'sometimes|image|mimes:jpeg,jpg,png|max:5000',
            'title'         => 'sometimes|min:5',
            'description'   => 'sometimes|min:10',
            'price'         => 'sometimes|numeric',
            'stock'         => 'sometimes|numeric'
        ]);

        if ($request->hasFile('image')) {

            Storage::delete('products/'.$product->image);

            $image = $request->file('image');
            $image->storeAs('products', $image->hashName());
            $validated['image'] = $image->hashName();
        }

        $product->update($validated);

        return response()->json($product);  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        
        Storage::delete('products/'.$product->image);

        $product->delete();

        return response()->json(['message' => 'Berhasil Dihapus']);
    }
}
