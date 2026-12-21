<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    // Display Home Page
    public function home()
    {
        $products = Product::take(4)->get();

        return view('home', compact('products'));
    }

    // Display Products List
    public function index()
    {
        $products = Product::paginate(8);

        return view('products.index', compact('products'));
    }

    // Display Add Product Form
    public function create()
    {
        return view('products.create');
    }

    // Save New Product
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required',
                'description' => 'required',
                'price' => 'required|numeric',
                'image' => 'required',
            ]);

            Product::create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'image' => $request->image,
            ]);

            return redirect()
                ->route('products.create')
                ->with('success', 'Successfully saved a new product.');

        } catch (ValidationException $e) {
            return back()
                ->withInput()
                ->with('error', 'Saved a new product failed.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Saved a new product failed.');
        }
    }
}
