<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    // Katalog Buku
    public function katalog(Request $request)
    {
        $search = $request->get('search');
        $kategori_id = $request->get('kategori');

        $query = Buku::with('kategori')->where('stok', '>', 0);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('penerbit', 'like', "%{$search}%");
            });
        }

        if ($kategori_id) {
            $query->whereHas('kategori', function ($q) use ($kategori_id) {
                $q->where('kategori.id_kategori', $kategori_id);
            });
        }

        $buku = $query->paginate(12);
        $kategori = DB::table('kategori')->get();

        return view('pelanggan.katalog', compact('buku', 'kategori', 'search', 'kategori_id'));
    }

    // Detail Buku
    public function detailBuku($id)
    {
        $buku = Buku::findOrFail($id);
        $buku_terkait = Buku::where('id_kategori', $buku->id_kategori)
            ->where('id_buku', '!=', $id)
            ->where('stok', '>', 0)
            ->take(4)
            ->get();

        return view('pelanggan.detail-buku', compact('buku', 'buku_terkait'));
    }

    // Keranjang
    public function keranjang()
    {
        // Untuk sementara menggunakan session untuk keranjang
        $keranjang = session()->get('keranjang', []);
        $total = 0;

        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('pelanggan.keranjang', compact('keranjang', 'total'));
    }

    // Tambah ke Keranjang
    public function tambahKeranjang(Request $request)
    {
        $buku = Buku::findOrFail($request->id_buku);
        $qty = $request->qty ?? 1;

        if ($buku->stok < $qty) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi');
        }

        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$buku->id_buku])) {
            $keranjang[$buku->id_buku]['qty'] += $qty;
        } else {
            $keranjang[$buku->id_buku] = [
                'id_buku' => $buku->id_buku,
                'judul' => $buku->judul,
                'penulis' => $buku->penulis,
                'harga' => $buku->harga,
                'cover' => $buku->cover,
                'qty' => $qty
            ];
        }

        session()->put('keranjang', $keranjang);

        return redirect()->back()->with('success', 'Buku berhasil ditambahkan ke keranjang');
    }

    // Update Keranjang
    public function updateKeranjang(Request $request)
    {
        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$request->id_buku])) {
            if ($request->qty > 0) {
                $keranjang[$request->id_buku]['qty'] = $request->qty;
            } else {
                unset($keranjang[$request->id_buku]);
            }
        }

        session()->put('keranjang', $keranjang);

        return redirect()->back()->with('success', 'Keranjang berhasil diupdate');
    }

    // Hapus dari Keranjang
    public function hapusKeranjang($id)
    {
        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$id])) {
            unset($keranjang[$id]);
        }

        session()->put('keranjang', $keranjang);

        return redirect()->back()->with('success', 'Buku berhasil dihapus dari keranjang');
    }

    // Persiapkan Checkout (Tampung Item yang dipilih)
    public function prepareCheckout(Request $request)
    {
        $keranjang = session()->get('keranjang', []);
        $selectedItems = $request->input('selected_items', []);

        if (empty($selectedItems)) {
            return redirect()->route('pelanggan.keranjang')->with('error', 'Pilih minimal satu buku untuk dicheckout');
        }

        $checkoutItems = [];
        foreach ($selectedItems as $id_buku) {
            if (isset($keranjang[$id_buku])) {
                $checkoutItems[$id_buku] = $keranjang[$id_buku];
            }
        }

        session()->put('checkout_items', $checkoutItems);

        return redirect()->route('pelanggan.checkout');
    }

    // Checkout
    public function checkout()
    {
        $checkoutItems = session()->get('checkout_items', []);

        if (empty($checkoutItems)) {
            return redirect()->route('pelanggan.keranjang')->with('error', 'Anda belum memilih buku untuk di checkout.');
        }

        $total = 0;
        foreach ($checkoutItems as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $keranjang = $checkoutItems; // Untuk kompatibilitas view form checkout lama

        return view('pelanggan.checkout', compact('keranjang', 'total'));
    }

    // Proses Checkout
    public function prosesCheckout(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'alamat_lengkap' => 'required|string',
            'kelurahan' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'kode_pos' => 'required|digits:5',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $keranjang = session()->get('checkout_items', []);

        if (empty($keranjang)) {
            return redirect()->route('pelanggan.keranjang')->with('error', 'Sesi checkout berakhir. Silahkan pilih buku kembali.');
        }

        // Upload bukti pembayaran
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/pembayaran'), $filename);
        }

        // Hitung total dan siapkan detail buku
        $total = 0;
        $detailBuku = [];
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['qty'];

            // Simpan detail buku untuk ditampilkan nanti
            $detailBuku[] = [
                'id_buku' => $item['id_buku'],
                'judul' => $item['judul'],
                'penulis' => $item['penulis'] ?? 'Tidak diketahui',
                'penerbit' => $item['penerbit'] ?? '-',
                'cover' => $item['cover'] ?? null,
                'harga' => $item['harga'],
                'jumlah' => $item['qty']
            ];
        }

        // Gabungkan alamat lengkap
        $alamat_lengkap = $request->alamat_lengkap . ', ' .
            $request->kelurahan . ', Kec. ' .
            $request->kecamatan . ', ' .
            $request->kota . ', ' .
            $request->provinsi . ' ' .
            $request->kode_pos;

        // Buat pesanan
        $pesanan = Pesanan::create([
            'id_pengguna' => Auth::guard('pengguna')->id(),
            'total_harga' => $total,
            'status_pesanan' => 'menunggu',
            'bukti_pembayaran' => $filename ?? null,
            'alamat_pengiriman' => $alamat_lengkap,
            'nama_penerima' => $request->nama_penerima,
            'telepon_penerima' => $request->telepon,
            'catatan' => $request->catatan,
            'detail_buku' => json_encode($detailBuku), // Simpan detail buku sebagai JSON
        ]);

        // Kurangi stok buku
        foreach ($keranjang as $item) {
            $buku = Buku::find($item['id_buku']);
            if ($buku) {
                $buku->stok -= $item['qty'];
                $buku->save();
            }
        }

        // Hapus item yang dicheckout dari keranjang utama
        $keranjangUtama = session()->get('keranjang', []);
        foreach ($keranjang as $item) {
            unset($keranjangUtama[$item['id_buku']]);
        }
        session()->put('keranjang', $keranjangUtama);
        session()->forget('checkout_items');

        return redirect()->route('pelanggan.pesanan')->with('success', 'Pesanan berhasil dibuat. Menunggu konfirmasi admin.');
    }

    // Pesanan Saya
    public function pesanan(Request $request)
    {
        $query = Pesanan::where('id_pengguna', Auth::guard('pengguna')->id());

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_pesanan', 'like', "%{$search}%")
                    ->orWhere('detail_buku', 'like', "%{$search}%")
                    ->orWhere('status_pesanan', 'like', "%{$search}%");
            });
        }

        $pesanan = $query->orderBy('dibuat_pada', 'desc')->get();

        return view('pelanggan.pesanan', compact('pesanan'));
    }

    // Detail Pesanan
    public function detailPesanan($id)
    {
        $pesanan = Pesanan::with('buku') // Eager load relasi buku untuk pesanan lama
            ->where('id_pengguna', Auth::guard('pengguna')->id())
            ->where('id_pesanan', $id)
            ->firstOrFail();

        return view('pelanggan.detail-pesanan', compact('pesanan'));
    }

    // Batalkan Pesanan
    public function batalkanPesanan($id)
    {
        $pesanan = Pesanan::where('id_pengguna', Auth::guard('pengguna')->id())
            ->where('id_pesanan', $id)
            ->firstOrFail();

        if ($pesanan->status_pesanan != 'menunggu') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan');
        }

        $pesanan->status_pesanan = 'dibatalkan_pelanggan';
        $pesanan->save();

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan');
    }

    // Selesaikan Pesanan (Pelanggan konfirmasi barang sudah diterima)
    public function selesaikanPesanan($id)
    {
        $pesanan = Pesanan::where('id_pengguna', Auth::guard('pengguna')->id())
            ->where('id_pesanan', $id)
            ->firstOrFail();

        if ($pesanan->status_pesanan != 'diterima') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat diselesaikan');
        }

        $pesanan->status_pesanan = 'selesai';
        $pesanan->save();

        return redirect()->back()->with('success', 'Terima kasih! Pesanan telah diselesaikan');
    }

    // Profil
    public function profil()
    {
        $user = Auth::guard('pengguna')->user();
        return view('pelanggan.profil', compact('user'));
    }

    // Update Profil
    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $userId = Auth::guard('pengguna')->id();
        $user = Pengguna::find($userId);

        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->telepon = $request->telepon;
        $user->alamat = $request->alamat;
        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diupdate');
    }

    // Update Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);

        $userId = Auth::guard('pengguna')->id();
        $user = Pengguna::find($userId);

        if (!password_verify($request->password_lama, $user->password)) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai');
        }

        $user->password = bcrypt($request->password_baru);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diupdate');
    }

    // Bantuan
    public function bantuan()
    {
        return view('pelanggan.bantuan');
    }
}
