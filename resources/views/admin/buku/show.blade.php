@extends('admin.layout')

@section('title', 'Detail Buku')

@section('styles')
<style>
    /* Styling Header */
    .page-header {
        background: white;
        padding: 1.5rem 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #e5e7eb;
    }

    .page-header h1 {
        color: #1e3c72;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .breadcrumb {
        color: #64748b;
        font-size: 0.9rem;
    }

    .breadcrumb a {
        color: #1e3c72;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    .breadcrumb a:hover {
        color: #2a5298;
        text-decoration: underline;
    }

    .action-buttons {
        display: flex;
        gap: 0.8rem;
    }

    /* Container Detail */
    .detail-container {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    /* Kartu Info */
    .card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }

    .cover-section {
        padding: 2rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .cover-image {
        width: 100%;
        max-width: 280px;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        border: 1px solid #e5e7eb;
    }

    .cover-placeholder {
        width: 100%;
        max-width: 280px;
        aspect-ratio: 2/3;
        background: #f1f5f9;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #cbd5e1;
        font-size: 5rem;
        margin-bottom: 1.5rem;
        border: 2px dashed #cbd5e1;
    }

    /* Table Informasi */
    .info-table {
        width: 100%;
        border-collapse: collapse;
    }

    .info-table th, .info-table td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        text-align: left;
    }
    
    .info-table tr:last-child th,
    .info-table tr:last-child td {
        border-bottom: none;
    }

    .info-table th {
        width: 35%;
        color: #64748b;
        font-weight: 600;
        font-size: 0.9rem;
        background: #f8fafc;
        border-right: 1px solid #f1f5f9;
    }

    .info-table td {
        color: #1e293b;
        font-size: 1rem;
        font-weight: 500;
    }

    .info-header {
        background: #1e3c72;
        color: white;
        padding: 1rem 1.5rem;
        font-weight: 600;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Deskripsi Area */
    .description-content {
        padding: 1.5rem;
        color: #475569;
        line-height: 1.7;
        font-size: 1rem;
        text-align: justify;
    }

    /* Buttons */
    .btn {
        padding: 0.6rem 1.2rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
        font-size: 0.9rem;
    }

    .btn-warning {
        background: #f59e0b;
        color: white;
    }

    .btn-warning:hover {
        background: #d97706;
    }

    .btn-danger {
        background: #ef4444;
        color: white;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    .btn-secondary {
        background: #64748b;
        color: white;
    }

    .btn-secondary:hover {
        background: #475569;
    }

    /* Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-top: 0.5rem;
    }

    .status-success { background: #dcfce7; color: #166534; }
    .status-warning { background: #fef9c3; color: #9a3412; }
    .status-danger { background: #fee2e2; color: #991b1b; }
    
    .cat-badge {
        display: inline-block;
        background: #e0e7ff;
        color: #1e3c72;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-right: 0.4rem;
        margin-bottom: 0.4rem;
        border: 1px solid #c7d2fe;
    }

    /* Stats Grid Minimal */
    .stats-mini {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        width: 100%;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #f1f5f9;
        text-align: left;
    }

    .stat-box {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .stat-label {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 0.3rem;
        font-weight: 600;
    }
    
    .stat-val {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
    }

    @media (max-width: 900px) {
        .detail-container { grid-template-columns: 1fr; }
        .page-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
        .action-buttons { width: 100%; justify-content: flex-start; }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1><i class="fas fa-book-open"></i> Informasi Buku</h1>
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
            <a href="{{ route('buku.index') }}">Kelola Buku</a> /
            <span>{{ $buku->judul }}</span>
        </div>
    </div>
    <div class="action-buttons">
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('buku.edit', $buku->id_buku) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('buku.destroy', $buku->id_buku) }}" method="POST" style="display: inline;"
            onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div class="detail-container">
    <!-- Kolom Kiri: Cover -->
    <div class="card cover-section">
        @if($buku->cover && file_exists(public_path('uploads/covers/' . $buku->cover)))
        <img src="{{ asset('uploads/covers/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="cover-image">
        @else
        <div class="cover-placeholder">
            <i class="fas fa-image"></i>
        </div>
        @endif

        @if($buku->stok > 10)
            <div class="status-badge status-success">
                <i class="fas fa-check-circle"></i> Stok Aman Tersedia
            </div>
        @elseif($buku->stok > 0)
            <div class="status-badge status-warning">
                <i class="fas fa-exclamation-triangle"></i> Stok Hampir Habis
            </div>
        @else
            <div class="status-badge status-danger">
                <i class="fas fa-times-circle"></i> Stok Kosong
            </div>
        @endif

        <div class="stats-mini">
            <div class="stat-box">
                <div class="stat-label">STOK</div>
                <div class="stat-val">{{ $buku->stok }} <span style="font-size:12px;color:#94a3b8;">pcs</span></div>
            </div>
            <div class="stat-box">
                <div class="stat-label">HARGA</div>
                <div class="stat-val" style="color:#1e3c72;font-size:1.15rem;">Rp {{ number_format($buku->harga, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Data Detail -->
    <div style="display:flex; flex-direction:column; gap:2rem;">
        
        <!-- Tabel Info -->
        <div class="card">
            <div class="info-header">
                <i class="fas fa-info-circle"></i> Data Spesifikasi
            </div>
            <table class="info-table">
                <tbody>
                    <tr>
                        <th>Judul Buku</th>
                        <td style="font-size:1.2rem; font-weight:700; color:#1e3c72;">{{ $buku->judul }}</td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td><i class="fas fa-user-edit" style="color:#94a3b8;margin-right:5px;"></i> {{ $buku->penulis }}</td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td><i class="fas fa-building" style="color:#94a3b8;margin-right:5px;"></i> {{ $buku->penerbit }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td><i class="fas fa-calendar-alt" style="color:#94a3b8;margin-right:5px;"></i> {{ $buku->tahun_terbit }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>
                            @if($buku->kategori->count() > 0)
                                @foreach($buku->kategori as $kat)
                                <span class="cat-badge">
                                    {{ $kat->nama_kategori }}
                                </span>
                                @endforeach
                            @else
                                <span style="color:#94a3b8; font-style:italic;">Tidak ada kategori yang terikat.</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Deskripsi -->
        <div class="card">
            <div class="info-header" style="background:#f8fafc; color:#1e293b; border-bottom:1px solid #e2e8f0;">
                <i class="fas fa-align-left" style="color:#1e3c72;"></i> Deskripsi Lengkap
            </div>
            <div class="description-content">
                @if($buku->deskripsi)
                    {!! nl2br(e($buku->deskripsi)) !!}
                @else
                    <span style="color:#94a3b8; font-style:italic;">Tidak ada deskripsi yang tersedia untuk buku ini.</span>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
