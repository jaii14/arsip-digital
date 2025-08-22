@extends('layouts.main')

@section('content')
<div class="change-password-container">
    <div class="change-password-form">
        <h2>Ganti Password</h2>
        
        <div class="user-info">
            <p><strong>Akun:</strong> {{ Auth::user()->name }} ({{ Auth::user()->email }})</p>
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

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('change-password.update') }}">
            @csrf
            
            <div class="form-group">
                <label for="new_password">Password Baru</label>
                <input type="password" 
                       id="new_password" 
                       name="new_password" 
                       required 
                       class="form-control @error('new_password') is-invalid @enderror"
                       placeholder="Masukkan password baru (min. 3 karakter)">
                <small class="form-text">
                    Password baru akan tersimpan secara permanen.
                </small>
                @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" 
                       id="new_password_confirmation" 
                       name="new_password_confirmation" 
                       required 
                       class="form-control"
                       placeholder="Ulangi password baru">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Ubah Password Permanen</button>
                <a href="{{ route('home') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>

        @if(Auth::user()->email === 'zaidannaufalrasyid@gmail.com')
            <div class="admin-section">
                <hr>
                <h3>Panel Admin</h3>
                
                <div class="admin-actions">
                    <a href="{{ route('admin.passwords') }}" class="btn btn-info">Lihat Semua Password</a>
                    
                    <form method="POST" action="{{ route('change-password.reset') }}" 
                          onsubmit="return confirm('Yakin ingin mereset SEMUA password ke default (123)?')" 
                          style="display: inline-block; margin-left: 10px;">
                        @csrf
                        <button type="submit" class="btn btn-warning">Reset Semua ke Default</button>
                    </form>
                </div>

                <div class="reset-user-section" style="margin-top: 20px;">
                    <h4>Reset Password User Tertentu</h4>
                    <form method="POST" action="{{ route('change-password.reset-user') }}" 
                          onsubmit="return confirm('Yakin ingin mereset password user ini ke default?')">
                        @csrf
                        <div class="form-group-inline">
                            <select name="reset_email" class="form-control" required style="width: 250px; display: inline-block;">
                                <option value="">Pilih User</option>
                                <option value="zaidannaufalrasyid@gmail.com">Zaidan Naufal Rasyid</option>
                                <option value="naufal@example.com">Naufal</option>
                            </select>
                            <button type="submit" class="btn btn-danger" style="margin-left: 10px;">Reset User</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="info-section">
            <h3>Informasi Penting</h3>
            <ul>
                <li>✅ Password akan <strong>tersimpan permanen</strong> di file sistem</li>
                <li>✅ <strong>Tidak perlu</strong> memasukkan password lama</li>
                <li>✅ Password langsung berlaku untuk login berikutnya</li>
                <li>✅ Admin akan menerima notifikasi email</li>
                <li>✅ Password tetap tersimpan meskipun server restart</li>
                <li>⚠️ Hanya admin yang dapat mereset password ke default</li>
            </ul>
        </div>
    </div>
</div>

<style>
    .change-password-container {
        max-width: 650px;
        margin: 30px auto;
        padding: 25px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .change-password-form h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
        font-weight: bold;
    }

    .user-info {
        background-color: #f8f9fa;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 4px solid #007bff;
    }

    .user-info p {
        margin: 0;
        color: #495057;
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #555;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        transition: border-color 0.3s ease;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .form-text {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        color: #28a745;
        font-weight: 500;
    }

    .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 5px;
        font-size: 12px;
        color: #dc3545;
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

    .alert ul {
        margin: 0;
        padding-left: 20px;
    }

    .alert li {
        margin-bottom: 5px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-top: 30px;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
        display: inline-block;
        text-align: center;
    }

    .btn-primary {
        background-color: #007bff;
        color: white;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        transform: translateY(-1px);
    }

    .btn-secondary {
        background-color: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #545b62;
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

    .btn-info {
        background-color: #17a2b8;
        color: white;
    }

    .btn-info:hover {
        background-color: #138496;
        transform: translateY(-1px);
        text-decoration: none;
        color: white;
    }

    .admin-section {
        margin-top: 30px;
        padding: 20px;
        background-color: #fff3cd;
        border-radius: 4px;
        border: 1px solid #ffeaa7;
    }

    .admin-section h3 {
        margin-top: 0;
        color: #856404;
        margin-bottom: 15px;
    }

    .admin-section h4 {
        color: #856404;
        margin-bottom: 10px;
        font-size: 16px;
    }

    .admin-actions {
        margin-bottom: 20px;
    }

    .reset-user-section {
        padding-top: 15px;
        border-top: 1px solid #ffeaa7;
    }

    .form-group-inline {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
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
    }

    .info-section ul {
        margin: 10px 0;
        padding-left: 20px;
    }

    .info-section li {
        margin-bottom: 8px;
        color: #495057;
        font-size: 13px;
        line-height: 1.4;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .change-password-container {
            margin: 15px;
            padding: 15px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
        
        .admin-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .form-group-inline {
            flex-direction: column;
            align-items: stretch;
        }
        
        .form-group-inline .form-control {
            width: 100%;
        }
    }
</style>
@endsection