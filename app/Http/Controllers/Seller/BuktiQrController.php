<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class BuktiQrController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $toko = $request->user()->toko;
        abort_if(!$toko, 403, 'Anda tidak memiliki toko.');

        $status = $request->get('status', 'pending');
        $q = Pesanan::where('toko_id', $toko->id)
            ->whereHas('pembayaran', function ($query) use ($status) {
            $query->where('metode_pembayaran', 'qris')
                  ->where('status', $status);
        })->with(['user', 'detailPesanan.produk', 'antrian', 'pembayaran']);

        $bukti = $q->get()->latest()->paginate(10)->withQueryString();;

        return view('seller.transaksi.bukti-pembayaran', compact('q', 'toko', 'status', 'bukti'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }


    public function konfirmasi(Request $request, $id)
    {
        $toko = $request->user()->toko;
        abort_if(!$toko, 403, 'Anda tidak memiliki toko.');

        $pesanan = Pesanan::where('toko_id', $toko->id)
            ->whereHas('pembayaran', function ($query) {
                $query->where('metode_pembayaran', 'qris');
            })
            ->findOrFail($id);

        if ($pesanan->pembayaran->status === 'pending') {
            $pesanan->pembayaran->update(['status' => 'sukses']);
            return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
        } else {
            return redirect()->back()->with('error', 'Pembayaran sudah dikonfirmasi sebelumnya.');
        }
    }

    public function batal(Request $request, $id)
    {
        $toko = $request->user()->toko;
        abort_if(!$toko, 403, 'Anda tidak memiliki toko.');

        $pesanan = Pesanan::where('toko_id', $toko->id)
            ->whereHas('pembayaran', function ($query) {
                $query->where('metode_pembayaran', 'qris');
            })
            ->findOrFail($id);

        if ($pesanan->pembayaran->status === 'pending') {
            $pesanan->pembayaran->update(['status' => 'dibatalkan']);
            return redirect()->back()->with('success', 'Pembayaran berhasil dibatalkan.');
        } else {
            return redirect()->back()->with('error', 'Pembayaran sudah dikonfirmasi sebelumnya.');
        }
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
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
