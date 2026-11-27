<?php

namespace App\Actions;

use App\Enums\BorrowingStatus;
use App\Models\Borrowing;
use App\Models\Item;
use DomainException;
use Illuminate\Support\Facades\DB;

class ReturnBorrowingAction
{
    /**
     * Menandai barang telah dikembalikan dan menambah stok aset kembali.
     *
     * @throws DomainException
     */
    public function execute(Borrowing $borrowing, ?string $adminNote = null): Borrowing
    {
        return DB::transaction(function () use ($borrowing, $adminNote): Borrowing {
            /** @var Borrowing $lockedBorrowing */
            $lockedBorrowing = Borrowing::query()
                ->whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedBorrowing->isApproved()) {
                throw new DomainException('Hanya transaksi berstatus Dipinjam yang dapat ditandai sudah dikembalikan.');
            }

            /** @var Item $lockedItem */
            $lockedItem = Item::query()
                ->whereKey($lockedBorrowing->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedItem->increment('stock', $lockedBorrowing->quantity);

            $cleanNote = $adminNote !== null && trim($adminNote) !== '' ? trim($adminNote) : null;

            $lockedBorrowing->update([
                'status' => BorrowingStatus::Returned,
                'returned_at' => now(),
                'admin_note' => $cleanNote ?? $lockedBorrowing->admin_note,
            ]);

            return $lockedBorrowing->fresh(['user', 'item']);
        });
    }
}
