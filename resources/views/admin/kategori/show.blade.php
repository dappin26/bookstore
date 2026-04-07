@extends('admin.layout')

@section('title', 'Detail Kategori - ' . $kategori->nama_kategori)

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        margin-bottom: 2rem;
        color: white;
    }

    .page-header h1 {
        color: #2c3e50;
        font-size: 2rem;
        margin-bottom: 0.5rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .breadcrumb {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem;
    }

    .breadcrumb a {
        color: white;
        text-decoration: none;
        font-weight: 600;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        gap: 1.5rem;
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .stat-content h3 {
        color: #2c3e50;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.3rem;
    }

    .stat-content p {
        color: #7f8c8d;
        font-size: 0.95rem;
    }

    .buku-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 1.8rem;
    }

    .buku-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .buku-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transform: scaleX(0);
        transition: transform 0.4s;
    }

    .buku-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.25);
    }

    .buku-card:hover::before {
        transform: scaleX(1);
    }

    .buku-cover {
        width: 100%;
        height: 280px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
    }

    .buku-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s;
    }

    .buku-card:hover .buku-cover img {
        transform: scale(1.05);
    }

    .buku-info {
        padding: 1.3rem;
    }

    .buku-title {
        font-size: 1.05rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
        min-height: 2.8rem;
    }

    .buku-author {
        color: #7f8c8d;
        font-size: 0.88rem;
        margin-bottom: 0.8rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .buku-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 0.8rem;
        margin-top: 0.8rem;
        border-top: 2px solid #f8f9fa;
    }

    .buku-price {
        font-size: 1.1rem;
        font-weight: 700;
        background: linear-gradient(135deg, #27ae60, #229954);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .buku-stok {
        font-size: 0.8rem;
        color: #95a5a6;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .btn {
        padding: 0.9rem 1.8rem;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 1rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background: white;
        color: #667eea;
        margin-bottom: 2rem;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(255, 255, 255, 0.4);
    }

    .section-header {
        background: white;
        padding: 1.8rem;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-header h2 {
        color: #2c3e50;
        font-size: 1.5rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.8rem;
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
        display: block;
    }

    .empty-state h3 {
        color: #7f8c8d;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #95a5a6;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1><i class="fas fa-tag"></i> {{ $kategori->nama_kategori }}</h1>
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
            <a href="{{ route('kategori.index') }}">Kategori</a> /
            <span>{{ $kategori->nama_kategori }}</span>
        </div>
    </div>
    <a href="{{ route('kategori.index') }}" class="btn btn-primary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-book"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $kategori->buku->count() }}</h3>
            <p>Total Buku</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $kategori->buku->sum('stok') }}</h3>
            <p>Total Stok</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-content">
            <h3>Rp {{ number_format($kategori->buku->avg('harga'), 0, ',', '.') }}</h3>
            <p>Harga Rata-rata</p>
        </div>
    </div>
</div>

<div class="section-header">
    <h2><i class="fas fa-books"></i> Daftar Buku dalam Kategori Ini</h2>
</div>

@if($kategori->buku->count() > 0)
<div class="buku-grid">
    @foreach($kategori->buku as $buku)
    <div class="buku-card">
        <div class="buku-cover">
            @if($buku->cover)
            <img src="{{ asset('uploads/covers/' . $buku->cover) }}" alt="{{ $buku->judul }}">
            @else
            <i class="fas fa-book"></i>
            @endif
        </div>
        <div class="buku-info">
            <div class="buku-title">{{ $buku->judul }}</div>
            <div class="buku-author">
                <i class="fas fa-user-edit"></i>
                {{ $buku->penulis }}
            </div>
            <div class="buku-footer">
                <div>
                    <div class="buku-price">Rp {{ number_format($buku->harga, 0, ',', '.') }}</div>
                    <div class="buku-stok">
                        <i class="fas fa-box"></i>
                        Stok: {{ $buku->stok }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="empty-state">
    <i class="fas fa-inbox"></i>
    <h3>Belum Ada Buku</h3>
    <p>Kategori ini belum memiliki buku yang terdaftar</p>
</div>
@endif
@endsection