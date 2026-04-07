<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategori');

        // Pencarian berdasarkan judul, penulis, dan kategori
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('penulis', 'like', '%' . $search . '%')
                    ->orWhereHas('kategori', function ($q) use ($search) {
                        $q->where('nama_kategori', 'like', '%' . $search . '%');
                    });
            });
        }

        // Filter berdasarkan kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $kategoriId = $request->kategori;
            $query->whereHas('kategori', function ($q) use ($kategoriId) {
                $q->where('kategori.id_kategori', $kategoriId);
            });
        }

        // Gunakan pagination bawaan Laravel
        $books = $query->paginate(8)->withQueryString();

        $books->getCollection()->transform(function ($book) {
            return [
                'id' => $book->id_buku,
                'title' => $book->judul,
                'author' => $book->penulis,
                'price' => $book->harga,
                'cover' => $book->cover ? asset('uploads/covers/' . $book->cover) : 'data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22280%22%20height%3D%22350%22%20viewBox%3D%220%200%20280%20350%22%20fill%3D%22%23ecf0f1%22%3E%3Crect%20width%3D%22100%25%22%20height%3D%22100%25%22%2F%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20fill%3D%22%2395a5a6%22%20font-size%3D%2224%22%20font-family%3D%22sans-serif%22%20font-weight%3D%22bold%22%20text-anchor%3D%22middle%22%20dy%3D%22.3em%22%3ENo%20Cover%3C%2Ftext%3E%3C%2Fsvg%3E',
                'badge' => $book->stok > 0 ? ($book->stok < 10 ? 'Stok Terbatas' : 'Tersedia') : 'Habis',
                'category' => $book->kategori->first()?->nama_kategori ?? 'Umum',
                'description' => $book->deskripsi ?? 'Tidak ada deskripsi',
            ];
        });

        $categories = Kategori::all();

        return view('welcome', compact('books', 'categories'));
    }

    public function show($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        return view('guest.buku_detail', compact('buku'));
    }
}
