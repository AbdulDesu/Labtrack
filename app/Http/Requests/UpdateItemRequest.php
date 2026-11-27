<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Item $item */
        $item = $this->route('item');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('items', 'code')->ignore($item->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'location' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori aset wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'code.required' => 'Kode aset wajib diisi.',
            'code.unique' => 'Kode aset ini sudah digunakan oleh barang lain.',
            'code.max' => 'Kode aset maksimal 50 karakter.',
            'name.required' => 'Nama aset wajib diisi.',
            'name.max' => 'Nama aset maksimal 150 karakter.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.integer' => 'Jumlah stok harus berupa angka bulat.',
            'stock.min' => 'Jumlah stok tidak boleh kurang dari 0.',
        ];
    }
}
