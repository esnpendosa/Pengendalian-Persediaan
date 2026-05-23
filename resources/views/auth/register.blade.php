<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Toko - Frozen Inventory Control</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4F46E5;
            --bg: #F9FAFB;
        }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 40px 0; box-sizing: border-box; }
        .auth-card { background: white; padding: 40px; border-radius: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); width: 100%; max-width: 500px; box-sizing: border-box; }
        h1 { font-size: 24px; font-weight: 700; margin-bottom: 8px; text-align: center; }
        p { color: #6B7280; font-size: 14px; margin-bottom: 32px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px; }
        input { width: 100%; padding: 12px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; box-sizing: border-box; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn { width: 100%; padding: 14px; border-radius: 12px; border: none; background: var(--primary); color: white; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn:hover { opacity: 0.9; }
        .footer { text-align: center; margin-top: 24px; font-size: 14px; color: #6B7280; }
        .footer a { color: var(--primary); text-decoration: none; font-weight: 600; }
        .error { color: #991B1B; font-size: 12px; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h1>Daftar Akun Baru</h1>
        <p>Lengkapi data toko untuk memulai</p>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama_pengguna">Nama Pemilik</label>
                <input type="text" name="nama_pengguna" id="nama_pengguna" required placeholder="Nama Lengkap">
                @error('nama_pengguna') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="grid">
                <div class="form-group">
                    <label for="nama_toko">Nama Toko</label>
                    <input type="text" name="nama_toko" id="nama_toko" required placeholder="Nama Toko">
                    @error('nama_toko') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="no_whatsapp">No. WhatsApp</label>
                    <input type="text" name="no_whatsapp" id="no_whatsapp" required placeholder="08xxxxxxxxxx">
                    @error('no_whatsapp') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required placeholder="email@example.com">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required placeholder="Username">
                @error('username') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="grid">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required placeholder="••••••••">
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="btn">Daftar Akun</button>
        </form>

        <div class="footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </div>
</body>
</html>
