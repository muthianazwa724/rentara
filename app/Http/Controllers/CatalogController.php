<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Item::with(['category', 'owner'])
            ->where('status', 'tersedia');

        // Filter berdasarkan kata kunci pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori yang dipilih
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Prioritaskan barang yang sedang aktif dipromosikan di urutan teratas
        $items = $query
            ->orderByRaw("CASE WHEN promotion_status = 'aktif' AND promoted_until > NOW() THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        return view('welcome', compact('items', 'categories'));
    }
}