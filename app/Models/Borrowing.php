<?php

namespace App\Models;

use App\Enums\BorrowingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'item_id',
        'quantity',
        'borrow_date',
        'return_date',
        'returned_at',
        'purpose',
        'status',
        'admin_note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'borrow_date' => 'date',
            'return_date' => 'date',
            'returned_at' => 'datetime',
            'status' => BorrowingStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function isPending(): bool
    {
        return $this->status === BorrowingStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->status === BorrowingStatus::Approved;
    }

    public function isRejected(): bool
    {
        return $this->status === BorrowingStatus::Rejected;
    }

    public function isReturned(): bool
    {
        return $this->status === BorrowingStatus::Returned;
    }
}
