<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->filled('search') ? trim((string) $request->input('search')) : null;
        $categoryId = $request->filled('category_id') ? (int) $request->input('category_id') : null;

        $items = Item::with('category')
            ->filter($search, $categoryId)
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('items.index', compact('items', 'categories', 'search', 'categoryId'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.create', compact('categories'));
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        Item::create($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', 'Data aset berhasil ditambahkan.');
    }

    public function show(Item $item): View
    {
        $item->load('category');

        $recentBorrowings = $item->borrowings()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('items.show', compact('item', 'recentBorrowings'));
    }

    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', "Data aset \"{$item->name}\" berhasil diperbarui.");
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->borrowings()->exists()) {
            return back()->with(
                'error',
                "Aset \"{$item->name}\" tidak dapat dihapus karena masih memiliki riwayat transaksi peminjaman."
            );
        }

        $name = $item->name;
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', "Data aset \"{$name}\" berhasil dihapus.");
    }
}
