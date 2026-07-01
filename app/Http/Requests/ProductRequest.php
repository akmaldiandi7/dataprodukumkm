<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route('product') ? $this->route('product')->id : null;
        
        return [
            'id_produk' => ['required', 'unique:products,id_produk,' . $productId],
            'nama_produk' => ['required', 'min:3'],
            'kategori' => ['required'],
            'harga' => ['required', 'numeric'],
            'deskripsi' => ['required'],
            'gambar' => ['nullable', 'image', 'max:2048', 'mimes:jpg,jpeg,png']
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_produk.required' => 'ID Produk harus diisi',
            'id_produk.unique' => 'ID Produk sudah terdaftar',
            'nama_produk.required' => 'Nama Produk harus diisi',
            'nama_produk.min' => 'Nama Produk minimal 3 karakter',
            'kategori.required' => 'Kategori harus dipilih',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'deskripsi.required' => 'Deskripsi harus diisi',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.max' => 'Ukuran gambar maksimal 2MB',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, atau png'
        ];
    }
}
