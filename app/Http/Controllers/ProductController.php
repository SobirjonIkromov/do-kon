<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Mahsulotlar ro'yxatini ko'rsatish
    public function index(Request $request)
    {
        $productType = $request->get('product_type');

        $query = $query = Product::where('user_id', Auth::id());

        if ($productType) {
            $query->where('product_type', $productType);
        }

        $products = $query->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    // Mahsulot yaratish sahifasi
    public function create()
    {
        return view('admin.products.create');
    }

    // Mahsulotni saqlash
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'stock' => 'required|integer',
            'unit' => 'required|string',
            'product_type' => 'required|string',
        ]);

        $product = new Product($validated);
        $product->user_id = Auth::id();

        if ($request->hasFile('image_url')) {
            $imagePath = $request->file('image_url')->store('public/image_url');
            $product->image_url = basename($imagePath);
        }

        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Mahsulot muvaffaqiyatli qo‘shildi!');
    }

    // Mahsulotni ko'rsatish
    // Mahsulotni ko'rsatish
    public function show($id)
    {
        $product = Product::findOrFail($id);  // Mahsulotni ID orqali topish
        return response()->json($product);  // Mahsulotni JSON shaklida qaytarish
    }

    // Mahsulotni tahrirlash (JSON formatda)
    public function edit($id)
    {
        $product = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return response()->json($product);
    }

    // Mahsulotni yangilash
    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'description' => 'nullable|string',
        'stock' => 'required|integer',
        'unit' => 'required|string',
        'product_type' => 'required|string',
    ]);

    $product = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
    $product->update($validated);

    // AJAX uchun JSON javob
    return response()->json([
        'success' => true,
        'message' => 'Mahsulot muvaffaqiyatli yangilandi!'
    ]);
}




    // Mahsulotni o'chirish
    public function destroy($id)
    {
        $product = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $product->delete();

        return response()->json(['success' => true, 'message' => 'Mahsulot o‘chirildi!']);
    }

    // Mahsulotlarni qidirish (AJAX uchun)
    public function search(Request $request)
    {
        $query = $request->input('query');  // Qidiruv so'rovi
        $productType = $request->input('product_type');  // Mahsulot turini olish

        // Mahsulotlarni faqat o'z foydalanuvchisi bilan cheklash va filtrlash
        $products = Product::where('user_id', Auth::id())  // Faqat hozirgi foydalanuvchining mahsulotlari
            ->when($productType, function ($q) use ($productType) {
                return $q->where('product_type', $productType);  // Mahsulot turini filtrlash
            })
            ->when($query, function ($q) use ($query) {
                // Mahsulot nomi va tavsifi bo'yicha AND shart bilan qidirish
                return $q->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%$query%")
                        ->orWhere('description', 'LIKE', "%$query%");
                });
            })
            ->paginate(10);  // Paginatsiya bilan faqat 10 ta mahsulotni ko'rsatish

        // JSON formatida javob qaytarish
        return response()->json([
            'data' => $products->items(),  // Mahsulotlar ro'yxati
            'meta' => [
                'current_page' => $products->currentPage(),  // Hozirgi sahifa
                'has_more_pages' => $products->hasMorePages(),  // Keyingi sahifa bormi?
                'total' => $products->total(),  // Jami mahsulotlar soni
            ],
        ]);
    }
}
