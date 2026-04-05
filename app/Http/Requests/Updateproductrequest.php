<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name'        => ['sometimes', 'string', 'min:3', 'max:255', "unique:products,name,{$productId}"],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'price'       => ['sometimes', 'numeric', 'min:0', 'max:999999999'],
            'stock'       => ['sometimes', 'integer', 'min:0', 'max:99999'],
            'category'    => ['sometimes', 'string', 'in:electronics,fashion,food,books,sports,furniture'],
            'is_active'   => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.min'      => 'Nama produk minimal 3 karakter.',
            'name.unique'   => 'Nama produk sudah digunakan.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min'     => 'Harga tidak boleh negatif.',
            'stock.integer' => 'Stok harus berupa bilangan bulat.',
            'stock.min'     => 'Stok tidak boleh negatif.',
            'category.in'   => 'Kategori tidak valid. Pilih: electronics, fashion, food, books, sports, furniture.',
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
