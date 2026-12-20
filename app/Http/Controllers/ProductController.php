<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar product.
     */
    public function index()
    {
        return view('products.index');
    }

    /**
     * Mengambil data product untuk Tabulator.
     */
    public function apiData()
    {
        $products = Product::latest()->get();

        return response()->json($products);
    }

    /**
     * Redirect ke halaman utama produk (form tambah menggunakan modal).
     */
    public function create()
    {
        return redirect()->route('products.index');
    }

    /**
     * Menampilkan detail product (JSON untuk API, atau redirect ke form edit).
     */
    public function show(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json($product);
        }

        return redirect()->route('products.edit', $product->id);
    }

    /**
     * Menambahkan product baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
                'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
                'description' => ['required', 'string'],
                'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            $this->validationMessages()
        );

        $imagePath = $request->file('image')->store('products', 'public');
        $validated['image'] = $imagePath;

        try {
            Product::create($validated);
        } catch (Throwable $e) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit product.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    /**
     * Memperbarui data product.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
                'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
                'description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            $this->validationMessages()
        );

        $data = [
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
        ];

        $oldImage = $product->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('products', 'public');
            $data['image'] = $newImage;
        }

        try {
            $product->update($data);
        } catch (Throwable $e) {
            if ($newImage && Storage::disk('public')->exists($newImage)) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($newImage && $oldImage && Storage::disk('public')->exists($oldImage)) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product berhasil diperbarui!');
    }

    /**
     * Menghapus product beserta fotonya.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $imagePath = $product->image;

        $product->delete();

        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product berhasil dihapus!');
    }

    /**
     * Pesan validasi Bahasa Indonesia.
     */
    private function validationMessages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.numeric' => 'Harga produk harus berupa angka.',
            'price.min' => 'Harga produk tidak boleh negatif.',
            'price.max' => 'Harga produk maksimal 99.999.999,99.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok produk harus berupa bilangan bulat.',
            'stock.min' => 'Stok produk tidak boleh negatif.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'image.required' => 'Foto produk wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
