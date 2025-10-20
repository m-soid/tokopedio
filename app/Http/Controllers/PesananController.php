<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Models\Produk;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $order = Order::with('produk')->get();
        return view('seller.pesanan', compact('order'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Ambil order tertentu + relasi produk
        $order = Order::with('produk')->findOrFail($id);
        
        return view('seller.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $ValidatedData = request()->validate([
            'status' => 'required|in:Pending,Diproses,Dikirim,Selesai,Dibatalkan',
        ]);

        $order->update($ValidatedData);
        return redirect('/pesanan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
