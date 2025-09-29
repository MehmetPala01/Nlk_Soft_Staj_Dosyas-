<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::where('user_id', Auth::id())->get();
        return view('product', compact('products'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'urunName' => 'required',
            'urunFiyat' => 'required|numeric',
            'urunAdet' => 'required|integer',
            'urunDetay' => 'nullable|string',
        ]);

        Product::create([
            'user_id' => Auth::id(),
            'urunName' => $request->urunName,
            'urunFiyat' => $request->urunFiyat,
            'urunAdet' => $request->urunAdet,
            'urunDetay' => $request->urunDetay,
        ]);

        return redirect()->back()->with('success', 'Ürün başarıyla eklendi!');
    }

    public function deleteById(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

        $product = Product::find($request->id);

        if (!$product) {
            return redirect()->back()->with('error', 'Ürün bulunamadı.');
        }

        // Sadece ürünü ekleyen kullanıcı silebilir
        if ($product->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Yetkiniz yok.');
        }

        $product->delete();

        return redirect()->back()->with('success', 'Ürün başarıyla silindi.');
    }


    public function edit($id)
    {
        $product = Product::findOrFail($id);

        if ($product->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Yetkiniz yok.');
        }

        return view('edit', compact('product'));
    }


    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Yetkiniz yok.');
        }

        $request->validate([
            'urunName' => 'required',
            'urunFiyat' => 'required|numeric',
            'urunAdet' => 'required|integer',
            'urunDetay' => 'nullable|string',
        ]);

        $product->update([
            'urunName' => $request->urunName,
            'urunFiyat' => $request->urunFiyat,
            'urunAdet' => $request->urunAdet,
            'urunDetay' => $request->urunDetay,
        ]);

        return redirect()->route('product.index')->with('success', 'Ürün başarıyla güncellendi!');
    }
}
