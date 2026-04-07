@extends('admin.layout')

@section('title', 'Detail User - ' . $pengguna->nama)

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        margin-bottom: 2rem;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-header h1 {
        color: #333;
        font-size: 2rem;
        margin-bottom: 0.5rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .breadcrumb {
        color: #333;
        font-size: 0.9rem;
        margin-bottom: 2rem;
    }

    .breadcrumb a {
        color: #333;
        text-decoration: none;
        font-weight: 600;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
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
        margin-bottom: 1.5rem;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(255, 255, 255, 0.4);
    }

    .user-profile {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 2rem;
    }

    @media (max-width: 768px) {
        .user-profile {
            grid-template-columns: 1fr;
        }
    }

    .profile-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        text-align: center;
    }

    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2rem;
        color: white;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 3rem;
        color: #667eea;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .profile-name {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .profile-role {
        display: inline-block;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .role-admin {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .role-pelanggan {
        background: rgba(40, 167, 69, 0.8);
        color: white;
    }

    .profile-body {
        padding: 1.5rem;
    }

    .profile-info {
        text-align: left;
    }

    .info-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-right: 1rem;
        font-size: 1rem;
    }

    .info-content {
        flex: 1;
    }

    .info-label {
        font-size: 0.8rem;
        color: #7f8c8d;
        margin-bottom: 0.2rem;
    }

    .info-value {
        font-size: 1rem;
        color: #2c3e50;
        font-weight: 600;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
        color: white;
    }

    .stat-icon.orders {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .stat-icon.spending {
        background: linear-gradient(135deg, #27ae60, #229954);
    }

    .stat-content h3 {
        color: #2c3e50;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.3rem;
    }

    .stat-content p {
        color: #7f8c8d;
        font-size: 0.95rem;
    }

    .detail-section {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        padding: 2rem;
    }

    .section-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .detail-item {
        background: #f8f9fa;
        padding: 1.2rem;
        border-radius: 10px;
    }

    .detail-item .label {
        font-size: 0.85rem;
        color: #7f8c8d;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .detail-item .value {
        font-size: 1.1rem;
        color: #2c3e50;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1><i class="fas fa-user"></i> Detail User</h1>
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
            <a href="{{ route('pengguna.index') }}">Manajemen User</a> /
            <span>{{ $pengguna->nama }}</span>
        </div>
    </div>
    <a href="{{ route('pengguna.index') }}" class="btn btn-primary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="user-profile">
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="profile-name">{{ $pengguna->nama }}</div>
            <span class="profile-role {{ $pengguna->role == 'admin' ? 'role-admin' : 'role-pelanggan' }}">
                <i class="fas {{ $pengguna->role == 'admin' ? 'fa-user-shield' : 'fa-user' }}"></i>
                {{ ucfirst($pengguna->role) }}
            </span>
        </div>
        <div class="profile-body">
            <div class="profile-info">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $pengguna->email }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-id-badge"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">ID User</div>
                        <div class="info-value">#{{ $pengguna->id_pengguna }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Role</div>
                        <div class="info-value">{{ ucfirst($pengguna->role) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div>
        @if($pengguna->role == 'pelanggan')
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon orders">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $totalPesanan }}</h3>
                    <p>Total Pesanan</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon spending">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <h3>Rp {{ number_format($totalBelanja, 0, ',', '.') }}</h3>
                    <p>Total Belanja</p>
                </div>
            </div>
        </div>
        @endif

        <div class="detail-section">
            <h2 class="section-title">
                <i class="fas fa-info-circle"></i>
                Informasi Akun
            </h2>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="label">
                        <i class="fas fa-user"></i> Nama Lengkap
                    </div>
                    <div class="value">{{ $pengguna->nama }}</div>
                </div>
                <div class="detail-item">
                    <div class="label">
                        <i class="fas fa-envelope"></i> Alamat Email
                    </div>
                    <div class="value">{{ $pengguna->email }}</div>
                </div>
                <div class="detail-item">
                    <div class="label">
                        <i class="fas fa-shield-alt"></i> Tipe Akun
                    </div>
                    <div class="value">{{ ucfirst($pengguna->role) }}</div>
                </div>
                <div class="detail-item">
                    <div class="label">
                        <i class="fas fa-hashtag"></i> ID Pengguna
                    </div>
                    <div class="value">{{ $pengguna->id_pengguna }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection