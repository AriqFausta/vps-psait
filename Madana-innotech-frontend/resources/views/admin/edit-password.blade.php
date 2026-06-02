@extends('admin.layout')

@section('title', 'Edit Password')

@section('content')
<div class="admin-container">
    <div class="admin-content">
        <div class="page-header">
            <h1>Edit Password</h1>
            <p>Change admin password for better security</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>An error occurred!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h2>Change Password</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.update-password') }}">
                    @csrf

                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input 
                            type="password" 
                            id="current_password" 
                            name="current_password" 
                            class="form-control @error('current_password') is-invalid @enderror"
                            required
                        />
                        @error('current_password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Enter new password"
                            required
                        />
                        <div class="password-requirements">
                            <p class="requirements-title">Password must meet:</p>
                            <ul class="requirements-list">
                                <li class="req-item" id="req-length">
                                    <span class="req-icon">○</span>
                                    <span class="req-text">At least 8 characters</span>
                                </li>
                                <li class="req-item" id="req-upper">
                                    <span class="req-icon">○</span>
                                    <span class="req-text">Uppercase letters (A-Z)</span>
                                </li>
                                <li class="req-item" id="req-lower">
                                    <span class="req-icon">○</span>
                                    <span class="req-text">Lowercase letters (a-z)</span>
                                </li>
                                <li class="req-item" id="req-number">
                                    <span class="req-icon">○</span>
                                    <span class="req-text">Numbers (0-9)</span>
                                </li>
                            </ul>
                        </div>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-control @error('password_confirmation') is-invalid @enderror"
                            required
                        />
                        @error('password_confirmation')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save New Password</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-container {
        max-width: 600px;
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

    .card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e0e0e0;
    }

    .card-header h2 {
        margin: 0;
        font-size: 1.3rem;
    }

    .card-body {
        padding: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
    }

    .form-control.is-invalid {
        border-color: #d32f2f;
    }

    .invalid-feedback {
        display: block;
        margin-top: 0.25rem;
        color: #d32f2f;
        font-size: 0.875rem;
    }

    .password-requirements {
        background: #f8f9fa;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        padding: 1rem;
        margin-top: 0.75rem;
    }

    .requirements-title {
        font-size: 0.875rem;
        font-weight: 500;
        margin: 0 0 0.5rem 0;
        color: #333;
    }

    .requirements-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .req-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: #999;
        padding: 0.25rem 0;
        transition: color 0.2s;
    }

    .req-item.met {
        color: #4caf50;
    }

    .req-icon {
        display: inline-block;
        width: 16px;
        height: 16px;
        text-align: center;
        line-height: 16px;
    }

    .req-item.met .req-icon::before {
        content: "✓";
        color: #4caf50;
        font-weight: bold;
    }

    .form-text {
        display: block;
        margin-top: 0.25rem;
        font-size: 0.875rem;
        color: #666;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 4px;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary {
        background: #007bff;
        color: white;
    }

    .btn-primary:hover {
        background: #0056b3;
    }

    .btn-primary:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #545b62;
    }

    .alert {
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 1.5rem;
    }

    .alert-danger {
        background: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }

    .alert-success {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }

    .alert ul {
        margin: 0.5rem 0 0 1.5rem;
    }

    .alert li {
        margin: 0.25rem 0;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        
        if (passwordInput) {
            passwordInput.addEventListener('input', function(e) {
                const password = e.target.value;
                
                // Check length (min 8)
                const lengthReq = document.getElementById('req-length');
                if (password.length >= 8) {
                    lengthReq.classList.add('met');
                } else {
                    lengthReq.classList.remove('met');
                }
                
                // Check uppercase
                const upperReq = document.getElementById('req-upper');
                if (/[A-Z]/.test(password)) {
                    upperReq.classList.add('met');
                } else {
                    upperReq.classList.remove('met');
                }
                
                // Check lowercase
                const lowerReq = document.getElementById('req-lower');
                if (/[a-z]/.test(password)) {
                    lowerReq.classList.add('met');
                } else {
                    lowerReq.classList.remove('met');
                }
                
                // Check number
                const numberReq = document.getElementById('req-number');
                if (/\d/.test(password)) {
                    numberReq.classList.add('met');
                } else {
                    numberReq.classList.remove('met');
                }
            });
        }
    });
</script>
@endsection
