@extends('admin.layout')

@section('title', 'Profile Admin')

@section('content')
<div class="admin-container">
    <div class="admin-content">
        <div class="page-header">
            <h1>Profil Admin</h1>
            <p>Kelola informasi profil Anda</p>
        </div>

        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                </div>
                <div class="profile-info">
                    <h2>{{ $user->name }}</h2>
                    <p>{{ $user->email }}</p>
                </div>
            </div>

            <div class="profile-actions">
                <a href="{{ route('admin.edit-password') }}" class="btn btn-primary">
                    <span>🔒</span> Ubah Password
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Informasi Akun</h3>
            </div>
            <div class="card-body">
                <div class="info-group">
                    <label>Nama Pengguna:</label>
                    <p>{{ $user->name }}</p>
                </div>
                <div class="info-group">
                    <label>Email:</label>
                    <p>{{ $user->email }}</p>
                </div>
                <div class="info-group">
                    <label>Status:</label>
                    <p>
                        <span class="badge badge-success">Aktif</span>
                    </p>
                </div>
                <div class="info-group">
                    <label>Akun Dibuat:</label>
                    <p>{{ $user->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
    }

    .page-header {
        margin-bottom: 2rem;
    }

    .page-header h1 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .page-header p {
        color: #666;
    }

    .profile-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .profile-header {
        display: flex;
        gap: 1.5rem;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
    }

    .profile-info h2 {
        margin: 0;
        font-size: 1.5rem;
    }

    .profile-info p {
        margin: 0.25rem 0 0 0;
        color: #666;
    }

    .profile-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e0e0e0;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.1rem;
    }

    .card-body {
        padding: 2rem;
    }

    .info-group {
        display: grid;
        grid-template-columns: 150px 1fr;
        padding: 1rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .info-group:last-child {
        border-bottom: none;
    }

    .info-group label {
        font-weight: 500;
        color: #333;
    }

    .info-group p {
        margin: 0;
        color: #666;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 4px;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: #007bff;
        color: white;
    }

    .btn-primary:hover {
        background: #0056b3;
    }

    .badge {
        display: inline-block;
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }
</style>
@endsection
