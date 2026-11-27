<?php

namespace App\Http\Controllers;

use App\Enums\BorrowingStatus;
use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $totalAssets = Item::count();
        $totalAvailableStock = (int) Item::sum('stock');

        $borrowingQuery = Borrowing::query()
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id));

        $activeBorrowingsCount = (clone $borrowingQuery)
            ->where('status', BorrowingStatus::Approved)
            ->count();

        $pendingBorrowingsCount = (clone $borrowingQuery)
            ->where('status', BorrowingStatus::Pending)
            ->count();

        $recentBorrowings = (clone $borrowingQuery)
            ->with(['user', 'item.category'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockItems = $isAdmin
            ? Item::with('category')
                ->where('stock', '<=', Item::LOW_STOCK_THRESHOLD)
                ->orderBy('stock')
                ->take(5)
                ->get()
            : collect();

        return view('dashboard.index', compact(
            'isAdmin',
            'totalAssets',
            'totalAvailableStock',
            'activeBorrowingsCount',
            'pendingBorrowingsCount',
            'recentBorrowings',
            'lowStockItems',
        ));
    }
}
