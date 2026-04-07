@extends('admin.layout')

@section('title', 'Detail Pesanan #' . $pesanan->id_pesanan)

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-header h1 {
        color: white;
        margin: 0;
    }

    .status-badge {
        padding: 0.7rem 1.5rem;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: bold;
    }

    .status-menunggu {
        background: #fff3cd;
        color: #856404;
    }

    .status-diterima {
        background: #d4edda;
        color: #155724;
    }

    .status-ditolak {
        background: #f8d7da;
        color: #721c24;
    }

    .status-dibatalkan_pelanggan {
        background: #d6d8db;
        color: #383d41;
    }

    .detail-container {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .detail-row {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 2rem;
    }

    .detail-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .detail-card h2 {
        color: #2c3e50;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #ecf0f1;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid #ecf0f1;
    }

    .info-label {
        color: #7f8c8d;
        font-weight: 600;
    }

    .info-value {
        color: #2c3e50;
        font-weight: 600;
        text-align: right;
        max-width: 60%;
    }

    .bukti-pembayaran {
        width: 100%;
        border-radius: 8px;
        margin-top: 1rem;
        max-height: 400px;
        object-fit: contain;
    }

    .book-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .book-cover {
        width: 80px;
        height: 100px;
        object-fit: cover;
        border-radius: 6px;
    }

    .book-info {
        flex: 1;
    }

    .book-title {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .book-details {
        font-size: 0.9rem;
        color: #7f8c8d;
        margin-bottom: 0.25rem;
    }

    .book-price {
        display: flex;
        justify-content: space-between;
        margin-top: 0.5rem;
        font-weight: 600;
        color: #27ae60;
    }

    @media (max-width: 768px) {
        .detail-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div style="margin-bottom: 2rem;">
    <a href="{{ route('pesanan.index') }}" class="btn btn-primary">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesanan
    </a>
</div>

<div class="page-header">
    <div>
        <h1><i class="fas fa-receipt"></i> Pesanan #{{ $pesanan->id_pesanan }}</h1>
        <p style="margin: 0.5rem 0 0 0;">Detail informasi pesanan pelanggan</p>
    </div>
    <span class="status-badge status-{{ $pesanan->status_pesanan }}">
        {{ ucfirst(str_replace('_', ' ', $pesanan->status_pesanan)) }}
    </span>
</div>

<div class="detail-container">
    <!-- Detail Buku yang Dipesan -->
    <div class="detail-card">
        <h2><i class="fas fa-book"></i> Buku yang Dipesan</h2>

        @php
        $detailBuku = json_decode($pesanan->detail_buku, true);
        @endphp

        @if($detailBuku && is_array($detailBuku))
        {{-- Pesanan baru dengan detail_buku JSON --}}
        @foreach($detailBuku as $item)
        <div class="book-item">
            @if(isset($item['cover']) && $item['cover'])
            <img src="{{ asset('uploads/covers/' . $item['cover']) }}" alt="{{ $item['judul'] }}" class="book-cover">
            @else
            <div class="book-cover" style="background: #ecf0f1; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-book" style="font-size: 2rem; color: #95a5a6;"></i>
            </div>
            @endif
            <div class="book-info">
                <div class="book-title">{{ $item['judul'] }}</div>
                <div class="book-details">
                    <i class="fas fa-user"></i> {{ $item['penulis'] ?? 'Tidak diketahui' }}
                </div>
                <div class="book-details">
                    <i class="fas fa-building"></i> {{ $item['penerbit'] ?? '-' }}
                </div>
                <div class="book-price">
                    <span>{{ $item['jumlah'] ?? 1 }} x Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                    <span>Rp {{ number_format(($item['harga'] * ($item['jumlah'] ?? 1)), 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        @endforeach
        @elseif($pesanan->buku)
        {{-- Pesanan lama dengan relasi buku --}}
        <div class="book-item">
            @if($pesanan->buku->cover)
            <img src="{{ asset('uploads/covers/' . $pesanan->buku->cover) }}" alt="{{ $pesanan->buku->judul }}" class="book-cover">
            @else
            <div class="book-cover" style="background: #ecf0f1; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-book" style="font-size: 2rem; color: #95a5a6;"></i>
            </div>
            @endif
            <div class="book-info">
                <div class="book-title">{{ $pesanan->buku->judul }}</div>
                <div class="book-details">
                    <i class="fas fa-user"></i> {{ $pesanan->buku->penulis ?? 'Tidak diketahui' }}
                </div>
                <div class="book-details">
                    <i class="fas fa-building"></i> {{ $pesanan->buku->penerbit ?? '-' }}
                </div>
                <div class="book-price">
                    <span>1 x Rp {{ number_format($pesanan->buku->harga, 0, ',', '.') }}</span>
                    <span>Rp {{ number_format($pesanan->buku->harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        @else
        {{-- Data buku tidak tersedia - pesanan lama --}}
        <div style="text-align: center; padding: 3rem 1rem; background: #fff3cd; border-radius: 8px; border: 1px dashed #ffc107;">
            <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #856404; margin-bottom: 1rem;"></i>
            <h4 style="color: #856404; margin-bottom: 0.5rem;">Detail Buku Tidak Tersedia</h4>
            <p style="color: #856404; margin-bottom: 0;">
                Data buku untuk pesanan ini tidak tersimpan.<br>
                Ini adalah pesanan lama sebelum sistem penyimpanan detail buku diperbarui.
            </p>
        </div>
        @endif
    </div>

    <div class="detail-row">
        <div class="detail-card">
            <h2>Informasi Pesanan</h2>

            <div class="info-row">
                <span class="info-label">ID Pesanan</span>
                <span class="info-value">#{{ $pesanan->id_pesanan }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Tanggal Pesanan</span>
                <span class="info-value">{{ date('d F Y, H:i', strtotime($pesanan->dibuat_pada)) }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Pelanggan</span>
                <span class="info-value">{{ $pesanan->pengguna->nama }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $pesanan->pengguna->email }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">{{ ucfirst(str_replace('_', ' ', $pesanan->status_pesanan)) }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Total Pembayaran</span>
                <span class="info-value" style="color: #27ae60; font-size: 1.3rem;">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
            </div>

            @if($pesanan->alasan_penolakan)
            <div style="background: #f8d7da; padding: 1rem; border-radius: 8px; margin-top: 1.5rem;">
                <strong style="color: #721c24;">Alasan Penolakan:</strong>
                <p style="color: #721c24; margin-top: 0.5rem;">{{ $pesanan->alasan_penolakan }}</p>
            </div>
            @endif

            <h2 style="margin-top: 2rem;">Informasi Pengiriman</h2>

            <div class="info-row">
                <span class="info-label">Nama Penerima</span>
                <span class="info-value">{{ $pesanan->nama_penerima }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">No. Telepon</span>
                <span class="info-value">{{ $pesanan->telepon_penerima }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Alamat Lengkap</span>
                <span class="info-value">{{ $pesanan->alamat_pengiriman }}</span>
            </div>

            @if($pesanan->catatan)
            <div class="info-row">
                <span class="info-label">Catatan</span>
                <span class="info-value">{{ $pesanan->catatan }}</span>
            </div>
            @endif

            @if($pesanan->status_pesanan == 'menunggu')
            <div style="display: flex; gap: 0.5rem; margin-top: 2rem;">
                <form method="POST" action="{{ route('pesanan.proses', $pesanan->id_pesanan) }}" style="flex: 1;">
                    @csrf
                    <button type="submit" class="btn btn-success" style="width: 100%; justify-content: center;" onclick="return confirm('Terima pesanan ini?')">
                        <i class="fas fa-check"></i> Terima Pesanan
                    </button>
                </form>
                <button type="button" class="btn btn-danger" style="flex: 1; justify-content: center;" onclick="showRejectModal()">
                    <i class="fas fa-times"></i> Tolak Pesanan
                </button>
            </div>
            @endif
        </div>

        <div class="detail-card">
            <h2>Bukti Pembayaran</h2>

            @if($pesanan->bukti_pembayaran)
            <img src="{{ asset('uploads/pembayaran/' . $pesanan->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="bukti-pembayaran">
            @else
            <p style="color: #7f8c8d; text-align: center; padding: 2rem;">Belum ada bukti pembayaran</p>
            @endif
        </div>
    </div>
</div>

<!-- Modal Tolak Pesanan -->
<div id="rejectModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 2rem; max-width: 500px; width: 90%;">
        <h3 style="color: #2c3e50; margin-bottom: 1rem;">Tolak Pesanan</h3>
        <form method="POST" action="{{ route('pesanan.batalkan', $pesanan->id_pesanan) }}">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 600;">Alasan Penolakan *</label>
                <textarea name="alasan_penolakan" required style="width: 100%; padding: 0.75rem; border: 2px solid #ecf0f1; border-radius: 8px; font-size: 1rem;" rows="4" placeholder="Masukkan alasan penolakan..."></textarea>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="button" onclick="hideRejectModal()" class="btn btn-secondary" style="flex: 1; justify-content: center;">
                    Batal
                </button>
                <button type="submit" class="btn btn-danger" style="flex: 1; justify-content: center;">
                    <i class="fas fa-times"></i> Tolak
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function showRejectModal() {
        document.getElementById('rejectModal').style.display = 'flex';
    }

    function hideRejectModal() {
        document.getElementById('rejectModal').style.display = 'none';
    }
</script>
@endsection