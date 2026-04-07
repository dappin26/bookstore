@extends('admin.layout')

@section('title', 'Manajemen User')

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
        margin-bottom: 1rem;
    }

    .filters {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #666;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }

    .table-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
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

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .badge-admin {
        background: #667eea;
        color: white;
    }

    .badge-petugas {
        background: #17a2b8;
        color: white;
    }

    .badge-pelanggan {
        background: #28a745;
        color: white;
    }

    .btn-info {
        background: #17a2b8;
        color: white;
    }

    .btn-info:hover {
        background: #138496;
        transform: translateY(-2px);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .stat-card .icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .stat-card .icon.admin {
        color: #667eea;
    }

    .stat-card .icon.petugas {
        color: #17a2b8;
    }

    .stat-card .icon.pelanggan {
        color: #28a745;
    }

    .stat-card .icon.total {
        color: #6c757d;
    }

    .stat-card .number {
        font-size: 2rem;
        font-weight: bold;
        color: #333;
        margin: 0.5rem 0;
    }

    .stat-card .label {
        color: #666;
        font-size: 0.9rem;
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
        color: #667eea;
        background: white;
        border: 1px solid #ddd;
    }

    .pagination .active {
        background: #667eea;
        color: white;
    }
</style>
@endsection

@section('content')
<div class="stats">
    <div class="stat-card">
        <div class="icon admin"><i class="fas fa-user-shield"></i></div>
        <div class="number">{{ $pengguna->where('role', 'admin')->count() }}</div>
        <div class="label">Admin</div>
    </div>
    <div class="stat-card">
        <div class="icon pelanggan"><i class="fas fa-users"></i></div>
        <div class="number">{{ $pengguna->where('role', 'pelanggan')->count() }}</div>
        <div class="label">Pelanggan</div>
    </div>
    <div class="stat-card">
        <div class="icon total"><i class="fas fa-user-friends"></i></div>
        <div class="number">{{ $pengguna->total() }}</div>
        <div class="label">Total User</div>
    </div>
</div>

<div class="page-header">
    <h1><i class="fas fa-users"></i> Manajemen User</h1>
    <form method="GET" action="{{ route('pengguna.index') }}">
        <div class="filters">
            <div class="filter-group">
                <label for="search">Cari User</label>
                <input type="text" id="search" name="search" placeholder="Nama atau email..." value="{{ request('search') }}">
            </div>
            <div class="filter-group">
                <label for="role">Filter Role</label>
                <select id="role" name="role" onchange="this.form.submit()">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="pelanggan" {{ request('role') == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                </select>
            </div>
            <div class="filter-group" style="display: flex; align-items: flex-end;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </div>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama</th>
                <th>Email</th>
                <th style="width: 120px; text-align: center;">Role</th>
                <th style="width: 100px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengguna as $index => $user)
            <tr>
                <td>{{ $pengguna->firstItem() + $index }}</td>
                <td><strong>{{ $user->nama }}</strong></td>
                <td>{{ $user->email }}</td>
                <td style="text-align: center;">
                    @if($user->role == 'admin')
                    <span class="badge badge-admin"><i class="fas fa-user-shield"></i> Admin</span>
                    @elseif($user->role == 'petugas')
                    <span class="badge badge-petugas"><i class="fas fa-user-tie"></i> Petugas</span>
                    @else
                    <span class="badge badge-pelanggan"><i class="fas fa-user"></i> Pelanggan</span>
                    @endif
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('pengguna.show', $user->id_pengguna) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem; color: #999;">
                    <i class="fas fa-users-slash" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                    @if(request('search') || request('role'))
                    Tidak ada user yang ditemukan dengan filter tersebut
                    @else
                    Belum ada data user
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $pengguna->links() }}
</div>
@endsection