<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Throwable;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('supplier.index', [
            'title' => 'Pemasok',
            'suppliers' => Supplier::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('supplier.create', [
            'title' => 'Tambah Pemasok',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama pemasok wajib diisi.',
            'name.string' => 'Nama pemasok harus berupa teks.',
            'name.max' => 'Nama pemasok maksimal 255 karakter.',
            'contact_person.string' => 'Nama kontak person harus berupa teks.',
            'contact_person.max' => 'Nama kontak person maksimal 255 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 50 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'address.string' => 'Alamat harus berupa teks.',
        ]);

        try {
            Supplier::create($validated);

            return redirect()->route('supplier.index')->with('success', 'Pemasok berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan pemasok. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        return view('supplier.show', [
            'supplier' => $supplier,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', [
            'title' => 'Ubah Pemasok',
            'supplier' => $supplier,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama pemasok wajib diisi.',
            'name.string' => 'Nama pemasok harus berupa teks.',
            'name.max' => 'Nama pemasok maksimal 255 karakter.',
            'contact_person.string' => 'Nama kontak person harus berupa teks.',
            'contact_person.max' => 'Nama kontak person maksimal 255 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 50 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'address.string' => 'Alamat harus berupa teks.',
        ]);

        try {
            $supplier->update($validated);

            return redirect()->route('supplier.index')->with('success', 'Pemasok berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui pemasok. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        if (class_exists(Purchase::class) && $supplier->purchases()->exists()) {
            return back()->with('error', 'Pemasok tidak dapat dihapus karena masih digunakan oleh data pembelian.');
        }

        try {
            $supplier->delete();

            return redirect()->route('supplier.index')->with('success', 'Pemasok berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus pemasok. Silakan coba lagi.');
        }
    }
}
