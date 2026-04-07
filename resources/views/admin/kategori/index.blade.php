@extends('admin.layout')

@section('title', 'Kelola Kategori')

@section('styles')
<style>
    .page-header {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .page-header h1 {
        color: #333;
        font-size: 1.8rem;
        margin-bottom: 2rem;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s;
    }

    .btn-primary {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: white;
        white-space: nowrap;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(30, 60, 114, 0.4);
    }

    .btn-warning {
        background: #ffc107;
        color: #000;
    }

    .btn-success {
        background: #28a745;
        color: white;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }

    .alert {
        padding: 1rem 1.5rem;
        border-radius: 5px;
        margin-bottom: 1.5rem;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .table-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .table-header {
        display: flex;
        justify-content: flex-end;
        padding: 1.5rem;
        border-bottom: 1px solid #eee;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    th {
        background: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .actions {
        display: flex;
        gap: 0.5rem;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 1.5rem;
    }

    .pagination a,
    .pagination span {
        padding: 0.5rem 1rem;
        border-radius: 5px;
        text-decoration: none;
        color: #1e3c72;
        background: white;
        border: 1px solid #ddd;
    }

    .pagination .active {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: white;
        border-color: #1e3c72;
    }

    .pagination a:hover {
        background: #f0f3f7;
        border-color: #1e3c72;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="fas fa-tags"></i> Kelola Kategori</h1>
</div>

@if(session('success'))
<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
@endif

<div class="table-container">
    <div class="table-header">
        <a href="{{ route('kategori.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kategori</a>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th style="width: 120px; text-align: center;">Jumlah Buku</th>
                <th style="width: 150px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori as $index => $item)
            <tr>
                <td>{{ $kategori->firstItem() + $index }}</td>
                <td><strong>{{ $item->nama_kategori }}</strong></td>
                <td>{{ Str::limit($item->deskripsi, 80) ?? '-' }}</td>
                <td style="text-align: center;">{{ $item->buku_count }} buku</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('kategori.show', $item->id_kategori) }}" class="btn btn-success btn-sm" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('kategori.edit', $item->id_kategori) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem; color: #999;">
                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                    Belum ada data kategori
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $kategori->links() }}
</div>
@endsection