<?php

namespace App\Http\Controllers;

use App\Actions\ApproveBorrowingAction;
use App\Actions\ReturnBorrowingAction;
use App\Enums\BorrowingStatus;
use App\Http\Requests\StoreBorrowingRequest;
use App\Models\Borrowing;
use App\Models\Item;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $statusFilter = $request->filled('status')
            ? BorrowingStatus::tryFrom((string) $request->input('status'))
            : null;

        $borrowings = Borrowing::with(['user', 'item.category'])
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id))
            ->when($statusFilter, fn ($q, BorrowingStatus $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statuses = BorrowingStatus::cases();

        return view('borrowings.index', compact(
            'borrowings',
            'isAdmin',
            'statusFilter',
            'statuses',
        ));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Borrowing::class);

        $items = Item::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $selectedItemId = $request->filled('item_id') ? (int) $request->input('item_id') : null;

        return view('borrowings.create', compact('items', 'selectedItemId'));
    }

    public function store(StoreBorrowingRequest $request): RedirectResponse
    {
        Gate::authorize('create', Borrowing::class);

        $validated = $request->validated();

        Borrowing::create([
            'user_id' => $request->user()->id,
            'item_id' => $validated['item_id'],
            'quantity' => $validated['quantity'],
            'borrow_date' => $validated['borrow_date'],
            'return_date' => $validated['return_date'],
            'purpose' => $validated['purpose'],
            'status' => BorrowingStatus::Pending,
        ]);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan Admin Lab.');
    }

    public function show(Borrowing $borrowing): View
    {
        Gate::authorize('view', $borrowing);

        $borrowing->load(['user', 'item.category']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        Gate::authorize('delete', $borrowing);

        $itemName = $borrowing->item->name;
        $borrowing->delete();

        return redirect()
            ->route('borrowings.index')
            ->with('success', "Pengajuan peminjaman \"{$itemName}\" berhasil dibatalkan.");
    }

    public function approve(
        Request $request,
        Borrowing $borrowing,
        ApproveBorrowingAction $approveAction
    ): RedirectResponse {
        Gate::authorize('approve', $borrowing);

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $approved = $approveAction->execute($borrowing, $validated['admin_note'] ?? null);

            return back()->with(
                'success',
                "Peminjaman \"{$approved->item->name}\" oleh {$approved->user->name} disetujui. Stok otomatis berkurang {$approved->quantity} unit."
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, Borrowing $borrowing): RedirectResponse
    {
        Gate::authorize('reject', $borrowing);

        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'admin_note.required' => 'Mohon tuliskan alasan penolakan agar peminjam mengetahui informasinya.',
            'admin_note.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $borrowing->update([
            'status' => BorrowingStatus::Rejected,
            'admin_note' => trim($validated['admin_note']),
        ]);

        return back()->with(
            'warning',
            "Pengajuan peminjaman \"{$borrowing->item->name}\" oleh {$borrowing->user->name} telah ditolak."
        );
    }

    public function markReturned(
        Request $request,
        Borrowing $borrowing,
        ReturnBorrowingAction $returnAction
    ): RedirectResponse {
        Gate::authorize('markReturned', $borrowing);

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $returned = $returnAction->execute($borrowing, $validated['admin_note'] ?? null);

            return back()->with(
                'success',
                "Pengembalian \"{$returned->item->name}\" dicatat. Stok otomatis bertambah {$returned->quantity} unit."
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
