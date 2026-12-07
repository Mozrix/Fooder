<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\HistoriStok;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BuktiQrController extends Controller
{
    /**
     * Menampilkan daftar bukti pembayaran QRIS untuk dicek oleh seller.
     */
    public function index(Request $request)
    {
        $toko = $request->user()->toko;
        abort_if(!$toko, 403, 'Anda tidak memiliki toko.');

        $status = $request->get('status', 'pending');

        $query = Pesanan::where('toko_id', $toko->id)
            ->whereHas('pembayaran', function ($q) use ($status) {
                $q->where('metode_pembayaran', 'qris');
                if (in_array($status, ['pending', 'paid', 'failed'], true)) {
                    $q->where('status', $status);
                }
            })
            ->with(['user', 'detailPesanan.produk', 'antrian', 'pembayaran']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$search}%"));
            });
        }

        $bukti = $query->latest()->paginate(10)->withQueryString();

        $base = Pesanan::where('toko_id', $toko->id)
            ->whereHas('pembayaran', fn ($q) => $q->where('metode_pembayaran', 'qris'));

        $countPending = (clone $base)->whereHas('pembayaran', fn ($q) => $q->where('status', 'pending'))->count();
        $countPaid    = (clone $base)->whereHas('pembayaran', fn ($q) => $q->where('status', 'paid'))->count();
        $countFailed  = (clone $base)->whereHas('pembayaran', fn ($q) => $q->where('status', 'failed'))->count();

        return view('seller.transaksi.bukti-pembayaran', compact(
            'toko',
            'status',
            'bukti',
            'countPending',
            'countPaid',
            'countFailed'
        ));
    }

    /**
     * Menampilkan detail satu bukti pembayaran pesanan.
     */
    public function show(Request $request, string $id)
    {
        $toko = $request->user()->toko;
        abort_if(!$toko, 403, 'Anda tidak memiliki toko.');

        $pesanan = Pesanan::where('toko_id', $toko->id)
            ->whereHas('pembayaran', fn ($q) => $q->where('metode_pembayaran', 'qris'))
            ->with(['user', 'detailPesanan.produk', 'antrian', 'pembayaran'])
            ->findOrFail($id);

        return view('seller.transaksi.bukti-pembayaran', compact('toko', 'pesanan'));
    }

    /**
     * Seller mengonfirmasi bukti pembayaran -> status pembayaran menjadi 'paid'.
     */
    public function konfirmasi(Request $request, string $id)
    {
        $toko = $request->user()->toko;
        abort_if(!$toko, 403, 'Anda tidak memiliki toko.');

        $pesanan = Pesanan::where('toko_id', $toko->id)
            ->whereHas('pembayaran', fn ($q) => $q->where('metode_pembayaran', 'qris'))
            ->with('pembayaran')
            ->findOrFail($id);

        if (!$pesanan->pembayaran || $pesanan->pembayaran->status !== 'pending') {
            return redirect()->back()->with('error', 'Pembayaran sudah diproses sebelumnya.');
        }

        $pesanan->pembayaran->update(['status' => 'paid']);

        return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    /**
     * Seller menolak bukti pembayaran -> status pembayaran menjadi 'failed', pesanan 'dibatalkan', dan stok dikembalikan jika sudah terpotong.
     */
    public function tolak(Request $request, string $id)
    {
        $toko = $request->user()->toko;
        abort_if(!$toko, 403, 'Anda tidak memiliki toko.');

        $pesanan = Pesanan::where('toko_id', $toko->id)
            ->whereHas('pembayaran', fn ($q) => $q->where('metode_pembayaran', 'qris'))
            ->with(['pembayaran', 'detailPesanan'])
            ->findOrFail($id);

        if (!$pesanan->pembayaran || $pesanan->pembayaran->status !== 'pending') {
            return redirect()->back()->with('error', 'Pembayaran sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($pesanan, $request) {
            $pesanan->pembayaran->update(['status' => 'failed']);
            $pesanan->update(['status' => 'dibatalkan']);

            // Kembalikan stok jika sebelumnya sudah dikurangi saat customer upload bukti
            if (!empty($pesanan->bukti_pembayaran)) {
                foreach ($pesanan->detailPesanan as $detail) {
                    $produk = Produk::lockForUpdate()->find($detail->produk_id);
                    if ($produk) {
                        $stokSebelum = (int) $produk->stok;
                        $stokSetelah = $stokSebelum + (int) $detail->jumlah;

                        $produk->update([
                            'stok'     => $stokSetelah,
                            'in_stock' => $stokSetelah > 0,
                        ]);

                        HistoriStok::create([
                            'produk_id'        => $produk->id,
                            'user_id'          => $request->user()->id,
                            'tipe'             => 'otomatis',
                            'jumlah_sebelum'   => $stokSebelum,
                            'jumlah_perubahan' => (int) $detail->jumlah,
                            'jumlah_setelah'   => $stokSetelah,
                            'keterangan'       => 'Penolakan bukti QRIS #' . $pesanan->kode_pesanan,
                        ]);
                    }
                }
            }
        });

        return redirect()->back()->with('success', 'Bukti pembayaran ditolak dan pesanan dibatalkan.');
    }

    /**
     * Alias untuk tolak() agar kompatibel dengan pemanggilan lama.
     */
    public function batal(Request $request, string $id)
    {
        return $this->tolak($request, $id);
    }
}
