<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Models\Produk;
use DB;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::where('status', 'Aktif')->get();
        return view('dashboard', compact('produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'produks_id' => 'required|exists:produks,id',
            'nama_pemesan' => 'required|string',
            'alamat' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'kurir' => 'required|in:JNE,JNT,POS',
            'metode_pembayaran' => 'required|in:COD,Transfer',
        ]);

        $produk = Produk::where('status','aktif')->findOrFail($data['produks_id']);

        $harga = (int)$produk->harga;
        $jumlah = (int)$data['jumlah'];
        $total_harga = $harga * $jumlah; 

        DB::transaction(function() use($request, $produk, $jumlah, $total_harga){
            order::create([
                'user_id' => auth()->user()->id,
                'produks_id' => $produk->id,
                'nama_pemesan' => $request->nama_pemesan,
                'alamat' => $request->alamat,
                'jumlah' => $request->jumlah,
                'kurir' => $request->kurir,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_harga' => $total_harga,
                'status' => 'Pending'
            ]);

            $produk->update([
                'stok' => $produk->stok - $jumlah
            ]);
        });

        return redirect()->route('dashboard.index')->with('success', 'Order berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produk = Produk::findOrFail($id);
        return view('show', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
