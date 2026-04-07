<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // Menampilkan daftar buku
    public function index()
    {
        $buku = Buku::with('kategori')->orderBy('id_buku', 'desc')->paginate(10);
        return view('admin.buku.index', compact('buku'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.buku.create', compact('kategori'));
    }

    // Menyimpan buku baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:200',
            'penulis' => 'required|max:250',
            'penerbit' => 'required|max:250',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kategori_ids' => 'required|array|min:1',
            'kategori_ids.*' => 'exists:kategori,id_kategori',
            'deskripsi' => 'required',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except(['cover', 'kategori_ids']);
        // Set id_kategori pertama untuk backward compatibility
        $data['id_kategori'] = $request->kategori_ids[0];

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/covers'), $filename);
            $data['cover'] = $filename;
        }

        $buku = Buku::create($data);
        $buku->kategori()->sync($request->kategori_ids);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    // Menampilkan form edit buku
    public function edit($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        $kategori = Kategori::all();
        $selectedKategori = $buku->kategori->pluck('id_kategori')->toArray();
        return view('admin.buku.edit', compact('buku', 'kategori', 'selectedKategori'));
    }

    // Mengupdate buku
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|max:200',
            'penulis' => 'required|max:250',
            'penerbit' => 'required|max:250',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kategori_ids' => 'required|array|min:1',
            'kategori_ids.*' => 'exists:kategori,id_kategori',
            'deskripsi' => 'required',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $buku = Buku::findOrFail($id);
        $data = $request->except(['cover', 'kategori_ids']);
        // Update id_kategori pertama untuk backward compatibility
        $data['id_kategori'] = $request->kategori_ids[0];

        if ($request->hasFile('cover')) {
            // Hapus cover lama jika ada
            if ($buku->cover && file_exists(public_path('uploads/covers/' . $buku->cover))) {
                unlink(public_path('uploads/covers/' . $buku->cover));
            }

            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/covers'), $filename);
            $data['cover'] = $filename;
        }

        $buku->update($data);
        $buku->kategori()->sync($request->kategori_ids);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate!');
    }

    // Menghapus buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Hapus cover jika ada
        if ($buku->cover && file_exists(public_path('uploads/covers/' . $buku->cover))) {
            unlink(public_path('uploads/covers/' . $buku->cover));
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }

    // Menampilkan detail buku
    public function show($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        return view('admin.buku.show', compact('buku'));
    }
}
