@extends('admin.layout')

@section('title', 'Kelola Buku')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(30, 60, 114, 0.3);
        margin-bottom: 2rem;
        color: white;
    }

    .page-header h1 {
        color: #2c3e50;
        font-size: 2rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        margin-bottom: 2rem;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: white;
        white-space: nowrap;
    }

    .btn-primary:hover {
        box-shadow: 0 6px 25px rgba(30, 60, 114, 0.4);
        transform: translateY(-2px);
    }

    .btn-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(56, 239, 125, 0.4);
    }

    .btn-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(245, 87, 108, 0.4);
    }

    .btn-danger {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(250, 112, 154, 0.4);
    }

    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }

    .alert {
        padding: 1.2rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border: none;
        box-shadow: 0 4px 10px rgba(21, 87, 36, 0.1);
    }

    .search-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        padding: 1.8rem;
        margin-bottom: 2rem;
    }

    .search-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .search-header h3 {
        margin: 0;
        color: #2c3e50;
        font-size: 1.2rem;
    }

    .search-box {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .search-box input {
        flex: 1;
        padding: 0.9rem 1.2rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .search-box input:focus {
        outline: none;
        border-color: #1e3c72;
        box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 2rem;
    }

    .book-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        display: flex;
        flex-direction: column;
    }

    .book-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #1e3c72, #2a5298);
        transform: scaleX(0);
        transition: transform 0.4s;
    }

    .book-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 35px rgba(30, 60, 114, 0.25);
    }

    .book-card:hover::before {
        transform: scaleX(1);
    }

    .book-cover-container {
        width: 100%;
        height: 320px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-cover {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s;
    }

    .book-card:hover .book-cover {
        transform: scale(1.05);
    }

    .no-cover {
        color: white;
        font-size: 4rem;
    }

    .book-info {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .book-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.8rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
        min-height: 3rem;
    }

    .book-meta {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex: 1;
    }

    .meta-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #7f8c8d;
        font-size: 0.9rem;
    }

    .meta-row i {
        color: #1e3c72;
        width: 16px;
    }

    .book-categories {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-bottom: 1rem;
        min-height: 28px;
    }

    .category-badge {
        display: inline-block;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        padding: 0.3rem 0.7rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .book-price-stock {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-top: 2px solid #f0f0f0;
        margin-bottom: 1rem;
    }

    .book-price {
        font-size: 1.2rem;
        font-weight: 700;
        background: linear-gradient(135deg, #27ae60, #229954);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .book-stock {
        color: #7f8c8d;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .book-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .pagination {
        padding: 2rem 0;
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }

    .pagination a,
    .pagination span {
        padding: 0.6rem 1.2rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        text-decoration: none;
        color: #1e3c72;
        font-weight: 600;
        transition: all 0.3s;
    }

    .pagination a:hover {
        background: #1e3c72;
        color: white;
        border-color: #1e3c72;
    }

    .pagination .active {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        border-color: transparent;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .empty-state i {
        font-size: 5rem;
        color: #e0e6ed;
        margin-bottom: 1.5rem;
    }

    .empty-state h3 {
        color: #7f8c8d;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #95a5a6;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        .books-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .book-actions {
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="fas fa-book"></i> Kelola Buku</h1>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

<div class="search-container">
    <div class="search-header">
        <h3><i class="fas fa-filter"></i> Pencarian & Filter</h3>
        <a href="{{ route('buku.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
    </div>
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Cari judul buku, penulis, atau penerbit...">
        <button class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
    </div>
</div>

@if($buku->count() > 0)
<div class="books-grid">
    @foreach($buku as $item)
    <div class="book-card">
        <div class="book-cover-container">
            @if($item->cover)
            <img src="{{ asset('uploads/covers/' . $item->cover) }}" alt="{{ $item->judul }}" class="book-cover">
            @else
            <div class="no-cover">
                <i class="fas fa-book"></i>
            </div>
            @endif
        </div>

        <div class="book-info">
            <div class="book-title">{{ $item->judul }}</div>

            <div class="book-meta">
                <div class="meta-row">
                    <i class="fas fa-user-edit"></i>
                    <span>{{ $item->penulis }}</span>
                </div>
                <div class="meta-row">
                    <i class="fas fa-building"></i>
                    <span>{{ $item->penerbit }}</span>
                </div>
                <div class="meta-row">
                    <i class="fas fa-calendar"></i>
                    <span>{{ $item->tahun_terbit }}</span>
                </div>
            </div>

            <div class="book-categories">
                @if($item->kategori->count() > 0)
                @foreach($item->kategori as $kat)
                <span class="category-badge">
                    <i class="fas fa-tag"></i> {{ $kat->nama_kategori }}
                </span>
                @endforeach
                @else
                <span style="color: #999; font-size: 0.85rem;">Tidak ada kategori</span>
                @endif
            </div>

            <div class="book-price-stock">
                <div class="book-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                <div class="book-stock">
                    <i class="fas fa-box"></i>
                    Stok: {{ $item->stok }}
                </div>
            </div>

            <div class="book-actions">
                <a href="{{ route('buku.edit', $item->id_buku) }}" class="btn btn-warning btn-sm" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('buku.destroy', $item->id_buku) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="pagination">
    {{ $buku->links() }}
</div>
@else
<div class="empty-state">
    <i class="fas fa-inbox"></i>
    <h3>Belum Ada Buku</h3>
    <p>Klik tombol "Tambah Buku" untuk menambahkan buku baru</p>
</div>
@endif
</div>

<script>
    // Simple search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.book-card');

        cards.forEach(card => {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
</script>
@endsection