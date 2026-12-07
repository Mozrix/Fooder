<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\qr;
use Cloudinary\Cloudinary;

class QrController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $toko = $request->user()->toko;
        abort_if(!$toko, 403, 'Anda tidak memiliki toko.');

        $qr = $toko->qr;

        return view('seller.qr.index', compact('toko', 'qr'));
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
    public function update(Request $request)
    {
        $toko = $request->user()->toko;
        abort_if(!$toko, 403, 'Anda tidak memiliki toko.');

        $request->validate([
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'gambar.required' => 'Silakan pilih file gambar QRIS terlebih dahulu.',
        ]);

        $cloudinaryUrl = $_ENV['CLOUDINARY_URL'] ?? $_SERVER['CLOUDINARY_URL'] ?? env('CLOUDINARY_URL');
        $cloudinary = new Cloudinary($cloudinaryUrl);

        $upload = $cloudinary->uploadApi()->upload(
            $request->file('gambar')->getRealPath(),
            [
                'folder' => 'fooder/qr',
            ]
        );

        qr::create([
            'toko_id' => $toko->id,
            'gambar'  => $upload['secure_url'],
        ]);

        return redirect()->route('seller.qr')->with('success', 'QRIS toko berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
