<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan SMK Negeri 40 Jakarta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #f5f8fa;
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23f5f8fa"/><path d="M0,50 Q25,30 50,50 T100,50" stroke="%23e1e9f0" stroke-width="2" fill="none"/></svg>');
            background-size: 120px 120px;
        }
        
        .login-container {
            width: 100%;
            max-width: 420px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-logo {
            width: 80px;
            height: 80px;
            background-color: #0d4c92;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 40px;
        }
        
        .login-title {
            color: #0d4c92;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .login-subtitle {
            color: #5a6a85;
            font-size: 16px;
            font-weight: 400;
        }
        
        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(13, 76, 146, 0.15);
            padding: 35px;
            width: 100%;
        }
        
        .input-group {
            margin-bottom: 25px;
        }
        
        .input-label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-size: 14px;
            font-weight: 500;
        }
        
        .input-field {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            color: #2d3748;
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            border-color: #0d4c92;
            box-shadow: 0 0 0 3px rgba(13, 76, 146, 0.1);
            outline: none;
        }
        
        .input-field::placeholder {
            color: #a0aec0;
        }
        
        .remember-group {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .remember-checkbox {
            width: 18px;
            height: 18px;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
            margin-right: 10px;
            cursor: pointer;
        }
        
        .remember-label {
            color: #4a5568;
            font-size: 14px;
            cursor: pointer;
        }
        
        .action-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .forgot-link {
            color: #0d4c92;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .forgot-link:hover {
            color: #0a3a6e;
            text-decoration: underline;
        }
        
        .login-btn {
            background-color: #0d4c92;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px 28px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            box-shadow: 0 4px 12px rgba(13, 76, 146, 0.25);
        }
        
        .login-btn:hover {
            background-color: #0a3a6e;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #718096;
            font-size: 14px;
        }
        
        .footer a {
            color: #0d4c92;
            text-decoration: none;
        }
        
        .footer a:hover {
            text-decoration: underline;
        }
        
        .input-error {
            color: #e53e3e;
            font-size: 13px;
            margin-top: 6px;
            display: block;
        }
        
        .session-status {
            background-color: #f0fdf4;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #bbf7d0;
        }
        
        @media (max-width: 480px) {
            .login-card {
                padding: 25px;
            }
            
            .login-header {
                margin-bottom: 20px;
            }
            
            .action-group {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .login-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-logo">P</div>
            <h1 class="login-title">PERPUSTAKAAN</h1>
            <p class="login-subtitle">SMK Negeri 40 Jakarta</p>
        </div>
        
        <div class="login-card">
            <!-- Session Status -->
            @if(session('status'))
            <div class="session-status">
                {{ session('status') }}
            </div>
            @endif
            
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="input-group">
                    <label for="email" class="input-label">Email</label>
                    <input id="email" class="input-field" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Masukkan email Anda">
                    @error('email')
                    <span class="input-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="input-group">
                    <label for="password" class="input-label">Password</label>
                    <input id="password" class="input-field" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password Anda">
                    @error('password')
                    <span class="input-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="remember-group">
                    <input id="remember_me" type="checkbox" class="remember-checkbox" name="remember">
                    <label for="remember_me" class="remember-label">Ingat saya</label>
                </div>

                <div class="action-group">
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                    @endif
                    <button type="submit" class="login-btn">Masuk</button>
                </div>
            </form>
        </div>
        
        <div class="footer">
            <p>&copy; 2025 Perpustakaan SMK Negeri 40 Jakarta. All rights reserved.</p>
            <p>Butuh bantuan? <a href="#">Hubungi administrator</a></p>
        </div>
    </div>
    
    <script>
        // Fungsi untuk menangani login
        document.querySelector('form').addEventListener('submit', function(e) {
            // Di lingkungan produksi, ini akan dihandle oleh Laravel
            // Di sini hanya untuk simulasi UI
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            // Contoh validasi sederhana di sisi klien
            if (!email || !password) {
                e.preventDefault();
                alert('Email dan password harus diisi!');
                return;
            }
        });
        
        // Simulasi login sukses untuk demo
        // Hapus kode ini di implementasi produksi
        document.querySelector('.login-btn').addEventListener('click', function(e) {
            // Hanya untuk demo - tidak akan dijalankan jika form valid
            const demoMode = window.location.search.includes('demo=success');
            
            if (demoMode) {
                e.preventDefault();
                alert('Login berhasil! Mengarahkan ke dashboard...');
                // Di implementasi nyata, ini akan dihandle oleh Laravel
                window.location.href = '/dashboard';
            }
        });
    </script>
</body>
</html>