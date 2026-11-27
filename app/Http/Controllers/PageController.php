<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $viralProducts = Product::active()
            ->with('category')
            ->take(3)
            ->get();

        return view('pages.home', [
            'viralProducts' => $viralProducts,
        ]);
    }

    public function belanja()
    {
        $sembakoCategory = Category::active()->where('slug', 'sembako-pokok')->first();

        $sembakoProducts = $sembakoCategory
            ? $sembakoCategory->products()->active()->orderBy('name')->get()
            : Product::active()->orderBy('name')->get();

        // All non-sembako categories with their active products
        $otherCategories = Category::active()
            ->where('slug', '!=', 'sembako-pokok')
            ->with(['products' => function ($query) {
                $query->active()->orderBy('name');
            }])
            ->get();

        // Flat list for backward compat (used in legacy view section & tests)
        $otherProducts = Product::active()
            ->when($sembakoCategory, function ($query) use ($sembakoCategory) {
                $query->where('category_id', '!=', $sembakoCategory->id);
            })
            ->orderBy('name')
            ->get();

        return view('pages.belanja', [
            'sembakoCategory'  => $sembakoCategory,
            'sembakoProducts'  => $sembakoProducts,
            'otherCategories'  => $otherCategories,
            'otherProducts'    => $otherProducts,
        ]);
    }

    public function pelayanan()
    {
        return view('pages.pelayanan');
    }

    public function keranjang()
    {
        return view('pages.keranjang');
    }

    public function checkout()
    {
        return view('pages.checkout');
    }

    public function tentangKami()
    {
        return view('pages.tentang-kami');
    }

    public function kontak()
    {
        return view('pages.kontak');
    }
}
