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

        $query = $toko->qr();

        $qr = $query->latest()->first();

        return view('seller.qr.index', compact('toko', 'qr'))->with('success', 'Data toko berhasil diperbarui.');    }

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

        $data = $request->validate([
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['toko_id'] = $toko->id;

        if ($request->hasFile('gambar')) {
            $cloudinaryUrl = $_ENV['CLOUDINARY_URL'] ?? $_SERVER['CLOUDINARY_URL'] ?? env('CLOUDINARY_URL');
            $cloudinary = new Cloudinary($cloudinaryUrl);

            $upload = $cloudinary->uploadApi()->upload(
                $request->file('gambar')->getRealPath(),
                [
                    'folder' => 'fooder/qr',
                ]
            );

            $data['gambar'] = $upload['secure_url'];
        }

        $toko->qr()->create($data);

        return redirect()->back()->with('success', 'QRIS toko berhasil diperbarui.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
