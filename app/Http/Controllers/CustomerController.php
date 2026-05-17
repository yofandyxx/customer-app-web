<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Tampilkan semua pelanggan.
     */
    public function index()
    {
        // ambil data pelanggan terbaru
        $customers = Customer::latest()->paginate(10); 

        return view('customers.index', compact('customers'));
    }

    /**
     * Tampilkan form tambah pelanggan.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Simpan data pelanggan baru.
     */
    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:customers,email',
            'phone'  => 'nullable|string|max:20',
            'address'=> 'nullable|string|max:255',
        ]);

        // simpan ke database
        Customer::create($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail satu pelanggan (opsional).
     */
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * Tampilkan form edit pelanggan.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update data pelanggan.
     */
    public function update(Request $request, Customer $customer)
    {
        // validasi input
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:customers,email,' . $customer->id,
            'phone'  => 'nullable|string|max:20',
            'address'=> 'nullable|string|max:255',
        ]);

        // update data
        $customer->update($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Hapus pelanggan.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil dihapus!');
    }
}
