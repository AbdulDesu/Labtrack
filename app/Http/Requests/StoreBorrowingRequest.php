<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isUser() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'borrow_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'purpose' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'item_id.required' => 'Silakan pilih aset yang ingin dipinjam.',
            'item_id.exists' => 'Aset yang dipilih tidak ditemukan.',
            'quantity.required' => 'Jumlah unit wajib diisi.',
            'quantity.integer' => 'Jumlah unit harus berupa angka bulat.',
            'quantity.min' => 'Jumlah unit minimal 1.',
            'borrow_date.required' => 'Tanggal pinjam wajib diisi.',
            'borrow_date.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'return_date.required' => 'Tanggal rencana kembali wajib diisi.',
            'return_date.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.',
            'purpose.required' => 'Keperluan peminjaman wajib dijelaskan.',
            'purpose.min' => 'Jelaskan keperluan minimal 10 karakter agar mudah ditinjau Admin.',
        ];
    }

    /**
     * Validasi tambahan memastikan stok tersedia & jumlah tidak melebihi stok.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['item_id', 'quantity'])) {
                    return;
                }

                $item = Item::find($this->integer('item_id'));

                if (! $item) {
                    return;
                }

                if ($item->stock <= 0) {
                    $validator->errors()->add(
                        'item_id',
                        "Stok \"{$item->name}\" saat ini sedang habis dan tidak dapat dipinjam."
                    );

                    return;
                }

                $requestedQty = $this->integer('quantity');

                if ($requestedQty > $item->stock) {
                    $validator->errors()->add(
                        'quantity',
                        "Jumlah yang diminta ({$requestedQty} unit) melebihi stok tersedia ({$item->stock} unit)."
                    );
                }
            },
        ];
    }
}
