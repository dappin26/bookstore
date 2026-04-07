<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Buku;
use App\Models\Pengguna;

class PesananController extends Controller
{
    // Menampilkan daftar pesanan
    public function index(Request $request)
    {
        $query = Pesanan::with(['pengguna']);

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status_pesanan', $request->status);
        }

        $pesanan = $query->orderBy('id_pesanan', 'desc')->paginate(15);

        return view('admin.pesanan.index', compact('pesanan'));
    }

    // Menampilkan form tambah pesanan
    public function create()
    {
        $buku = Buku::where('stok', '>', 0)->get();
        $pengguna = Pengguna::where('role', 'pelanggan')->get();
        return view('admin.pesanan.create', compact('buku', 'pengguna'));
    }

    // Menyimpan pesanan baru
    public function store(Request $request)
    {
        $request->validate([
            'id_pengguna' => 'required|exists:pengguna,id_pengguna',
            'id_buku' => 'required|exists:buku,id_buku',
            'qty' => 'required|integer|min:1',
            'alamat_pengiriman' => 'required',
            'keterangan' => 'nullable'
        ]);

        $buku = Buku::findOrFail($request->id_buku);
        $total_harga = $buku->harga * $request->qty;

        Pesanan::create([
            'id_pengguna' => $request->id_pengguna,
            'id_buku' => $request->id_buku,
            'qty' => $request->qty,
            'total_harga' => $total_harga,
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'status' => 'pending',
            'status_pembayaran' => 'pending',
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan!');
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $pesanan = Pesanan::with(['pengguna', 'buku'])->findOrFail($id);
        return view('admin.pesanan.show', compact('pesanan'));
    }

    // Menampilkan form edit pesanan
    public function edit($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $buku = Buku::all();
        $pengguna = Pengguna::where('role', 'pelanggan')->get();
        return view('admin.pesanan.edit', compact('pesanan', 'buku', 'pengguna'));
    }

    // Mengupdate pesanan
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,dikirim,selesai,dibatalkan',
            'status_pembayaran' => 'nullable|in:pending,dibayar,gagal',
            'status_pengiriman' => 'nullable|in:diproses,dikirim,selesai',
            'keterangan' => 'nullable'
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update($request->all());

        // Jika status selesai, kurangi stok buku
        if ($request->status == 'selesai' && $pesanan->status != 'selesai') {
            $buku = Buku::find($pesanan->id_buku);
            if ($buku && $buku->stok >= $pesanan->qty) {
                $buku->decrement('stok', $pesanan->qty);
            }
        }

        // Jika status diproses, update status pengiriman
        if ($request->status == 'diproses' && !$pesanan->status_pengiriman) {
            $pesanan->update(['status_pengiriman' => 'diproses']);
        }

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil diupdate!');
    }

    // Menghapus pesanan
    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus!');
    }

    // Method tambahan untuk proses pesanan
    public function prosesPesanan($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'status_pesanan' => 'diproses'
        ]);

        return redirect()->back()->with('success', 'Pesanan sedang diproses!');
    }

    public function tolakPesanan(Request $request, $id)
    {
        $request->validate([
            'alasan_tolak' => 'required|string|max:500'
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'status_pesanan' => 'ditolak',
            'alasan_penolakan' => $request->alasan_tolak
        ]);

        return redirect()->back()->with('success', 'Pesanan berhasil ditolak!');
    }

    public function kirimPesanan($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'status_pesanan' => 'dikirim',
        ]);

        return redirect()->back()->with('success', 'Pesanan telah dikirim!');
    }

    public function selesaikanPesanan($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $pesanan->update([
            'status_pesanan' => 'selesai',
        ]);

        return redirect()->back()->with('success', 'Pesanan selesai!');
    }

    public function batalkanPesanan(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string'
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'status_pesanan' => 'dibatalkan',
            'alasan_penolakan' => $request->alasan_penolakan
        ]);

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan!');
    }
}
