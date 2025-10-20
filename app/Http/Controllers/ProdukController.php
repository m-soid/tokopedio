<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('seller.produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());    

        $ValidatedData = request()->validate([
            'nama' => 'required|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,giv,svg',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request -> file('gambar')->store('post-images', 'public');
            $ValidatedData['gambar'] = $path;
        }

        Produk::create($ValidatedData);
        return redirect('seller');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);
        return view('seller.produk.edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        $ValidatedData = request()->validate([
            'nama' => 'required|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,giv,svg',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request -> file('gambar')->store('post-images', 'public');
            $ValidatedData['gambar'] = $path;
        }

        $produk->update($ValidatedData);
        return redirect('seller');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();
        return redirect('seller');
    }
}
