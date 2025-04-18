<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * HomeController konstruktor.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Bosh sahifa.
     */
    public function index()
    {
        // Mahsulotlar ro'yxatini olish
        $products = Product::paginate(10); // Har bir sahifada 10 ta mahsulot

        return view('home', compact('products'));
    }

    /**
     * Mahsulotni o'chirish.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('home')->with('success', 'Mahsulot o\'chirildi!');
    }
}
