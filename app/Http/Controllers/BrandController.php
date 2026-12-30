<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('brand.index', [
            'title' => 'Merek',
            'brands' => Brand::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('brand.create', [
            'title' => 'Tambah Merek',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama merek wajib diisi.',
            'name.string' => 'Nama merek harus berupa teks.',
            'name.max' => 'Nama merek maksimal 255 karakter.',
            'name.unique' => 'Nama merek sudah terdaftar.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'is_active.required' => 'Status wajib dipilih.',
            'is_active.boolean' => 'Status tidak valid.',
        ]);

        $slug = Str::slug($validated['name']);

        if (Brand::where('slug', $slug)->exists()) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'Slug merek sudah digunakan, silakan gunakan nama lain.']);
        }

        $validated['slug'] = $slug;

        try {
            Brand::create($validated);

            return redirect()->route('brand.index')->with('success', 'Merek berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan merek. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        return view('brand.show', [
            'brand' => $brand,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        return view('brand.edit', [
            'title' => 'Ubah Merek',
            'brand' => $brand,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('brands', 'name')->ignore($brand->id)],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama merek wajib diisi.',
            'name.string' => 'Nama merek harus berupa teks.',
            'name.max' => 'Nama merek maksimal 255 karakter.',
            'name.unique' => 'Nama merek sudah terdaftar.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'is_active.required' => 'Status wajib dipilih.',
            'is_active.boolean' => 'Status tidak valid.',
        ]);

        $slug = Str::slug($validated['name']);

        if (Brand::where('slug', $slug)->where('id', '!=', $brand->id)->exists()) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'Slug merek sudah digunakan, silakan gunakan nama lain.']);
        }

        $validated['slug'] = $slug;

        try {
            $brand->update($validated);

            return redirect()->route('brand.index')->with('success', 'Merek berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui merek. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        if (class_exists(Product::class) && $brand->products()->exists()) {
            return back()->with('error', 'Merek tidak dapat dihapus karena masih digunakan oleh data produk.');
        }

        try {
            $brand->delete();

            return redirect()->route('brand.index')->with('success', 'Merek berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus merek. Silakan coba lagi.');
        }
    }
}
