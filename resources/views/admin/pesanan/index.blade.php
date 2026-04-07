@extends('admin.layout')

@section('title', 'Kelola Pesanan')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        padding: 2rem;
        border-radius: 15px;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(30, 60, 114, 0.3);
    }

    .page-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-header p {
        opacity: 0.9;
        font-size: 1rem;
    }

    .card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .card-header {
        padding: 1.5rem;
        border-bottom: 2px solid #f0f3f7;
    }

    .filter-form {
        display: flex;
        gap: 1rem;
    }

    .form-control {
        padding: 0.75rem 1rem;
        border: 2px solid #e0e6ed;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #1e3c72;
        box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
    }

    .card-body {
        padding: 1.5rem;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table thead {
        background: #f8f9fa;
    }

    .table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #2c3e50;
        border-bottom: 2px solid #e0e6ed;
        font-size: 0.9rem;
    }

    .table td {
        padding: 1rem;
        border-bottom: 1px solid #f0f3f7;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background: #f8f9fa;
    }

    .customer-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .customer-info i {
        color: #1e3c72;
    }

    .badge {
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }

    .badge-info {
        background: #d1ecf1;
        color: #0c5460;
    }

    .badge-primary {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: white;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-danger {
        background: #f8d7da;
        color: #721c24;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .btn-sm {
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
    }

    .btn-info {
        background: #17a2b8;
        color: white;
    }

    .btn-info:hover {
        background: #138496;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(23, 162, 184, 0.3);
    }

    .btn-warning {
        background: #ffc107;
        color: #212529;
    }

    .btn-warning:hover {
        background: #e0a800;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 193, 7, 0.3);
    }

    .btn-success {
        background: #28a745;
        color: white;
    }

    .btn-success:hover {
        background: #218838;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
    }

    .empty-state i {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: #6c757d;
        font-size: 1.1rem;
    }

    .pagination-wrapper {
        margin-top: 1.5rem;
        display: flex;
        justify-content: center;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .text-center {
        text-align: center;
    }

    @media (max-width: 768px) {
        .action-buttons {
            flex-direction: column;
        }

        .table {
            font-size: 0.85rem;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-shopping-bag"></i> Kelola Pesanan</h1>
        <p>Daftar pesanan dari pelanggan</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="filter-section">
            <form method="GET" class="filter-form">
                <select name="status" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="dikirim" {{ request('status') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </form>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanan as $index => $item)
                    <tr>
                        <td>{{ $pesanan->firstItem() + $index }}</td>
                        <td><strong>#{{ $item->id_pesanan }}</strong></td>
                        <td>
                            <div class="customer-info">
                                <i class="fas fa-user"></i>
                                {{ $item->pengguna->nama }}
                            </div>
                        </td>
                        <td><strong>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong></td>
                        <td>
                            @if($item->status_pesanan == 'menunggu')
                            <span class="badge" style="background-color: #fef08a; color: #b45309; padding: 5px 10px; border-radius: 6px; font-weight: 600;">Menunggu</span>
                            @elseif($item->status_pesanan == 'diproses')
                            <span class="badge" style="background-color: #bfdbfe; color: #1d4ed8; padding: 5px 10px; border-radius: 6px; font-weight: 600;">Diproses</span>
                            @elseif($item->status_pesanan == 'dikirim')
                            <span class="badge" style="background-color: #d8b4fe; color: #4338ca; padding: 5px 10px; border-radius: 6px; font-weight: 600;">Dikirim</span>
                            @elseif($item->status_pesanan == 'selesai')
                            <span class="badge" style="background-color: #bbf7d0; color: #15803d; padding: 5px 10px; border-radius: 6px; font-weight: 600;">Selesai</span>
                            @elseif(in_array($item->status_pesanan, ['dibatalkan', 'dibatalkan_pelanggan']))
                            <span class="badge" style="background-color: #fecaca; color: #b91c1c; padding: 5px 10px; border-radius: 6px; font-weight: 600;">Dibatalkan</span>
                            @elseif($item->status_pesanan == 'ditolak')
                            <span class="badge" style="background-color: #ef4444; color: #ffffff; padding: 5px 10px; border-radius: 6px; font-weight: 600;">Ditolak</span>
                            @else
                            <span class="badge" style="background-color: #e5e7eb; color: #4b5563; padding: 5px 10px; border-radius: 6px; font-weight: 600;">{{ ucfirst($item->status_pesanan) }}</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->dibuat_pada)->format('d M Y') }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('pesanan.show', $item->id_pesanan) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($item->status_pesanan == 'menunggu')
                                <form method="POST" action="{{ route('pesanan.proses', $item->id_pesanan) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Terima & Proses Pesanan" onclick="return confirm('Terima pesanan ini dan ubah ke status Diproses?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-sm btn-danger" title="Tolak Pesanan" data-id="{{ $item->id_pesanan }}" onclick="showRejectModal(this.dataset.id)">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif

                                @if($item->status_pesanan == 'diproses')
                                <form method="POST" action="{{ route('pesanan.kirim', $item->id_pesanan) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm" style="background-color: #6366F1; color: white;" title="Kirim Pesanan" onclick="return confirm('Tandai pesanan ini sedang dikirim?')">
                                        <i class="fas fa-truck"></i>
                                    </button>
                                </form>
                                @endif

                                @if($item->status_pesanan == 'dikirim')
                                <form method="POST" action="{{ route('pesanan.selesaikan', $item->id_pesanan) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm" style="background-color: #10B981; color: white;" title="Pesanan Selesai Diterima" onclick="return confirm('Tandai pesanan ini sudah sampai & selesai?')">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada pesanan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $pesanan->links() }}
        </div>
    </div>
</div>

<!-- Modal Tolak Pesanan -->
<div class="modal" id="rejectModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div class="modal-content" style="background: white; padding: 2rem; border-radius: 15px; max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <div class="modal-header" style="margin-bottom: 1.5rem;">
            <h3 style="color: #e74c3c; margin-bottom: 0.5rem;">
                <i class="fas fa-exclamation-triangle"></i> Tolak Pesanan
            </h3>
            <p style="color: #666; font-size: 0.95rem;">Berikan alasan penolakan pesanan</p>
        </div>
        <form method="POST" id="rejectForm" action="">
            @csrf
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="alasan_tolak" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">
                    Alasan Penolakan <span style="color: #e74c3c;">*</span>
                </label>
                <textarea
                    name="alasan_tolak"
                    id="alasan_tolak"
                    rows="4"
                    required
                    placeholder="Masukkan alasan penolakan..."
                    style="width: 100%; padding: 0.75rem; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 0.95rem; font-family: inherit; resize: vertical;"></textarea>
            </div>
            <div class="modal-actions" style="display: flex; gap: 1rem;">
                <button
                    type="button"
                    onclick="closeRejectModal()"
                    class="btn btn-outline"
                    style="flex: 1; padding: 0.75rem; border: 2px solid #ddd; background: white; color: #666; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button
                    type="submit"
                    class="btn btn-danger"
                    style="flex: 1; padding: 0.75rem; background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-ban"></i> Tolak Pesanan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function showRejectModal(pesananId) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');

        // Set form action URL
        form.action = '/pesanan/' + pesananId + '/tolak';

        // Show modal
        modal.style.display = 'flex';

        // Focus on textarea
        document.getElementById('alasan_tolak').focus();
    }

    function closeRejectModal() {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');

        // Hide modal
        modal.style.display = 'none';

        // Reset form
        form.reset();
    }

    // Close modal when clicking outside
    document.getElementById('rejectModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('rejectModal');
            if (modal.style.display === 'flex') {
                closeRejectModal();
            }
        }
    });
</script>
@endsection