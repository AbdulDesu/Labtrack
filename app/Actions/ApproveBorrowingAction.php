<?php

namespace App\Actions;

use App\Enums\BorrowingStatus;
use App\Models\Borrowing;
use App\Models\Item;
use DomainException;
use Illuminate\Support\Facades\DB;

class ApproveBorrowingAction
{
    /**
     * Menyetujui pengajuan peminjaman dan memotong stok aset secara atomik.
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

            if (! $lockedBorrowing->isPending()) {
                throw new DomainException('Hanya pengajuan berstatus Menunggu yang dapat disetujui.');
            }

            /** @var Item $lockedItem */
            $lockedItem = Item::query()
                ->whereKey($lockedBorrowing->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedItem->stock < $lockedBorrowing->quantity) {
                throw new DomainException(
                    "Stok \"{$lockedItem->name}\" tidak mencukupi (tersedia: {$lockedItem->stock} unit, diminta: {$lockedBorrowing->quantity} unit)."
                );
            }

            $lockedItem->decrement('stock', $lockedBorrowing->quantity);

            $cleanNote = $adminNote !== null && trim($adminNote) !== '' ? trim($adminNote) : null;

            $lockedBorrowing->update([
                'status' => BorrowingStatus::Approved,
                'admin_note' => $cleanNote ?? $lockedBorrowing->admin_note,
            ]);

            return $lockedBorrowing->fresh(['user', 'item']);
        });
    }
}
