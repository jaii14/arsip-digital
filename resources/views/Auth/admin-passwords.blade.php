@extends('layouts.main')

@section('content')
<div class="admin-password-container">
    <div class="admin-password-panel">
        <h2>📋 Manajemen Password Semua User</h2>
        
        <div class="admin-info">
            <p><strong>Admin:</strong> {{ Auth::user()->name }} ({{ Auth::user()->email }})</p>
            <p><strong>Waktu Akses:</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
        
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="password-table-container">
            <table class="password-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Email</th>
                        <th>Password Saat Ini</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($passwordData as $index => $user)
                    <tr class="{{ $user['is_default'] ? 'row-default' : 'row-custom' }}">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $user['name'] }}</strong>
                        </td>
                        <td>
                            <code>{{ $user['email'] }}</code>
                        </td>
                        <td>
                            <span class="password-display">
                                <code>{{ $user['password'] }}</code>
                            </span>
                        </td>
                        <td>
                            @if($user['is_default'])
                                <span class="status-badge status-default">Default</span>
                            @else
                                <span class="status-badge status-custom">Custom</span>
                            @endif
                        </td>
                        <td>
                            @if(!$user['is_default'])
                                <form method="POST" action="{{ route('change-password.reset-user') }}" 
                                      onsubmit="return confirm('Yakin ingin mereset password {{ $user['name'] }} ke default (123)?')"
                                      style="display: inline;">
                                    @csrf
                                    <input type="hidden" name="reset_email" value="{{ $user['email'] }}">
                                    <button type="submit" class="btn btn-sm btn-warning">Reset ke Default</button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="admin-actions">
            <h3>Aksi Admin</h3>
            <div class="action-buttons">
                <a href="{{ route('change-password') }}" class="btn btn-primary">
                    ← Kembali ke Form Ganti Password
                </a>
                
                <form method="POST" action="{{ route('change-password.reset') }}" 
                      onsubmit="return confirm('PERINGATAN: Ini akan mereset SEMUA password ke default (123). Yakin melanjutkan?')"
                      style="display: inline-block;">
                    @csrf
                    <button type="submit" class="btn btn-danger">🔄 Reset SEMUA Password</button>
                </form>
            </div>
        </div>

        <div class="info-section">
            <h3>ℹ️ Informasi Sistem</h3>
            <div class="info-grid">
                <div class="info-item">
                    <strong>Total Users:</strong> {{ count($passwordData) }}
                </div>
                <div class="info-item">
                    <strong>Default Passwords:</strong> {{ collect($passwordData)->where('is_default', true)->count() }}
                </div>
                <div class="info-item">
                    <strong>Custom Passwords:</strong> {{ collect($passwordData)->where('is_default', false)->count() }}
                </div>
                <div class="info-item">
                    <strong>File Storage:</strong> storage/app/passwords/user_passwords.json
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-password-container {
        max-width: 1000px;
        margin: 30px auto;
        padding: 25px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .admin-password-panel h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
        font-weight: bold;
    }

    .admin-info {
        background-color: #e7f3ff;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 4px solid #007bff;
    }

    .admin-info p {
        margin: 5px 0;
        color: #495057;
        font-size: 14px;
    }

    .alert {
        padding: 12px 16px;
        margin-bottom: 20px;
        border-radius: 4px;
        font-size: 14px;
    }

    .alert-success {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }

    .alert-error {
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }

    .password-table-container {
        overflow-x: auto;
        margin-bottom: 30px;
    }

    .password-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-size: 14px;
    }

    .password-table th,
    .password-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .password-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #495057;
        border-top: 2px solid #007bff;
    }

    .password-table tr:hover {
        background-color: #f8f9fa;
    }

    .row-default {
        background-color: #ffffff;
    }

    .row-custom {
        background-color: #fff3cd;
    }

    .password-display {
        font-family: 'Courier New', monospace;
        background-color: #f8f9fa;
        padding: 4px 8px;
        border-radius: 3px;
        border: 1px solid #dee2e6;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }

    .status-default {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status-custom {
        background-color: #ffeaa7;
        color: #856404;
        border: 1px solid #ffc107;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
        display: inline-block;
        text-align: center;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
    }

    .btn-primary {
        background-color: #007bff;
        color: white;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        transform: translateY(-1px);
        text-decoration: none;
        color: white;
    }

    .btn-warning {
        background-color: #ffc107;
        color: #212529;
    }

    .btn-warning:hover {
        background-color: #e0a800;
        transform: translateY(-1px);
    }

    .btn-danger {
        background-color: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background-color: #c82333;
        transform: translateY(-1px);
    }

    .text-muted {
        color: #6c757d;
        font-style: italic;
    }

    .admin-actions {
        margin: 30px 0;
        padding: 20px;
        background-color: #fff3cd;
        border-radius: 4px;
        border: 1px solid #ffeaa7;
    }

    .admin-actions h3 {
        margin-top: 0;
        color: #856404;
        margin-bottom: 15px;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .info-section {
        margin-top: 30px;
        padding: 20px;
        background-color: #e7f3ff;
        border-radius: 4px;
        border-left: 4px solid #007bff;
    }

    .info-section h3 {
        margin-top: 0;
        color: #0056b3;
        font-size: 16px;
        margin-bottom: 15px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .info-item {
        background-color: white;
        padding: 12px;
        border-radius: 4px;
        border: 1px solid #dee2e6;
    }

    .info-item strong {
        color: #495057;
        display: block;
        margin-bottom: 5px;
    }

    code {
        background-color: #f8f9fa;
        padding: 2px 4px;
        border-radius: 3px;
        font-family: 'Courier New', monospace;
        font-size: 13px;
        color: #e83e8c;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .admin-password-container {
            margin: 15px;
            padding: 15px;
        }
        
        .password-table {
            font-size: 12px;
        }
        
        .password-table th,
        .password-table td {
            padding: 8px 4px;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .admin-password-panel h2 {
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .password-table th:nth-child(2),
        .password-table td:nth-child(2) {
            display: none;
        }
    }
</style>
@endsection