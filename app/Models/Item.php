<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    public const LOW_STOCK_THRESHOLD = 3;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'code',
        'name',
        'description',
        'stock',
        'location',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Filter pencarian nama/kode barang & kategori.
     */
    public function scopeFilter(Builder $query, ?string $search = null, ?int $categoryId = null): Builder
    {
        return $query
            ->when($search, function (Builder $q, string $search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('name', 'ilike', "%{$search}%")
                        ->orWhere('code', 'ilike', "%{$search}%");
                });
            })
            ->when($categoryId, function (Builder $q, int $categoryId) {
                $q->where('category_id', $categoryId);
            });
    }

    public function stockStatusLabel(): string
    {
        if ($this->stock <= 0) {
            return 'Habis';
        }

        if ($this->stock <= self::LOW_STOCK_THRESHOLD) {
            return 'Menipis';
        }

        return 'Tersedia';
    }

    public function stockBadgeClass(): string
    {
        if ($this->stock <= 0) {
            return 'text-bg-danger';
        }

        if ($this->stock <= self::LOW_STOCK_THRESHOLD) {
            return 'text-bg-warning';
        }

        return 'text-bg-success';
    }
}
