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

        // Hanya tampilkan barang yang sudah disetujui Admin (status: tersedia)
        $query = Item::with(['category', 'owner'])->where('status', 'tersedia');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $items = $query->latest()->get();

        return view('welcome', compact('items', 'categories'));
    }
}