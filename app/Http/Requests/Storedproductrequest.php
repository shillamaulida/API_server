<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'min:3', 'max:255', 'unique:products,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price'       => ['required', 'numeric', 'min:0', 'max:999999999'],
            'stock'       => ['required', 'integer', 'min:0', 'max:99999'],
            'category'    => ['required', 'string', 'in:electronics,fashion,food,books,sports,furniture'],
            'is_active'   => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Nama produk wajib diisi.',
            'name.min'          => 'Nama produk minimal 3 karakter.',
            'name.unique'       => 'Nama produk sudah digunakan.',
            'price.required'    => 'Harga produk wajib diisi.',
            'price.numeric'     => 'Harga harus berupa angka.',
            'price.min'         => 'Harga tidak boleh negatif.',
            'price.max'         => 'Harga terlalu besar.',
            'stock.required'    => 'Stok produk wajib diisi.',
            'stock.integer'     => 'Stok harus berupa bilangan bulat.',
            'stock.min'         => 'Stok tidak boleh negatif.',
            'category.required' => 'Kategori produk wajib diisi.',
            'category.in'       => 'Kategori tidak valid. Pilih: electronics, fashion, food, books, sports, furniture.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
