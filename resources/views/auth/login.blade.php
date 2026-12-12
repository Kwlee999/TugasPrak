<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator — GrabMerchant Sales</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="container" style="max-width:440px">
    <div style="min-height:100vh;display:flex;flex-direction:column;justify-content:center;padding:32px 0">
        <a href="{{ route('beranda') }}" class="text-decoration-none" style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;font-weight:700;color:var(--muted-2)">← Kembali ke Website</a>
        <div class="card p-4 p-lg-5 mt-3">
            <div class="label mb-2">Administrator</div>
            <h1 style="font-family:'Newsreader',serif;font-size:32px;line-height:1;letter-spacing:-.03em" class="mb-2">Login Admin</h1>
            <p style="font-size:13.5px;color:var(--muted-2)" class="mb-4">Masuk untuk mengelola artikel, profil, layanan, dan galeri website.</p>

            @if(session('success'))
                <div style="border:1px solid #C8E6C9;background:#F1F8E9;border-radius:10px;padding:.75rem .9rem;font-size:13.5px" class="mb-3">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div style="border:1px solid #FFCDD2;background:#FFEBEE;border-radius:10px;padding:.75rem .9rem;font-size:13.5px" class="mb-3">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@example.com" required autofocus>
                    @error('email')<div style="color:#C62828;font-size:12.5px;margin-top:4px">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    @error('password')<div style="color:#C62828;font-size:12.5px;margin-top:4px">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-dark w-100">Login</button>
            </form>
            <div class="mt-3 text-center" style="font-size:12px;color:var(--muted)">Akun demo (setelah seeding): admin@example.com / admin123</div>
        </div>
    </div>
</div>
</body>
</html>
